<?php
use craft\db\Query;
use verbb\comments\models\Settings;
use verbb\comments\services\SpamSettings;

/**
 * Comments 3's `recaptchaEnabled`, and development builds' Akismet switches, still set the Spam setting each
 * became when `config/comments.php` has them, over what's saved, until the file uses the new name.
 */

beforeEach(function() {
    $this->configFile = Craft::$app->getConfig()->getConfigFilePath('comments');
    $this->configBefore = is_file($this->configFile) ? file_get_contents($this->configFile) : null;
    $this->stored = (new Query())->select(['settings'])->from(SpamSettings::TABLE)->scalar();
});

afterEach(function() {
    if ($this->configBefore === null) {
        @unlink($this->configFile);
    } else {
        file_put_contents($this->configFile, $this->configBefore);
    }

    Craft::$app->getDb()->createCommand()->delete(SpamSettings::TABLE)->execute();

    if (is_string($this->stored)) {
        Craft::$app->getDb()->createCommand()->insert(SpamSettings::TABLE, ['settings' => $this->stored])->execute();
    }
});

function spamLegacyConfigFile(array $config): void
{
    file_put_contents(Craft::$app->getConfig()->getConfigFilePath('comments'), '<?php return ' . var_export($config, true) . ';');
}

it('keeps a config file’s recaptchaEnabled over the saved challenge provider', function() {
    spamLegacyConfigFile(['recaptchaEnabled' => true, 'recaptchaKey' => 'site-key', 'recaptchaSecret' => 'secret']);
    (new SpamSettings())->saveValues(['challengeProvider' => '']);

    // As Craft builds it, project config with the file merged over it.
    $settings = new Settings(['recaptchaEnabled' => true, 'recaptchaKey' => 'site-key', 'recaptchaSecret' => 'secret']);
    (new SpamSettings())->hydrate($settings);

    expect($settings->challengeProvider)->toBe(Settings::CHALLENGE_RECAPTCHA);

    // Project config still holding the new name doesn't stop the file's old key.
    $stale = new Settings(['challengeProvider' => '', 'recaptchaEnabled' => true]);
    (new SpamSettings())->hydrate($stale);

    expect($stale->challengeProvider)->toBe(Settings::CHALLENGE_RECAPTCHA);
});

it('keeps a config file’s Akismet switches over the saved classifier', function() {
    spamLegacyConfigFile(['akismetEnabled' => true, 'akismetApiKey' => 'test-key', 'akismetFeedbackEnabled' => true]);

    $settings = new Settings(['akismetEnabled' => true, 'akismetApiKey' => 'test-key', 'akismetFeedbackEnabled' => true]);
    (new SpamSettings())->hydrate($settings);

    expect($settings->spamClassifier)->toBe(Settings::CLASSIFIER_AKISMET)
        ->and($settings->spamFeedbackEnabled)->toBeTrue();
});

it('lets the new name win over a legacy key in the same file', function() {
    spamLegacyConfigFile(['recaptchaEnabled' => true, 'challengeProvider' => 'turnstile', 'turnstileKey' => 'k', 'turnstileSecret' => 's']);

    $settings = new Settings(['recaptchaEnabled' => true, 'challengeProvider' => 'turnstile', 'turnstileKey' => 'k', 'turnstileSecret' => 's']);
    (new SpamSettings())->hydrate($settings);

    expect($settings->challengeProvider)->toBe(Settings::CHALLENGE_TURNSTILE);
});

it('keeps what was saved for a key a legacy file key sets', function() {
    spamLegacyConfigFile(['recaptchaEnabled' => true]);
    (new SpamSettings())->saveValues(['challengeProvider' => 'hcaptcha', 'hcaptchaKey' => 'h', 'hcaptchaSecret' => 'h']);

    $settings = new Settings(['recaptchaEnabled' => true, 'recaptchaKey' => 'site-key', 'recaptchaSecret' => 'secret']);

    expect((new SpamSettings())->save($settings))->toBeTrue()
        ->and((new SpamSettings())->getStoredValues()['challengeProvider'] ?? null)->toBe('hcaptcha');
});
