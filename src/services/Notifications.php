<?php
namespace verbb\comments\services;

use verbb\comments\Comments as CommentsPlugin;
use verbb\comments\elements\Comment;
use verbb\comments\enums\ModerationState;
use verbb\comments\errors\NotificationDeliveryException;
use verbb\comments\events\NotifyEvent;
use verbb\comments\models\Settings;
use verbb\comments\queue\jobs\SendNotification;
use verbb\comments\records\ModerationAction as ModerationActionRecord;
use verbb\comments\records\Report as ReportRecord;

use Craft;
use craft\base\Component;
use craft\base\ElementInterface;
use craft\elements\User;
use craft\helpers\StringHelper;

/**
 * Post-commit notification orchestration. No Outbox — queue concrete jobs after save.
 *
 * Pending/Spam do not trigger participant notifications. Approval may trigger delayed public ones.
 * Everyone told is emailed, through `Comments`, which fires a cancellable `beforeSend…Email` event for
 * each email. `EVENT_AFTER_NOTIFY` then names everyone the notification was for, for another channel.
 */
class Notifications extends Component
{
    // Constants
    // =========================================================================

    /**
     * Fired after a notification's emails, naming everyone it was for, whether or not a `beforeSend…Email`
     * handler stopped their email. Use it to tell people through another channel, such as an in-app inbox.
     * Guests and Notification Recipients addresses are users without an ID.
     */
    public const EVENT_AFTER_NOTIFY = 'afterNotify';

    public const TYPE_AUTHOR = 'author';
    public const TYPE_REPLY = 'reply';
    public const TYPE_SUBSCRIBE = 'subscribe';
    public const TYPE_MODERATOR = 'moderator';
    public const TYPE_MODERATOR_EDIT = 'moderator-edit';
    public const TYPE_MODERATOR_APPROVED = 'moderator-approved';
    public const TYPE_ADMIN = 'admin';
    public const TYPE_FLAG = 'flag';
    public const TYPE_MENTION = 'mention';


    // Public Methods
    // =========================================================================

    /**
     * After Comments::create() commits.
     */
    public function queueForNewComment(Comment $comment, ModerationState $state): void
    {
        $settings = CommentsPlugin::$plugin->getSettings();

        // Admin can still see spam/pending activity when enabled.
        if ($settings->isStaffNotificationEnabled(Settings::NOTIFICATION_STAFF_NEW)) {
            $this->queue(self::TYPE_ADMIN, $comment);
        }

        if ($state === ModerationState::Pending) {
            if ($settings->isStaffNotificationEnabled(Settings::NOTIFICATION_MODERATOR_PENDING)) {
                $this->queue(self::TYPE_MODERATOR, $comment);
            }

            // Pending: no author/reply/subscribe participant notifications.
            return;
        }

        if ($state === ModerationState::Spam || $state === ModerationState::Removed) {
            // Spam/removed creates do not notify participants.
            return;
        }

        // Approved: public participant notifications.
        $this->_queueParticipantNotifications($comment);
    }

    /**
     * After a Moderation state change commits.
     */
    public function queueAfterModeration(
        Comment $comment,
        ModerationState $fromState,
        ModerationState $toState,
        string $action,
        ?int $actorUserId = null,
    ): void {
        $settings = CommentsPlugin::$plugin->getSettings();

        // Approved for the first time: delayed public notifications + optional author “approved” mail. That's
        // from Needs review, or straight from Spam or Removed, such as a false positive approved from the
        // Status menu or a waiting comment restored after it was removed by mistake. Holding and
        // re-approving a comment that's been public doesn't mail everyone again.
        if ($toState === ModerationState::Approved && $this->_isFirstPublication($comment, $fromState)) {
            if ($settings->isParticipantNotificationEnabled(Settings::NOTIFICATION_APPROVED)) {
                $this->queue(self::TYPE_MODERATOR_APPROVED, $comment);
            }

            $this->_queueParticipantNotifications($comment);
            $this->_queuePublishedMentionNotifications($comment);

            return;
        }

        // Otherwise approving it tells nobody again, apart from people mentioned while it waited, such as by an
        // author's edit that needed approval.
        if ($toState === ModerationState::Approved) {
            $this->queueMentionNotifications(
                $comment,
                CommentsPlugin::$plugin->getMentions()->takeIdentityIdsToNotifyOnApproval((int)$comment->id),
            );

            return;
        }

        // Mark spam from public: no participant fan-out.
        if ($toState === ModerationState::Spam) {
            return;
        }
    }

    public function queueForReport(Comment $comment, ReportRecord $report): void
    {
        $settings = CommentsPlugin::$plugin->getSettings();

        if ($settings->isStaffNotificationEnabled(Settings::NOTIFICATION_STAFF_REPORTED)) {
            // The reporter is left out of the staff they're telling.
            $reporterUserId = CommentsPlugin::$plugin->getIdentities()->getById((int)$report->identityId)?->userId;
            $this->queue(self::TYPE_FLAG, $comment, null, $reporterUserId ? (int)$reporterUserId : null);
        }
    }

