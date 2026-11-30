<?php
namespace verbb\comments\integrations;

use verbb\comments\Comments;
use verbb\comments\elements\Comment;
use verbb\comments\enums\ModerationState;
use verbb\comments\enums\RemovalReason;
use verbb\comments\services\Moderation;

use Craft;
use craft\console\controllers\McpController as ConsoleMcpController;
use craft\controllers\McpController;
use craft\elements\User;

use yii\base\UserException;

use InvalidArgumentException;

use Mcp\Exception\ToolCallException;

/**
 * Status changes from Craft's MCP server (Craft 5.12+), for `comments_set_status` and `elements_update`.
 *
 * A change runs through the same moderation decisions as the control panel, so its history, report
 * handling, spam feedback, notifications and `Moderation::EVENT_AFTER_CHANGE_STATE` are the same too.
 */
class CommentMcpModeration
{
    // Static Methods
    // =========================================================================

    /**
     * Whether a comment search is running for Craft's MCP server on behalf of someone who can't see comments.
     * Craft's `search_query` pages through results before checking who can see them, so its `nextOffset`
     * would still answer whether more comments match a search, including waiting and spam comments.
     *
     * This class has no Craft 5.12 parent, so `CommentQuery` can ask on any supported Craft version.
     */
    public static function hidesSearchResults(): bool
    {
        $controller = Craft::$app->controller;

        if (!$controller instanceof McpController && !$controller instanceof ConsoleMcpController) {
            return false;
        }

        $user = Craft::$app->getUser()->getIdentity();

        return !$user instanceof User || (!$user->admin && !$user->can('comments-view'));
    }


    // Constants
    // =========================================================================

    public const STATUSES = [
        Comment::STATUS_APPROVED,
        Comment::STATUS_PENDING,
        Comment::STATUS_SPAM,
        Comment::STATUS_REMOVED,
    ];


    // Public Methods
    // =========================================================================

    /**
     * Moves a comment to `$status` as `$actor`. Returns whether anything changed, and how.
     */
    public function change(Comment $comment, string $status, User $actor, ?string $reason = null, ?string $note = null): array
    {
        $moderation = Comments::$plugin->getModeration();
        $plan = $this->plan($comment, $status, $actor, $reason);
        $previous = $plan['previous'];

        if ($plan['decision'] === null && $plan['state'] === null) {
            return ['changed' => false, 'previousStatus' => $previous->value, 'status' => $previous->value, 'reportsDismissed' => false];
        }

        try {
            if ($plan['decision'] !== null) {
                $comment = $moderation->decide($comment, $plan['decision'], $actor, $reason, $note);
            } else {
                // Taking an approved or removed comment back for review has no decision of its own. The
                // comment's page does it through its Status menu, which is this.
                $comment = $moderation->setState($comment, $plan['state'], $actor);
                $note = trim((string)$note);

                if ($note !== '') {
                    $moderation->addNote($comment, $note, $actor);
                }
            }
        } catch (UserException|InvalidArgumentException $e) {
            throw new ToolCallException($e->getMessage());
        }

        $current = $moderation->currentState($comment);

        return [
            'changed' => true,
            'previousStatus' => $previous->value,
            'status' => $current->value,
            'reportsDismissed' => $plan['decision'] === Moderation::DECISION_KEEP,
        ];
    }

    /**
     * Works out how a comment reaches `$status`, refusing anything its moderators couldn't do in the
     * control panel. Changes nothing, so `elements_validate` can use it on its own.
     */
    public function plan(Comment $comment, string $status, User $actor, ?string $reason = null): array
    {
        $moderation = Comments::$plugin->getModeration();
        $target = in_array($status, self::STATUSES, true) ? ModerationState::from($status) : null;

        if (!$target) {
            throw new ToolCallException(sprintf('Invalid status “%s”. Use one of: %s.', $status, implode(', ', self::STATUSES)));
        }

        if (!$this->canAccess($comment, $actor)) {
            throw new ToolCallException("You can’t moderate comment {$comment->id}.");
        }

        // The same rules as everywhere else: nobody moderates their own comment, and a member token's origin
        // may not allow moderation at all.
        if (!$moderation->canModerateComment($actor, $comment)) {
            throw new ToolCallException((int)$comment->userId === (int)$actor->id
                ? "You can’t moderate your own comment ({$comment->id})."
                : "You can’t moderate comment {$comment->id}.");
        }

        $previous = $moderation->currentState($comment);

        // Approving or holding a removed comment would restore it, so it needs the same permission.
        if (($target === ModerationState::Removed || $previous === ModerationState::Removed) && !$moderation->canRemoveComment($actor)) {
            throw new ToolCallException('Removing or restoring a comment needs the “Trash other users’ comments” permission.');
        }

        $reason = $reason !== null && $reason !== '' ? $reason : null;

        if ($reason !== null && $target !== ModerationState::Removed) {
            throw new ToolCallException('A reason only applies when removing a comment.');
        }

        if ($reason !== null && !RemovalReason::tryFrom($reason)) {
            throw new ToolCallException(sprintf('Invalid reason “%s”. Use one of: %s.', $reason, implode(', ', array_column(RemovalReason::cases(), 'value'))));
        }

        if ($target === $previous) {
            // Approving a reported comment again is the control panel's Keep, which dismisses its reports.
            $keep = $target === ModerationState::Approved && $moderation->hasOpenReports($comment);

            return ['previous' => $previous, 'decision' => $keep ? Moderation::DECISION_KEEP : null, 'state' => null];
        }

        $decision = match ($target) {
            ModerationState::Approved => $previous === ModerationState::Removed ? Moderation::DECISION_RESTORE : Moderation::DECISION_APPROVE,
            ModerationState::Spam => Moderation::DECISION_SPAM,
            ModerationState::Removed => Moderation::DECISION_REMOVE,
            ModerationState::Pending => $previous === ModerationState::Spam ? Moderation::DECISION_NOT_SPAM : null,
        };

        return ['previous' => $previous, 'decision' => $decision, 'state' => $decision === null ? $target : null];
    }

    /**
     * Whether a comment is on a site `$actor` can edit. The control panel's comment index only offers
     * those sites, and a single-site install has nothing to check.
     */
    public function canAccess(Comment $comment, User $actor): bool
    {
        if (!Craft::$app->getIsMultiSite() || $actor->admin) {
            return true;
        }

        $site = Craft::$app->getSites()->getSiteById((int)$comment->siteId, true);

        return $site !== null && $actor->can('editSite:' . $site->uid);
    }

    /**
     * The IDs of the sites `$actor` can edit, or null on a single-site install, where every comment is on it.
     */
    public function editableSiteIds(User $actor): ?array
    {
        if (!Craft::$app->getIsMultiSite()) {
            return null;
        }

        $ids = [];

        foreach (Craft::$app->getSites()->getAllSites(true) as $site) {
            if ($actor->admin || $actor->can('editSite:' . $site->uid)) {
                $ids[] = (int)$site->id;
            }
        }

        return $ids;
    }
}
