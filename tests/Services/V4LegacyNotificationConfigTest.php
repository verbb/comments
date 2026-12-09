<?php
use verbb\comments\enums\SubscriptionType;
use verbb\comments\models\Settings;

/**
 * Comments 3's notification keys in `config/comments.php` keep working after the Notifications pane has
 * saved today's settings, as `allowVoting` does. Each changes only what it controlled, and the rest comes
 * from what's saved.
 */

beforeEach(function() {
    $this->configFile = Craft::$app->getConfig()->getConfigFilePath('comments');
    $this->configBefore = is_file($this->configFile) ? file_get_contents($this->configFile) : null;
    $this->deprecatorLogs = legacyNotificationDeprecatorLogs();
});

afterEach(function() {
    if ($this->configBefore === null) {
        @unlink($this->configFile);
    } else {
        file_put_contents($this->configFile, $this->configBefore);
    }

    legacyNotificationDeprecatorLogs($this->deprecatorLogs);
});

/**
 * The deprecator's logs for this request, put back to `$logs` when given. The whole Pest run is one request,
 * so the deprecations these tests log on purpose would otherwise reach later files that check for them.
 */
function legacyNotificationDeprecatorLogs(?array $logs = null): array
{
    $deprecator = Craft::$app->getDeprecator();
    $current = [];

    foreach (['_requestLogs', '_pendingRequestLogs'] as $name) {
        $property = new ReflectionProperty($deprecator, $name);
        $current[$name] = $property->getValue($deprecator);

        if ($logs !== null) {
            $property->setValue($deprecator, $logs[$name]);
        }
    }

    return $current;
}

/**
 * The settings model as Craft builds it, with the config file merged over what's saved.
 */
function legacyNotificationSettings(array $saved, array $file): Settings
{
    file_put_contents(Craft::$app->getConfig()->getConfigFilePath('comments'), '<?php return ' . var_export($file, true) . ';');

    return new Settings(array_merge($saved, $file));
}

it('lets a config file’s Comments 3 staff switch change the saved staff notifications', function() {
    $saved = ['staffNotifications' => [Settings::NOTIFICATION_MODERATOR_PENDING, Settings::NOTIFICATION_STAFF_NEW]];

    expect(legacyNotificationSettings($saved, ['notificationAdminEnabled' => false])->staffNotifications)->toBe([Settings::NOTIFICATION_MODERATOR_PENDING])
        ->and(legacyNotificationSettings(['staffNotifications' => []], ['notificationAdminEnabled' => true])->staffNotifications)->toBe([Settings::NOTIFICATION_STAFF_NEW]);
});

it('lets a config file’s Comments 3 participant switch change the saved participant notifications', function() {
    $saved = ['participantNotifications' => [Settings::NOTIFICATION_OWNER, Settings::NOTIFICATION_REPLY]];

    expect(legacyNotificationSettings($saved, ['notificationReplyEnabled' => false])->participantNotifications)->toBe([Settings::NOTIFICATION_OWNER]);
});

it('lets a config file’s Comments 3 subscription switch change the saved subscription types', function() {
    $saved = ['subscriptionTypes' => [SubscriptionType::Conversation->value], 'subscriptionDefault' => Settings::SUBSCRIPTION_DEFAULT_NONE];
    $settings = legacyNotificationSettings($saved, ['notificationSubscribeCommentEnabled' => true]);

    expect($settings->subscriptionTypes)->toBe([SubscriptionType::Conversation->value, SubscriptionType::Replies->value])
        ->and($settings->subscriptionDefault)->toBe(Settings::SUBSCRIPTION_DEFAULT_NONE);
});

it('lets a config file’s notificationAdmins replace the saved recipients', function() {
    $saved = ['notificationRecipients' => [['email' => 'saved@example.test', 'enabled' => true]]];
    $settings = legacyNotificationSettings($saved, ['notificationAdmins' => [['email' => 'file@example.test', 'enabled' => true]]]);

    expect(array_column($settings->notificationRecipients, 'email'))->toBe(['file@example.test']);
});

it('keeps the new name when the config file sets it too', function() {
    $saved = ['staffNotifications' => [Settings::NOTIFICATION_MODERATOR_PENDING]];
    $settings = legacyNotificationSettings($saved, ['notificationAdminEnabled' => true, 'staffNotifications' => [Settings::NOTIFICATION_STAFF_REPORTED]]);

    expect($settings->staffNotifications)->toBe([Settings::NOTIFICATION_STAFF_REPORTED]);
});

it('keeps what a pane posts when the config file only sets a Comments 3 key', function() {
    legacyNotificationSettings([], ['notificationAdminEnabled' => true]);
    $settings = new Settings(['staffNotifications' => [Settings::NOTIFICATION_STAFF_REPORTED]]);

    expect($settings->staffNotifications)->toBe([Settings::NOTIFICATION_STAFF_REPORTED]);
});
