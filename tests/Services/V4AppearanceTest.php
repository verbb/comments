<?php
use Tests\Support\Fixtures\CommentsFixtureFactory;
use verbb\base\api\Api as BaseApi;
use verbb\base\api\ApiException as BaseApiException;
use verbb\base\api\BaseApiController;
use verbb\base\api\MemberTokens as BaseMemberTokens;
use verbb\base\api\RequestProfile as BaseRequestProfile;
use verbb\base\api\RequestSignIn as BaseRequestSignIn;
use verbb\base\api\SignIn as BaseSignIn;
use verbb\comments\Comments;
use verbb\comments\controllers\ApiController;
use verbb\comments\enums\RequestProfile;
use verbb\comments\exceptions\ApiException;
use verbb\comments\models\RequestSignIn;
use verbb\comments\models\Settings;
use verbb\comments\services\Appearance;
use verbb\comments\services\MemberTokens;
use verbb\protect\helpers\Ip;

/**
 * Comments 4.x's adoption of the website front-end standard: the Appearance settings and their
 * properties, the shared `--verbb-*` fallbacks in the theme, and the data API on verbb-base's shared code
 * without its released names, tables, tokens or messages changing.
 */

beforeEach(function() {
    $this->originalSettings = Comments::$plugin->getSettings()->toArray();
});

afterEach(function() {
    Comments::$plugin->getSettings()->setAttributes($this->originalSettings, false);
});

function appearancePath(string $path): string
{
    return dirname(__DIR__, 2) . '/' . $path;
}

/**
 * The contents of the `comments-tokens` layer, where the theme declares its tokens.
 */
function appearanceTokenLayer(string $css): string
{
    $start = strpos($css, '@layer comments-tokens');
    expect($start)->not->toBeFalse();
    $depth = 0;

    for ($i = strpos($css, '{', $start); $i < strlen($css); $i++) {
        $depth += match ($css[$i]) {
            '{' => 1,
            '}' => -1,
            default => 0,
        };

        if ($depth === 0) {
            return substr($css, $start, $i - $start + 1);
        }
    }

    return '';
}

// Appearance settings
// =========================================================================

it('keeps the accent colour as a lower-case hex value with its "#", as Craft’s colour input leaves it out', function() {
    expect((new Settings(['accentColor' => 'F5C400']))->accentColor)->toBe('#f5c400')
        ->and((new Settings(['accentColor' => ' #2F5D50 ']))->accentColor)->toBe('#2f5d50')
        ->and((new Settings(['accentColor' => null]))->accentColor)->toBe('')
        ->and((new Settings())->accentColor)->toBe('');

    $settings = new Settings(['accentColor' => 'teal', 'corners' => 'pill', 'font' => 'serif']);
    $settings->validate(['accentColor', 'corners', 'font']);

    expect(array_keys($settings->getErrors()))->toEqualCanonicalizing(['accentColor', 'corners', 'font']);

    $settings = new Settings(['accentColor' => '', 'corners' => 'square', 'font' => 'system']);

    expect($settings->validate(['accentColor', 'corners', 'font']))->toBeTrue();
});

it('prints nothing for settings left at their defaults, and only what each changed one feeds', function() {
    $appearance = Comments::$plugin->getAppearance();

    expect($appearance->getProperties(new Settings()))->toBe([])
        ->and($appearance->getCss(new Settings()))->toBe('')
        ->and($appearance->getTokenCss(new Settings()))->toBe('')
        ->and($appearance->getProperties(new Settings(['corners' => 'soft'])))->toBe(['--comments-appearance-radius' => '0.25rem'])
        ->and($appearance->getProperties(new Settings(['font' => 'system'])))->toBe(['--comments-appearance-font' => Appearance::SYSTEM_FONT]);

    $properties = $appearance->getProperties(new Settings(['accentColor' => '#f5c400']));

    expect(array_keys($properties))->toBe([
        '--comments-appearance-accent',
        '--comments-appearance-on-accent',
        '--comments-appearance-link',
        '--comments-appearance-link-dark',
        '--comments-appearance-focus',
        '--comments-appearance-focus-dark',
    ])
        ->and($properties['--comments-appearance-accent'])->toBe('#f5c400')
        // Yellow is too pale for white text, and too pale to read as a link on white.
        ->and($properties['--comments-appearance-on-accent'])->toBe('#1f2328')
        ->and($properties['--comments-appearance-link'])->not->toBe('#f5c400')
        ->and($properties['--comments-appearance-link-dark'])->toBe('#f5c400');
});

