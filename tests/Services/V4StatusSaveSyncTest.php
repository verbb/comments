<?php
use craft\db\Query;
use Tests\Support\Fixtures\CommentsFixtureFactory;
use verbb\comments\Comments;
use verbb\comments\elements\Comment;
use verbb\comments\enums\ModerationState;

/**
 * Code that sets a comment's status and saves it, as Comments 3's code did and Feed Me's updates do, keeps
 * its moderation state in step, and the other way round.
 */

beforeEach(function() {
    $settings = Comments::$plugin->getSettings();
    $settings->participantNotifications = [];
    $settings->staffNotifications = [];
    $settings->subscriptionTypes = [];
    $settings->useQueueForNotifications = false;
});

function statusSyncRow(Comment $comment): array
{
    return (new Query())->select(['status', 'moderationState'])->from('{{%comments_comments}}')->where(['id' => $comment->id])->one();
}

function statusSyncSave(Comment $comment, array $values): void
{
    $stored = Comment::find()->id($comment->id)->status(null)->one();
    Craft::configure($stored, $values);

    expect(Craft::$app->getElements()->saveElement($stored))->toBeTrue();
}

it('moves the moderation state with a status saved on the element', function() {
    $entry = CommentsFixtureFactory::entry('Status saved as spam');
    $comment = CommentsFixtureFactory::comment($entry, 'Approved, then marked as spam by code');
    $conversations = Comments::$plugin->getConversations();
    $conversations->rebuildAggregates((int)$comment->conversationId);

    statusSyncSave($comment, ['status' => Comment::STATUS_SPAM]);

    expect(statusSyncRow($comment))->toBe(['status' => Comment::STATUS_SPAM, 'moderationState' => ModerationState::Spam->value])
        ->and((int)(new Query())->select(['commentCount'])->from('{{%comments_conversations}}')->where(['id' => $comment->conversationId])->scalar())->toBe(0);

    $pending = CommentsFixtureFactory::comment($entry, 'Pending, then approved by code', status: Comment::STATUS_PENDING);

    statusSyncSave($pending, ['status' => Comment::STATUS_APPROVED]);

    expect(statusSyncRow($pending))->toBe(['status' => Comment::STATUS_APPROVED, 'moderationState' => ModerationState::Approved->value]);
});

it('moves the status with a moderation state saved on the element', function() {
    $entry = CommentsFixtureFactory::entry('Moderation state saved');
    $comment = CommentsFixtureFactory::comment($entry, 'Approved, then held by code');

    statusSyncSave($comment, ['moderationState' => ModerationState::Pending->value]);

    expect(statusSyncRow($comment))->toBe(['status' => Comment::STATUS_PENDING, 'moderationState' => ModerationState::Pending->value]);
});

it('leaves both alone when a save sets both, or neither', function() {
    $entry = CommentsFixtureFactory::entry('Both saved');
    $comment = CommentsFixtureFactory::comment($entry, 'Both set');

    statusSyncSave($comment, ['status' => Comment::STATUS_PENDING, 'moderationState' => ModerationState::Pending->value]);

    expect(statusSyncRow($comment))->toBe(['status' => Comment::STATUS_PENDING, 'moderationState' => ModerationState::Pending->value]);

    statusSyncSave($comment, ['comment' => 'Text only']);

    expect(statusSyncRow($comment))->toBe(['status' => Comment::STATUS_PENDING, 'moderationState' => ModerationState::Pending->value]);
});
