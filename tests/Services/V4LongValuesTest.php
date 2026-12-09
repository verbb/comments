<?php
use craft\db\Query;
use Tests\Support\Fixtures\CommentsFixtureFactory;
use verbb\comments\Comments;
use verbb\comments\elements\Comment;
use verbb\comments\exceptions\CommentValidationException;
use verbb\comments\helpers\StringHelper;
use verbb\comments\models\CommentSubmission;

/**
 * Values longer than their columns: a long User-Agent or member name is shortened, and a long guest
 * name or comment is refused with a field error rather than failing in the database.
 */

beforeEach(function() {
    $settings = Comments::$plugin->getSettings();
    $this->original = $settings->getAttributes();
    $settings->allowGuest = true;
    $settings->requireModeration = false;
    $settings->enableSpamChecks = false;
    $settings->securityMaxLength = null;
    $this->entry = CommentsFixtureFactory::entry('Long values');
});

afterEach(function() {
    Comments::$plugin->getSettings()->setAttributes($this->original, false);
});

function longValuesPost(array $values, ?string $userAgent = null): Comment
{
    $user = Craft::$app->getUser();
    $signedIn = $user->getIdentity();
    $user->setIdentity(null);

    try {
        return Comments::$plugin->getComments()->create(new CommentSubmission($values), function(Comment $comment) use ($userAgent): void {
            $comment->userAgent = $userAgent;
        })->comment;
    } finally {
        $user->setIdentity($signedIn);
    }
}

/** The field errors a refusal carries, keyed as `CommentValidationException` keys them (`fields[name]`). */
function longValuesErrors(callable $post): array
{
    try {
        $post();
    } catch (CommentValidationException $e) {
        return $e->fieldErrors;
    }

    return [];
}

it('saves a comment with a User-Agent longer than the column, shortened', function() {
    $agent = str_repeat('Mozilla/5.0 (Linux; Android 14) ', 9);
    $comment = longValuesPost(['ownerId' => $this->entry->id, 'siteId' => $this->entry->siteId, 'content' => 'Long agent', 'name' => 'Guest', 'email' => 'guest@example.test'], $agent);
    $stored = (new Query())->select(['userAgent'])->from('{{%comments_comments}}')->where(['id' => $comment->id])->scalar();

    expect(mb_strlen($agent))->toBeGreaterThan(255)
        ->and($stored)->toBe(mb_substr($agent, 0, 255));
});

it('refuses a guest name longer than 255 characters with a field error', function() {
    $errors = longValuesErrors(fn() => longValuesPost(['ownerId' => $this->entry->id, 'siteId' => $this->entry->siteId, 'content' => 'Long name', 'name' => str_repeat('n', 256), 'email' => 'guest@example.test']));

    expect($errors)->toHaveKey('fields[name]')
        ->and(longValuesPost(['ownerId' => $this->entry->id, 'siteId' => $this->entry->siteId, 'content' => 'Long enough name', 'name' => str_repeat('n', 255), 'email' => 'guest@example.test'])->id)->not->toBeNull();
});

it('refuses a guest name whose emoji make it longer than 255 characters where they’re stored as shortcodes', function() {
    $tables = ['{{%comments_comments}}', '{{%comments_identities}}'];
    // Twelve characters typed, 276 stored as `:slightly_smiling_face:` on tables that can't hold emoji.
    $name = str_repeat('🙂', 12);
    $post = fn(string $name) => longValuesPost(['ownerId' => $this->entry->id, 'siteId' => $this->entry->siteId, 'content' => 'Emoji name', 'name' => $name, 'email' => 'guest@example.test']);

    foreach ($tables as $table) {
        StringHelper::setTableSupportsMb4($table, false);
    }

    try {
        expect(mb_strlen(StringHelper::emojiForDb($name)))->toBeGreaterThan(255)
            ->and(longValuesErrors(fn() => $post($name)))->toHaveKey('fields[name]')
            ->and($post('🙂🙂')->id)->not->toBeNull();
    } finally {
        foreach ($tables as $table) {
            StringHelper::setTableSupportsMb4($table, null);
        }

        Comments::$plugin->getIdentities()->clearCaches();
    }

    // Where the tables hold emoji, the same name is well within the limit.
    expect($post($name)->id)->not->toBeNull();
});

it('refuses a comment over 65,535 bytes with a field error', function() {
    $errors = longValuesErrors(fn() => longValuesPost(['ownerId' => $this->entry->id, 'siteId' => $this->entry->siteId, 'content' => str_repeat('a', 70000), 'name' => 'Guest', 'email' => 'guest@example.test']));

    expect($errors)->toHaveKey('fields[comment]')
        ->and(longValuesPost(['ownerId' => $this->entry->id, 'siteId' => $this->entry->siteId, 'content' => str_repeat('a', 65000), 'name' => 'Guest', 'email' => 'guest@example.test'])->id)->not->toBeNull();
});

it('shortens a member’s emoji name to what their identity can store as shortcodes', function() {
    $table = '{{%comments_identities}}';
    // Twelve smileys are 276 characters as `:slightly_smiling_face:`, so ten fit after the name and the flag.
    $name = 'Zoë 🇦🇺' . str_repeat('🙂', 12);
    $member = function() use ($name): craft\elements\User {
        $user = CommentsFixtureFactory::user('emojiName');
        $user->setAttributes(['fullName' => $name], false);
        Craft::$app->getElements()->saveElement($user, false);

        return $user;
    };
    $post = fn(craft\elements\User $user): Comment => Comments::$plugin->getComments()->create(new CommentSubmission(['ownerId' => $this->entry->id, 'siteId' => $this->entry->siteId, 'content' => 'Emoji member name', 'userId' => (int)$user->id]))->comment;
    $stored = fn(Comment $comment): ?string => (new Query())->select(['name'])->from($table)->where(['id' => $comment->identityId])->scalar();

    verbb\comments\helpers\StringHelper::setTableSupportsMb4($table, false);

    try {
        $comment = $post($member());

        // Cut between whole characters, so the flag's two code points stay together, while the comment still
        // shows the account's own name.
        expect($stored($comment))->toBe('Zoë :flag-au:' . str_repeat(':slightly_smiling_face:', 10))
            ->and(verbb\comments\records\Identity::findOne($comment->identityId)->name)->toBe('Zoë 🇦🇺' . str_repeat('🙂', 10))
            ->and($comment->getAuthorName())->toBe($name);
    } finally {
        verbb\comments\helpers\StringHelper::setTableSupportsMb4($table, null);
        Comments::$plugin->getIdentities()->clearCaches();
    }

    // Where the table holds emoji, the name is copied as it is.
    expect($stored($post($member())))->toBe($name);
});