    public function queueForModeratorEdit(Comment $comment): void
    {
        $settings = CommentsPlugin::$plugin->getSettings();

        if ($settings->isStaffNotificationEnabled(Settings::NOTIFICATION_MODERATOR_EDITED)) {
            $this->queue(self::TYPE_MODERATOR_EDIT, $comment);
        }
    }

    /**
     * Queue or send a single notification type. Uses Craft Queue when settings request it.
     */
    public function queue(string $type, Comment $comment, ?int $mentionedIdentityId = null, ?int $actorUserId = null): void
    {
        $settings = CommentsPlugin::$plugin->getSettings();

        if ($settings->useQueueForNotifications) {
            Craft::$app->getQueue()->push(new SendNotification([
                'commentId' => (int)$comment->id,
                'siteId' => $comment->siteId ? (int)$comment->siteId : null,
                'type' => $type,
                'mentionedIdentityId' => $mentionedIdentityId,
                'actorUserId' => $actorUserId,
                'deliveryKey' => StringHelper::UUID(),
            ]));

            return;
        }

        try {
            CommentsPlugin::$plugin->getComments()->triggerNotificationEmail($type, $comment, $mentionedIdentityId, $actorUserId);
        } catch (NotificationDeliveryException) {
            // Already logged. Without a queue job to fail, this shouldn't undo the comment being saved.
        }
    }

    /**
     * Name everyone a notification was for in `EVENT_AFTER_NOTIFY`.
     *
     * @param User[] $recipients
     */
    public function triggerAfterNotify(string $type, Comment $comment, ?ElementInterface $element, array $recipients): void
    {
        $recipients = array_values(array_filter($recipients, fn($recipient) => $recipient instanceof User));

        if ($recipients === [] || !$this->hasEventHandlers(self::EVENT_AFTER_NOTIFY)) {
            return;
        }

        $this->trigger(self::EVENT_AFTER_NOTIFY, new NotifyEvent([
            'type' => $type,
            'comment' => $comment,
            'owner' => $element,
            'recipients' => $recipients,
        ]));
    }

    public function queueMentionNotifications(Comment $comment, array $identityIds): void
    {
        if (!$identityIds || !CommentsPlugin::$plugin->getSettings()->isParticipantNotificationEnabled(Settings::NOTIFICATION_MENTION)) {
            return;
        }

        foreach ($identityIds as $identityId) {
            $this->queue(self::TYPE_MENTION, $comment, (int)$identityId);
        }
    }


    // Private Methods
    // =========================================================================

    private function _queuePublishedMentionNotifications(Comment $comment): void
    {
        $mentions = CommentsPlugin::$plugin->getMentions();
        $identityIds = $mentions->getIdentityIdsForComment((int)$comment->id);

        // Everyone mentioned is told now, including anyone marked to be told on approval.
        $mentions->takeIdentityIdsToNotifyOnApproval((int)$comment->id);

        $this->queueMentionNotifications(
            $comment,
            $mentions->newlyAddedIdentityIds(
                [],
                $identityIds,
                $comment->identityId ? (int)$comment->identityId : null,
            ),
        );
    }

    private function _queueParticipantNotifications(Comment $comment): void
    {
        $settings = CommentsPlugin::$plugin->getSettings();

        if ($settings->isParticipantNotificationEnabled(Settings::NOTIFICATION_OWNER)) {
            $this->queue(self::TYPE_AUTHOR, $comment);
        }

        if ($settings->isParticipantNotificationEnabled(Settings::NOTIFICATION_REPLY) && $comment->parentId) {
            $this->queue(self::TYPE_REPLY, $comment);
        }

        if ($settings->subscriptionTypes !== []) {
            $this->queue(self::TYPE_SUBSCRIBE, $comment);
        }
    }

    /**
     * Whether approving a comment publishes it for the first time. Comments 3 kept no moderation history,
     * so a comment imported as removed or spam may have been public there. Restoring or approving one
     * straight away doesn't announce it as new, while approving it from Needs review still does, as before.
     * A comment imported as waiting was never public, so approving it later from Spam or Removed does.
     */
    private function _isFirstPublication(Comment $comment, ModerationState $fromState): bool
    {
        if (CommentsPlugin::$plugin->getModeration()->wasPreviouslyPublic($comment)) {
            return false;
        }

        if ($fromState === ModerationState::Pending) {
            return true;
        }

        return !ModerationActionRecord::find()
            ->where([
                'commentId' => $comment->id,
                'action' => Moderation::ACTION_IMPORT,
                'toState' => [ModerationState::Removed->value, ModerationState::Spam->value],
            ])
            ->exists();
    }
}
