<?php
use craft\db\Query;
use Tests\Support\Fixtures\CommentsFixtureFactory;
use verbb\comments\Comments;
use verbb\comments\elements\Comment;
use verbb\comments\enums\ModerationState;

/**
 * A comment saved with its owner and its own site, but no owner site, as Feed Me's Comment element type and
 * Comments 3's code build them, joins its owner's conversation on that site.
 */

beforeEach(function() {
    $settings = Comments::$plugin->getSettings();
    $settings->participantNotifications = [];
    $settings->staffNotifications = [];
    $settings->subscriptionTypes = [];
    $settings->useQueueForNotifications = false;
});

function ownerSiteSave(array $config): Comment
{
    $comment = new Comment($config);

    expect(Craft::$app->getElements()->saveElement($comment))->toBeTrue();

    return $comment;
}

function ownerSiteRow(Comment $comment): array
{
    return (new Query())->from('{{%comments_comments}}')->where(['id' => $comment->id])->one();
}

it('puts a comment saved without an owner site in its owner’s conversation on its own site', function() {
    $entry = CommentsFixtureFactory::entry('Owner site from the comment’s site');
    $siteId = (int)$entry->siteId;

    $root = ownerSiteSave(['siteId' => $siteId, 'ownerId' => $entry->id, 'comment' => 'Imported root', 'status' => Comment::STATUS_PENDING, 'name' => 'Guest', 'email' => 'guest@example.test']);
    $reply = ownerSiteSave(['siteId' => $siteId, 'ownerId' => $entry->id, 'comment' => 'Imported reply', 'status' => Comment::STATUS_APPROVED, 'name' => 'Guest 2', 'email' => 'guest2@example.test', 'parentId' => $root->id]);
    $conversation = Comments::$plugin->getConversations()->findForOwner((int)$entry->id, $siteId);

    expect($conversation)->not->toBeNull();

    $rootRow = ownerSiteRow($root);
    $replyRow = ownerSiteRow($reply);

    expect((int)$rootRow['ownerSiteId'])->toBe($siteId)
        ->and((int)$rootRow['conversationId'])->toBe((int)$conversation->id)
        ->and($rootRow['identityId'])->not->toBeNull()
        ->and($rootRow['moderationState'])->toBe(ModerationState::Pending->value)
        ->and((int)$rootRow['depth'])->toBe(0)
        ->and((int)$replyRow['conversationId'])->toBe((int)$conversation->id)
        ->and((int)$replyRow['parentId'])->toBe((int)$root->id)
        ->and((int)$replyRow['depth'])->toBe(1)
        ->and($replyRow['moderationState'])->toBe(ModerationState::Approved->value);
});

it('repairs a stored comment with no owner site when it’s saved again', function() {
    $entry = CommentsFixtureFactory::entry('Owner site repaired on save');
    $comment = CommentsFixtureFactory::comment($entry, 'Saved without an owner site');

    // As a Feed Me import under 4.x left the row before the fix. The save never reached the conversation step, so
    // none of its columns were written, but `afterSave()` still gave the new comment itself as its root.
    Craft::$app->getDb()->createCommand()->update('{{%comments_comments}}', [
        'ownerSiteId' => null,
        'conversationId' => null,
        'identityId' => null,
        'parentId' => null,
        'rootId' => $comment->id,
        'depth' => null,
        'moderationState' => null,
        'contentFormat' => null,
        'content' => null,
    ], ['id' => $comment->id])->execute();

    $stored = Comment::find()->id($comment->id)->status(null)->one();

    expect($stored->ownerSiteId)->toBeNull()
        ->and(Craft::$app->getElements()->saveElement($stored))->toBeTrue();

    $row = ownerSiteRow($comment);

    expect((int)$row['ownerSiteId'])->toBe((int)$entry->siteId)
        ->and((int)$row['conversationId'])->toBe((int)Comments::$plugin->getConversations()->findForOwner((int)$entry->id, (int)$entry->siteId)->id)
        ->and($row['identityId'])->not->toBeNull()
        ->and($row['moderationState'])->toBe(ModerationState::Approved->value)
        ->and($row['content'])->toBe('Saved without an owner site')
        // A top-level comment straight away, without waiting for garbage collection to repair it.
        ->and((int)$row['rootId'])->toBe((int)$comment->id)
        ->and($row['depth'])->not->toBeNull()
        ->and((int)$row['depth'])->toBe(0);
});

it('counts an approved comment saved through Craft’s elements service', function() {
    $entry = CommentsFixtureFactory::entry('Counted on save');
    $config = ['siteId' => (int)$entry->siteId, 'ownerId' => $entry->id, 'name' => 'Guest', 'email' => 'guest@example.test'];
    $conversations = Comments::$plugin->getConversations();
    $row = static fn(): array => (new Query())->from('{{%comments_conversations}}')->where(['ownerId' => $entry->id])->one();

    ownerSiteSave([...$config, 'comment' => 'Newest', 'status' => Comment::STATUS_APPROVED, 'commentDate' => new DateTime('2026-03-12 10:00:00')]);
    $activity = $row()['lastActivityAt'];
    ownerSiteSave([...$config, 'comment' => 'Older, imported later', 'status' => Comment::STATUS_APPROVED, 'commentDate' => new DateTime('2026-02-12 10:00:00')]);
    ownerSiteSave([...$config, 'comment' => 'Waiting', 'status' => Comment::STATUS_PENDING]);

    expect((int)$row()['commentCount'])->toBe(2)
        ->and($activity)->not->toBeNull()
        ->and($row()['lastActivityAt'])->toBe($activity)
        ->and($conversations->getSummary((int)$row()['id'])->commentCount)->toBe(2);
});
