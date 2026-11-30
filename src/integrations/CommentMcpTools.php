<?php
namespace verbb\comments\integrations;

use verbb\comments\Comments;
use verbb\comments\elements\Comment;
use verbb\comments\elements\db\CommentQuery;
use verbb\comments\enums\ModerationState;
use verbb\comments\enums\RemovalReason;
use verbb\comments\records\Report as ReportRecord;

use Craft;
use craft\base\ElementInterface;
use craft\elements\User;
use craft\helpers\DateTimeHelper;
use craft\mcp\attributes\RequiresPermission;
use craft\mcp\Authorization;
use craft\mcp\McpActor;
use craft\mcp\serializers\ElementSerializer;

use Throwable;

use Mcp\Capability\Attribute\McpTool;
use Mcp\Capability\Attribute\Schema;
use Mcp\Exception\ToolCallException;
use Mcp\Schema\ToolAnnotations;

/**
 * Comments' moderation tools for Craft's MCP server (Craft 5.12+). Comments themselves are read and changed
 * through the `elements_*` tools via CommentMcpAdapter.
 */
class CommentMcpTools
{
    // Constants
    // =========================================================================

    public const MAX_BATCH = 50;
    public const MAX_QUEUE = 50;
    public const MAX_THREAD = 200;

    private const QUEUES = ['needs-review', 'reported'];
    private const THREAD_STATUSES = [...CommentMcpModeration::STATUSES, Comment::STATUS_AUTHOR_REMOVED];


    // Properties
    // =========================================================================

    private CommentMcpModeration $_moderation;


    // Public Methods
    // =========================================================================

    public function __construct(
        private McpActor $_actor,
        private ElementSerializer $_elementSerializer,
    ) {
        $this->_moderation = new CommentMcpModeration();
    }