it('puts white on an accent wherever white reads at 4.5:1, and otherwise whichever reads better', function() {
    $appearance = Comments::$plugin->getAppearance();

    foreach (range(0, 4095) as $i) {
        $hex = sprintf('#%02x%02x%02x', ($i >> 8) * 17, (($i >> 4) & 15) * 17, ($i & 15) * 17);
        $white = $appearance->contrastRatio('#ffffff', $hex);
        $dark = $appearance->contrastRatio('#1f2328', $hex);
        $text = $appearance->readableTextColor($hex);

        if ($white >= 4.5) {
            expect($text)->toBe('#ffffff');
        } else {
            expect($text)->toBe($white >= $dark ? '#ffffff' : '#1f2328');
        }
    }
});

it('shades the accent as text until it reads at 4.5:1 on every background of the theme', function(string $accent) {
    $appearance = Comments::$plugin->getAppearance();
    $light = $appearance->accessibleTextColor($accent, false);
    $dark = $appearance->accessibleTextColor($accent, true);

    foreach (['#ffffff', '#f5f6f7'] as $background) {
        expect($appearance->contrastRatio($light, $background))->toBeGreaterThanOrEqual(4.5);
    }

    foreach (['#17191c', '#1f2226', '#2a2e33'] as $background) {
        expect($appearance->contrastRatio($dark, $background))->toBeGreaterThanOrEqual(4.5);
    }
})->with(['#0b57d0', '#f5c400', '#ffffff', '#000000', '#2f5d50', '#c2185b', '#8ab4f8']);

it('copies the choices as the thread’s own tokens on its root, with the dark shades the theme needs', function() {
    $appearance = Comments::$plugin->getAppearance();
    $light = $appearance->getTokenCss(new Settings(['accentColor' => '#2f5d50', 'corners' => 'square', 'theme' => 'light']));
    $dark = $appearance->getTokenCss(new Settings(['accentColor' => '#2f5d50', 'theme' => 'dark']));
    $auto = $appearance->getTokenCss(new Settings(['accentColor' => '#2f5d50', 'theme' => 'auto']));

    expect($light)->toStartWith("[data-comments-root] {\n")
        ->toContain('    --comments-color-accent: #2f5d50;')
        ->toContain('    --comments-color-on-accent: #ffffff;')
        ->toContain('    --comments-radius: 0;')
        ->not->toContain('data-comments-theme')
        ->not->toContain('appearance')
        ->and($dark)->toContain("[data-comments-root][data-comments-theme='dark'] {\n    --comments-color-link:")
        ->and($auto)->toContain("@media (prefers-color-scheme: dark) {\n    [data-comments-root][data-comments-theme='auto'] {");
});

it('adds the properties to a page with a thread once, with its nonce, and not for theme None', function() {
    $entry = CommentsFixtureFactory::entry('Appearance owner');
    $settings = Comments::$plugin->getSettings();
    $view = Craft::$app->getView();

    $settings->accentColor = '';
    $settings->corners = 'round';
    $settings->font = 'site';
    $view->css = [];
    Comments::$plugin->getComments()->render($entry);

    expect($view->css)->not->toHaveKey('comments-appearance');

    $settings->accentColor = '#2f5d50';
    $settings->theme = 'light';
    // A site that bundles the stylesheet still gets them.
    $settings->outputDefaultCss = false;
    Comments::$plugin->getComments()->render($entry, ['nonce' => 'abc123']);
    Comments::$plugin->getComments()->render($entry, ['nonce' => 'abc123']);

    expect($view->css)->toHaveKey('comments-appearance')
        ->and($view->css['comments-appearance'])->toContain(':root{--comments-appearance-accent:#2f5d50;')
        ->toContain('nonce="abc123"')
        ->and(array_filter($view->css, static fn(string $css): bool => str_contains($css, '--comments-appearance-')))->toHaveCount(1);

    $view->css = [];
    $settings->theme = 'none';
    Comments::$plugin->getComments()->render($entry);

    expect($view->css)->not->toHaveKey('comments-appearance');
});

// Theme tokens
// =========================================================================

