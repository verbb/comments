<?php
namespace verbb\comments\queue\jobs;

use verbb\comments\Comments;

use Craft;
use craft\queue\BaseJob;

/**
 * Concrete notification delivery job. Payload is stable scalars only — no serialized elements.
 */
class SendNotification extends BaseJob
{
    // Properties
    // =========================================================================

    public int $commentId;
    public ?int $siteId = null;
    public string $type;
    public ?int $mentionedIdentityId = null;
    public ?int $actorUserId = null;

    // Stays the same when the job is retried, so a retry skips everyone it already emailed. Jobs queued
    // before it existed have none and send to everyone again.
    public ?string $deliveryKey = null;


    // Public Methods
    // =========================================================================

    public function getDescription(): ?string
    {
        // Craft also asks for this just before running the job, where an error would stop the rest of the queue. Comments’
        // translations aren’t available while the plugin is disabled.
        return Comments::$plugin ? Craft::t('comments', 'Sending comment notification.') : 'Sending comment notification.';
    }

    public function execute($queue): void
    {
        $this->setProgress($queue, 0);

        $comment = Comments::$plugin->getComments()->getCommentById($this->commentId, $this->siteId);

        // Trashed or deleted since this was queued, so there's nothing left to tell anyone about.
        if (!$comment) {
            return;
        }

        // Throws if any recipient couldn't be reached, leaving the job failed in the queue manager.
        Comments::$plugin->getComments()->triggerNotificationEmail(
            $this->type,
            $comment,
            $this->mentionedIdentityId,
            $this->actorUserId,
            $this->deliveryKey,
        );

        $this->setProgress($queue, 1);
    }
}