    #[McpTool(
        name: 'comments_moderation_queue',
        description: 'Lists comments waiting for a moderator, oldest first: those that need review (pending) and approved comments with open reports, with the reports’ reasons. Filter by the element the comments are on and by site.',
        annotations: new ToolAnnotations(readOnlyHint: true),
    )]
    #[RequiresPermission('comments-moderate')]
    public function moderationQueue(
        #[Schema(enum: ['all', 'needs-review', 'reported'], description: 'Which queue to list. all returns both.')]
        string $queue = 'all',
        #[Schema(description: 'Only comments on this element, such as an entry ID.')]
        ?int $elementId = null,
        #[Schema(description: 'Only comments posted on this site. Defaults to every site you can edit.')]
        ?int $siteId = null,
        #[Schema(minimum: 1, maximum: self::MAX_QUEUE, description: 'Comments to return from each queue.')]
        int $limit = 20,
        #[Schema(minimum: 0, description: 'Comments to skip. Only with a single queue.')]
        int $offset = 0,
    ): array {
        $actor = $this->_actor->user();

        if (!Comments::$plugin->getModeration()->canModerateComment($actor)) {
            throw new ToolCallException('You are not authorized to moderate comments.');
        }

        if ($queue !== 'all' && !in_array($queue, self::QUEUES, true)) {
            throw new ToolCallException('Invalid queue. Use all, needs-review or reported.');
        }

        if ($queue === 'all' && $offset > 0) {
            throw new ToolCallException('Choose needs-review or reported to page through a queue with offset.');
        }

        $limit = max(1, min($limit, self::MAX_QUEUE));
        $offset = max(0, $offset);
        $siteIds = $this->_siteIds($actor, $siteId);
        $result = ['queues' => []];

        foreach ($queue === 'all' ? self::QUEUES : [$queue] as $name) {
            $query = $this->_queueQuery($name, $elementId, $siteIds);
            $total = (int)(clone $query)->count();
            $comments = $query->offset($offset)->limit($limit)->all();

            $result['queues'][$name] = [
                'total' => $total,
                'offset' => $offset,
                'nextOffset' => $offset + count($comments) < $total ? $offset + count($comments) : null,
                'comments' => array_map(fn(Comment $comment) => $this->_queueItem($comment, $name, $actor), $comments),
            ];
        }

        return $result;
    }

    #[McpTool(
        name: 'comments_set_status',
        description: 'Changes the status of up to 50 comments through Comments’ moderation, as the control panel does, with the same history, notifications and events. Setting a reported comment that is already approved to approved keeps it and dismisses its reports. Each comment succeeds or fails on its own.',
        annotations: new ToolAnnotations(destructiveHint: true, idempotentHint: true),
    )]
    #[RequiresPermission('comments-moderate')]
    public function setStatus(
        #[Schema(items: ['type' => 'integer'], minItems: 1, maxItems: self::MAX_BATCH, description: 'IDs of the comments to change.')]
        array $commentIds,
        #[Schema(enum: CommentMcpModeration::STATUSES, description: 'approved publishes, pending holds for review, spam marks as spam, removed hides it (restorable).')]
        string $status,
        #[Schema(enum: [RemovalReason::OffTopic->value, RemovalReason::Harassment->value, RemovalReason::PersonalInformation->value, RemovalReason::Advertising->value, RemovalReason::Other->value], description: 'Why the comments are being removed. Only with status removed.')]
        ?string $reason = null,
        #[Schema(description: 'An internal note for other moderators, kept with each comment that changes.')]
        ?string $note = null,
    ): array {
        $actor = $this->_actor->user();
        $ids = array_values(array_unique(array_map('intval', $commentIds)));

        if (!$ids) {
            throw new ToolCallException('Provide at least one comment ID.');
        }

        if (count($ids) > self::MAX_BATCH) {
            throw new ToolCallException(sprintf('Change at most %d comments at a time.', self::MAX_BATCH));
        }

        if (!in_array($status, CommentMcpModeration::STATUSES, true)) {
            throw new ToolCallException(sprintf('Invalid status “%s”. Use one of: %s.', $status, implode(', ', CommentMcpModeration::STATUSES)));
        }

        if ($reason !== null && !RemovalReason::tryFrom($reason)) {
            throw new ToolCallException(sprintf('Invalid reason “%s”. Use one of: %s.', $reason, implode(', ', array_column(RemovalReason::cases(), 'value'))));
        }

        $comments = Comment::find()->id($ids)->status(null)->siteId('*')->indexBy('id')->all();
        $counts = ['changed' => 0, 'unchanged' => 0, 'failed' => 0];
        $results = [];

        foreach ($ids as $id) {
            $comment = $comments[$id] ?? null;

            // A comment on a site the moderator can't edit is as missing as one that doesn't exist.
            if (!$comment instanceof Comment || !$this->_moderation->canAccess($comment, $actor)) {
                $results[] = ['id' => $id, 'result' => 'failed', 'error' => 'Comment not found.'];
                $counts['failed']++;

                continue;
            }

            try {
                $change = $this->_moderation->change($comment, $status, $actor, $reason, $note);
            } catch (ToolCallException $e) {
                $results[] = ['id' => $id, 'result' => 'failed', 'error' => $e->getMessage()];
                $counts['failed']++;

                continue;
            } catch (Throwable $e) {
                Craft::error("Couldn’t change the status of comment {$id} through MCP: {$e->getMessage()}", __METHOD__);
                $results[] = ['id' => $id, 'result' => 'failed', 'error' => 'Couldn’t change this comment’s status.'];
                $counts['failed']++;

                continue;
            }

            $outcome = $change['changed'] ? 'changed' : 'unchanged';
            $counts[$outcome]++;
            $results[] = ['id' => $id, 'result' => $outcome, ...$change];
        }

        return ['status' => $status, ...$counts, 'results' => $results];
    }

    #[McpTool(
        name: 'comments_thread',
        description: 'Returns the comments on an element, such as an entry, as a nested thread, oldest first. Includes every status unless filtered, with a count of each.',
        annotations: new ToolAnnotations(readOnlyHint: true),
    )]
    #[RequiresPermission('comments-view')]
    public function thread(
        #[Schema(description: 'ID of the element the comments are on, such as an entry ID.')]
        int $elementId,
        #[Schema(description: 'Only comments posted on this site. Defaults to every site you can edit.')]
        ?int $siteId = null,
        #[Schema(items: ['type' => 'string', 'enum' => self::THREAD_STATUSES], description: 'Only comments with these statuses. Leave out for every status.')]
        array $statuses = [],
        #[Schema(minimum: 1, maximum: self::MAX_THREAD, description: 'The most comments to return.')]
        int $limit = 100,
    ): array {
        $actor = $this->_actor->user();

        if (!$actor->admin && !$actor->can('comments-view')) {
            throw new ToolCallException('You are not authorized to view comments.');
        }

        foreach ($statuses as $status) {
            if (!in_array($status, self::THREAD_STATUSES, true)) {
                throw new ToolCallException(sprintf('Invalid status “%s”. Use any of: %s.', $status, implode(', ', self::THREAD_STATUSES)));
            }
        }

        $limit = max(1, min($limit, self::MAX_THREAD));
        $siteIds = $this->_siteIds($actor, $siteId);
        $base = Comment::find()->ownerId($elementId)->siteId($siteIds);

        $counts = [];

        foreach (self::THREAD_STATUSES as $status) {
            $counts[$status] = (int)(clone $base)->status($status)->count();
        }

        $comments = (clone $base)
            ->status($statuses ?: null)
            ->orderBy(['commentDate' => SORT_ASC, 'elements.id' => SORT_ASC])
            ->limit($limit + 1)
            ->all();
        $truncated = count($comments) > $limit;
        $comments = array_slice($comments, 0, $limit);

        return [
            'element' => $this->_element($elementId, $siteId, $actor),
            'counts' => $counts,
            'count' => count($comments),
            'truncated' => $truncated,
            'comments' => $this->_tree($comments),
        ];
    }


    // Private Methods
    // =========================================================================

    /**
     * The sites to read, which are those the actor can edit. The control panel's comment index only
     * offers those, and a single-site install reads every comment.
     */
    private function _siteIds(User $actor, ?int $siteId): int|array|string
    {
        $editable = $this->_moderation->editableSiteIds($actor);

        if ($siteId === null) {
            return $editable === null ? '*' : ($editable ?: [0]);
        }

        if (!Craft::$app->getSites()->getSiteById($siteId, true) || ($editable !== null && !in_array($siteId, $editable, true))) {
            throw new ToolCallException("No site {$siteId} you can edit exists.");
        }

        return $siteId;
    }

    /**
     * The control panel's Needs review and Reported sources, oldest first so nothing waits longest by accident.
     */
    private function _queueQuery(string $queue, ?int $elementId, int|array|string $siteIds): CommentQuery
    {
        $query = Comment::find()
            ->status(null)
            ->siteId($siteIds)
            ->orderBy(['commentDate' => SORT_ASC, 'elements.id' => SORT_ASC]);

        if ($queue === 'needs-review') {
            // A comment its author has deleted needs no decision.
            $query->moderationState(ModerationState::Pending->value)->authorRemoved(false);
        } else {
            $query->moderationState(ModerationState::Approved->value)->hasOpenReports(true);
        }

        if ($elementId !== null) {
            $query->ownerId($elementId);
        }

        return $query;
    }

    private function _queueItem(Comment $comment, string $queue, User $actor): array
    {
        $item = $this->_serialize($comment);
        $item['element'] = $this->_owner($comment, $actor);

        if ($queue === 'reported') {
            $item['reports'] = array_map(static fn(ReportRecord $report): array => [
                'reason' => $report->reason,
                'details' => $report->details,
                'dateCreated' => $report->dateCreated ? DateTimeHelper::toIso8601(DateTimeHelper::toDateTime($report->dateCreated)) : null,
            ], Comments::$plugin->getReports()->getOpenForComment((int)$comment->id));
        }

        return $item;
    }

    /**
     * Nests comments under the comment they reply to. A reply whose parent was filtered out or cut off by
     * the limit starts its own branch, keeping its `parentId`.
     */
    private function _tree(array $comments): array
    {
        $ids = [];
        $children = [];

        foreach ($comments as $comment) {
            $ids[(int)$comment->id] = true;
        }

        foreach ($comments as $comment) {
            $parentId = $comment->parentId && isset($ids[(int)$comment->parentId]) ? (int)$comment->parentId : 0;
            $children[$parentId][] = $comment;
        }

        $build = function(int $parentId) use (&$build, $children): array {
            return array_map(fn(Comment $comment): array => [
                ...$this->_serialize($comment),
                'replies' => $build((int)$comment->id),
            ], $children[$parentId] ?? []);
        };

        return $build(0);
    }

    private function _serialize(Comment $comment): array
    {
        // Through Craft's serializer, so `ElementSerializer::EVENT_SERIALIZING` handlers see it too.
        return $this->_elementSerializer->serialize($comment, fields: []);
    }

    /**
     * The element a comment is on, when the actor can see it. Moderating a comment doesn't grant access to it.
     */
    private function _owner(Comment $comment, User $actor): ?array
    {
        $owner = $comment->getOwner();

        return $owner ? $this->_elementSummary($owner, $actor) : null;
    }

    private function _element(int $elementId, ?int $siteId, User $actor): array
    {
        $element = Craft::$app->getElements()->getElementById($elementId, null, $siteId ?? '*');

        return ($element ? $this->_elementSummary($element, $actor) : null) ?? ['id' => $elementId];
    }

    private function _elementSummary(ElementInterface $element, User $actor): ?array
    {
        if (!Authorization::allows($actor, 'view', $element)) {
            return null;
        }

        return [
            'id' => (int)$element->id,
            'type' => $element::class,
            'title' => (string)$element,
            'siteId' => (int)$element->siteId,
            'url' => $element->getUrl(),
            'cpEditUrl' => $element->getCpEditUrl(),
        ];
    }
}