it('reads the Appearance properties and the shared --verbb-* properties before each default, keeping the public tokens', function(string $path) {
    $css = file_get_contents(appearancePath($path));
    $layer = appearanceTokenLayer($css);
    $chain = static fn(string $token, ?string $appearance, ?string $family): string => '/' . preg_quote($token . ':', '/') . '\s*'
        . ($appearance ? preg_quote("var($appearance,", '/') . '\s*' : '')
        . ($family ? preg_quote("var($family,", '/') : '') . '/';

    expect($layer)->toMatch($chain('--comments-color-accent', '--comments-appearance-accent', '--verbb-accent'))
        ->toMatch($chain('--comments-color-on-accent', '--comments-appearance-on-accent', '--verbb-on-accent'))
        ->toMatch($chain('--comments-color-link', '--comments-appearance-link', null))
        ->toMatch($chain('--comments-color-link', '--comments-appearance-link-dark', null))
        ->toMatch($chain('--comments-color-focus', '--comments-appearance-focus', '--verbb-focus'))
        ->toMatch($chain('--comments-color-focus', '--comments-appearance-focus-dark', '--verbb-focus'))
        ->toMatch($chain('--comments-radius', '--comments-appearance-radius', '--verbb-radius'))
        ->toMatch($chain('--comments-font-family', '--comments-appearance-font', '--verbb-font'))
        ->toMatch($chain('--comments-color-text', null, '--verbb-text'))
        ->toMatch($chain('--comments-color-muted', null, '--verbb-text-muted'))
        ->toMatch($chain('--comments-color-border', null, '--verbb-border'))
        ->toMatch($chain('--comments-color-surface', null, '--verbb-surface-raised'))
        ->toMatch($chain('--comments-color-panel', null, '--verbb-surface'))
        // The standard's family is `--verbb-on-accent`, not `--verbb-accent-text`.
        ->not->toContain('--verbb-accent-text');
})->with(['packages/comments-browser/src/css/comments-theme.css', 'src/web/assets/frontend/dist/css/comments.css']);

// The data API on verbb-base
// =========================================================================

it('runs the data API on verbb-base’s shared code under Comments’ names, tables and token prefix', function() {
    $api = Comments::$plugin->getApi();
    $tokens = $api->getMemberTokens();

    expect($api)->toBeInstanceOf(BaseApi::class)
        ->and($api->handle)->toBe('comments')
        ->and($api->getVersionHeader())->toBe(ApiController::API_VERSION_HEADER)
        ->and($api->getProfileHeader())->toBe('X-Comments-Profile')
        ->and($api->getSessionHeader())->toBe('X-Comments-Session')
        ->and($api->getSignatureHeader())->toBe(MemberTokens::SIGNATURE_HEADER)
        ->and(is_subclass_of(ApiController::class, BaseApiController::class))->toBeTrue()
        // One sign-in and one set of member tokens, whichever way they're reached.
        ->and($api->getSignIn())->toBe(Comments::$plugin->getSignIn())
        ->and($api->getSignIn())->toBeInstanceOf(BaseSignIn::class)
        ->and($tokens)->toBe(Comments::$plugin->getMemberTokens())
        ->and($tokens)->toBeInstanceOf(BaseMemberTokens::class)
        ->and($tokens->table)->toBe('{{%comments_member_tokens}}')
        ->and($tokens->nonceTable)->toBe('{{%comments_member_token_nonces}}')
        ->and($tokens->tokenPrefix)->toBe('cmt_');
});

it('keeps Comments’ class names for what moved to verbb-base, so code naming either still works', function() {
    // Declared by the plugin, not left to the autoloader, which can't find them in an authoritative classmap.
    foreach ([ApiException::class, RequestProfile::class, RequestSignIn::class] as $alias) {
        expect(class_exists($alias, false))->toBeTrue();
    }

    expect((new ReflectionClass(ApiException::class))->getName())->toBe(BaseApiException::class)
        ->and(new ApiException('Refused', 'forbidden', 403))->toBeInstanceOf(BaseApiException::class)
        ->and(new BaseApiException('Refused', 'forbidden', 403))->toBeInstanceOf(ApiException::class)
        ->and(RequestProfile::CrossOriginPublic)->toBe(BaseRequestProfile::CrossOriginPublic)
        ->and(new BaseRequestSignIn())->toBeInstanceOf(RequestSignIn::class);
});

it('reads the visitor’s address as Protect does, and keeps the messages Comments has always used', function() {
    $api = Comments::$plugin->getApi();
    $request = Craft::$app->getRequest();

    expect($api->clientIp())->toBe($request instanceof craft\web\Request ? Ip::clientIp($request) : null)
        ->and($api->t('This site doesn’t accept requests from here.'))->toBe('This site doesn’t accept comments requests from here.')
        ->and($api->t('This site serves version {version} of this API.', ['version' => 1]))->toBe('This site serves version 1 of the comments API.')
        ->and($api->t('Please wait before trying again.'))->toBe('Please wait before trying again.')
        ->and($api->errorCategory('file_too_large'))->toBe('validation')
        ->and($api->errorCategory('edit_window_passed'))->toBe('policy')
        ->and($api->errorCategory('rate_limited'))->toBe('rate')
        ->and($api->isRecoverable('protection_unavailable'))->toBeTrue();
});
