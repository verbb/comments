<?php
namespace verbb\comments\controllers;

use verbb\comments\Comments;
use verbb\comments\elements\Comment;
use verbb\comments\exceptions\ApiException;
use verbb\comments\helpers\SettingsTabs;
use verbb\comments\models\Settings;
use verbb\comments\services\FormFields;
use verbb\comments\services\Frontend;
use verbb\comments\services\SpamSettings;

use Craft;

use yii\web\NotFoundHttpException;
use yii\web\Response;

use verbb\base\controllers\SettingsController as BaseSettingsController;

class SettingsController extends BaseSettingsController
{
    // Public Methods
    // =========================================================================

    /**
     * Settings write to project config, and some of them, such as the attachment subfolder, are Twig,
     * so only an admin may see or save them, and only where admin changes are allowed. Craft lets
     * anyone who can access the plugin reach these actions, moderators included. The Spam settings
     * have their own page, `SpamProtectionController`.
     */
    public function beforeAction($action): bool
    {
        // The Spam pane became the Spam Protection page. Its old address redirects there before Verbb
        // Base's own admin check, so whoever can manage spam settings can follow it. Route parameters
        // aren't bound yet, so the pane comes from the address, `comments/settings/<pane>`.
        if ($action->id === 'index' && SettingsTabs::canonicalHandle((string)$this->request->getSegment(3)) === 'spam') {
            $this->redirect('comments/spam-protection');

            return false;
        }

        $this->requireAdmin();

        return parent::beforeAction($action);
    }

    public function actionIndex(?string $pane = null): Response
    {
        $requestedPane = $pane ?? 'general';
        $pane = SettingsTabs::canonicalHandle($requestedPane);
        $tabs = SettingsTabs::all();

        if (!SettingsTabs::isPane($pane)) {
            throw new NotFoundHttpException('Settings pane not found.');
        }

        if ($pane !== $requestedPane) {
            return $this->redirect($pane === 'general' ? 'comments/settings' : 'comments/settings/' . $pane);
        }

        $settings = Comments::$plugin->getSettings();

        return $this->renderTemplate('comments/settings/index', [
            'settings' => $settings,
            'selectedTab' => $pane,
            'tab' => $tabs[$pane],
            'appearance' => $pane === 'appearance' ? $this->_appearance($settings) : null,
        ]);
    }

    /**
     * The Comment field layout is saved with the settings. Its custom fields can't use a handle Comments
     * reserves, such as `comment` or `operationId`, which would collide with what the site's form, the
     * data API and GraphQL send.
     */
    public function actionSaveSettings(): ?Response
    {
        $this->requirePostRequest();

        if ($this->request->getBodyParam('settings.fieldLayout') !== null) {
            $layout = Craft::$app->getFields()->assembleLayoutFromPost('settings');
            $layout->type = Comment::class;
            $layout->reservedFieldHandles = FormFields::RESERVED_HANDLES;

            if (!$layout->validate()) {
                $settings = Comments::$plugin->getSettings();
                $settings->setAttributes($this->request->getParam('settings', []), false);
                $settings->addError('fieldLayout', implode(' ', $layout->getFirstErrors()));
                $this->setFailFlash(Craft::t('comments', 'Couldn’t save settings.'));

                Craft::$app->getUrlManager()->setRouteParams([
                    'settings' => $settings,
                ]);

                return null;
            }
        }

        Comments::$plugin->getSettings()->setScenario(Settings::SCENARIO_SETTINGS);

        return parent::actionSaveSettings();
    }


    // Protected Methods
    // =========================================================================

    /**
     * An upgraded site keeps Comments 3's settings in project config under their old names until they're
     * next saved, and the settings model reads them as today's. Craft only writes the settings named in a
     * save, so each one they translate to is named here, or saving any pane would drop them. What the pane
     * posted still wins, and the Spam settings are left to their own page.
     */
    protected function prepareSubmittedSettings(array $settings): array
    {
        $stored = Craft::$app->getPlugins()->getStoredPluginInfo('comments')['settings'] ?? [];
        $translated = array_diff_key((new Settings())->translateLegacySettings($stored), $stored, array_flip(SpamSettings::KEYS));

        return array_replace($translated, $settings);
    }


    // Private Methods
    // =========================================================================

    /**
     * What the Appearance pane needs: each control's default for Reset to Defaults, the CSS Copy as CSS
     * copies, sample comments for the preview in the site's language, and the preview's page, which runs
     * the thread's built stylesheet and script against those samples.
     */
    private function _appearance(Settings $settings): array
    {
        $defaults = new Settings();
        $assets = Craft::$app->getAssetManager();
        $dist = '@verbb/comments/web/assets/frontend/dist';
        $api = Comments::$plugin->getApi();
        $count = 3;

        return [
            'defaults' => [
                'theme' => $defaults->theme,
                'accentColor' => $defaults->accentColor,
                'corners' => $defaults->corners,
                'font' => $defaults->font,
            ],
            'tokenCss' => Comments::$plugin->getAppearance()->getTokenCss($settings),
            'preview' => [
                'apiVersion' => Frontend::API_VERSION,
                'labels' => $api->labels(),
                'locale' => Craft::$app->language,
                'ownerBadge' => $settings->ownerBadgeLabel ? Craft::t('comments', $settings->ownerBadgeLabel) : null,
                'comments' => [
                    [
                        'name' => 'Rosa Liang',
                        'text' => Craft::t('comments', 'We swapped half the lawn for kangaroo grass last spring and haven’t watered it since. It went gold in February and came straight back after the first rain.'),
                        'timeAgo' => Craft::t('comments', '2 hours ago'),
                    ],
                    [
                        'name' => 'Sam Whitlock',
                        'text' => Craft::t('comments', 'That’s great to hear. Did you sow seed or plant tubestock?'),
                        'timeAgo' => Craft::t('comments', '1 hour ago'),
                    ],
                    [
                        'name' => 'Pete from Orange',
                        'text' => Craft::t('comments', 'Mulch made the biggest difference for us. Thanks for the list!'),
                        'timeAgo' => Craft::t('comments', '5 hours ago'),
                    ],
                ],
            ],
            'document' => $this->getView()->renderTemplate('comments/settings/_appearance-preview', [
                'language' => Craft::$app->language,
                'themeCssUrl' => $assets->getPublishedUrl($dist, true, 'css/comments.css'),
                'baseCssUrl' => $assets->getPublishedUrl($dist, true, 'css/comments-base.css'),
                'scriptUrl' => $assets->getPublishedUrl($dist, true, 'js/comments.js'),
                'endpoint' => 'https://comments-preview.invalid/api',
                'apiVersion' => Frontend::API_VERSION,
                'theme' => $settings->resolveTheme(),
                'count' => $count,
                'mountLabels' => [
                    'comments' => Craft::t('comments', 'Comments'),
                    'loading' => Craft::t('comments', 'Loading comments…'),
                    'showComments' => Craft::t('comments', 'Show comments'),
                    'showCommentsCount' => Craft::t('comments', 'Show comments ({count})'),
                ],
                'unavailable' => json_encode($api->errorData(new ApiException(Craft::t('comments', 'This is a preview, so nothing is saved.'), 'forbidden', 403))),
            ]),
        ];
    }
}
