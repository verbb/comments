<?php
namespace verbb\comments\integrations;

use verbb\comments\Comments;
use verbb\comments\elements\Comment;
use verbb\comments\enums\HeldReason;
use verbb\comments\enums\RemovalReason;
use verbb\comments\helpers\CommentsHelper;

use Craft;
use craft\base\Element;
use craft\base\ElementInterface;
use craft\elements\db\ElementQueryInterface;
use craft\elements\User;
use craft\helpers\DateTimeHelper;
use craft\mcp\elements\BaseElementAdapter;
use craft\mcp\ElementQueryCriteria;

use Mcp\Exception\ToolCallException;

/**
 * Exposes comments through Craft's `elements_*` MCP tools (Craft 5.12+): reading them, deleting them, and
 * changing their status through Comments' moderation. Creating comments and editing their text or custom
 * fields aren't supported.
 */
class CommentMcpAdapter extends BaseElementAdapter
{
    // Static Methods
    // =========================================================================

    public static function handle(): string
    {
        return 'comments';
    }

    public static function elementType(): string
    {
        return Comment::class;
    }

    /**
     * Whether the site's own thread shows this comment, so the public server can give its details.
     */
    public static function isPubliclyShown(Comment $comment): bool
    {
        return Comments::$plugin->getModeration()->currentState($comment)->isPubliclyVisible() && !$comment->authorRemovedAt;
    }

    /**
     * What a comment looks like to an MCP client, in place of every attribute Craft would otherwise include.
     * Addresses, IP addresses and user agents are for admins only, as in the control panel (D1), and the
     * public server gets only what the site's own thread shows.
     */
    public static function data(Comment $comment, bool $public): array
    {
        $moderation = Comments::$plugin->getModeration();
        $state = $moderation->currentState($comment);
        $user = $comment->getUser();
        $canViewAddresses = !$public && CommentsHelper::canViewAddresses();

        // With `useEmailAsUsername`, a member's name can be their address.
        $authorName = match (true) {
            $user instanceof User => $canViewAddresses ? (string)$user->getName() : CommentsHelper::publicUserName($user),
            $comment->isGuest() => $comment->name ?: Craft::t('comments', 'Guest'),
            default => Craft::t('comments', '[Deleted User]'),
        };

        if ($public) {
            // Craft's public server can list comments by their element status, which doesn't mean they're
            // approved, so a comment the site doesn't show is only its ID.
            if (!self::isPubliclyShown($comment)) {
                return ['type' => Comment::class, 'id' => (int)$comment->id, 'status' => $comment->getStatus()];
            }

            return [
                'type' => Comment::class,
                'id' => (int)$comment->id,
                'uid' => $comment->uid,
                'siteId' => (int)$comment->siteId,
                'ownerId' => $comment->ownerId,
                'parentId' => $comment->parentId,
                'rootId' => $comment->rootId,
                'depth' => $comment->depth,
                'authorName' => $authorName,
                'comment' => $comment->getComment(),
                'commentDate' => self::_date($comment->commentDate),
                'editedAt' => self::_date($comment->editedAt),
            ];
        }

        $heldReason = HeldReason::tryFrom((string)$comment->heldReason);

        $data = [
            'type' => Comment::class,
            'id' => (int)$comment->id,
            'uid' => $comment->uid,
            'siteId' => (int)$comment->siteId,
            // `author-removed` when its author deleted it, which keeps its moderation state for a restore.
            'status' => $comment->getStatus(),
            'moderationState' => $state->value,
            'heldReason' => $heldReason?->value,
            'heldReasonLabel' => $heldReason?->label(),
            'openReports' => $comment->id ? $comment->getFlags() : 0,
            'ownerId' => $comment->ownerId,
            'ownerSiteId' => $comment->ownerSiteId,
            'parentId' => $comment->parentId,
            'rootId' => $comment->rootId,
            'depth' => $comment->depth,
            'userId' => $comment->userId,
            'isGuest' => $comment->isGuest(),
            'authorName' => $authorName,
            'comment' => $comment->getComment(),
            'contentFormat' => $comment->contentFormat,
            'gifUrl' => $comment->gifUrl,
            'commentDate' => self::_date($comment->commentDate),
            'editedAt' => self::_date($comment->editedAt),
            'dateUpdated' => self::_date($comment->dateUpdated),
            'dateDeleted' => self::_date($comment->dateDeleted),
            'cpEditUrl' => $comment->getCpEditUrl(),
        ];

        if ($canViewAddresses) {
            $data['email'] = $comment->getAuthorEmail();
            $data['url'] = $comment->url;
            $data['ipAddress'] = $comment->ipAddress;
            $data['userAgent'] = $comment->userAgent;
        }

        return $data;
    }

    private static function _date(mixed $date): ?string
    {
        return $date ? (DateTimeHelper::toIso8601($date) ?: null) : null;
    }


    // Properties
    // =========================================================================

    private ?CommentMcpModeration $_moderation = null;


    // Public Methods
    // =========================================================================

    public function listQuery(User $actor): ElementQueryInterface
    {
        // Every comment is visible to someone who can see any, so listing is all or nothing, and a list
        // can't hint at comments its reader can't see.
        if (!$actor->admin && !$actor->can('comments-view')) {
            throw new ToolCallException('You are not authorized to view comments.');
        }

        $query = Comment::find()->status(null)->siteId('*')->orderBy('elements.id');
        $siteIds = $this->_moderation()->editableSiteIds($actor);

        // Applied to the query itself, so `siteId` criteria can't widen it.
        if ($siteIds !== null) {
            $query->andWhere(['elements_sites.siteId' => $siteIds ?: [0]]);
        }

        return $query;
    }

    public function canView(User $actor, ElementInterface $element): bool
    {
        return parent::canView($actor, $element)
            && $element instanceof Comment
            && $this->_moderation()->canAccess($element, $actor);
    }

    public function canDelete(User $actor, ElementInterface $element): bool
    {
        // The index's Delete action. A comment's own author deletes it from the site, which keeps it in place.
        return ($actor->admin || $actor->can('comments-delete'))
            && $element instanceof Comment
            && $this->_moderation()->canAccess($element, $actor);
    }

    public function serialize(ElementInterface $element, ?array $fields = null, bool $summary = false): array
    {
        // Comments' serializing handler replaces Craft's attributes with `data()`, wherever Craft serializes one.
        return $this->elementSerializer->serialize($element, fields: $fields);
    }

    public function fieldSchemaElement(?ElementInterface $element, array $context, User $actor): ElementInterface
    {
        throw new ToolCallException('Comments’ custom fields can’t be changed through MCP.');
    }

    public function update(ElementInterface $element, array $attributes, array $fields, User $actor): array
    {
        /* @var Comment $element */
        if ($fields !== []) {
            throw new ToolCallException('Comments’ custom fields can’t be changed through MCP.');
        }

        $result = $this->_moderation()->change(
            $element,
            (string)$attributes['status'],
            $actor,
            $attributes['reason'] ?? null,
            $attributes['note'] ?? null,
        );

        $comment = Comments::$plugin->getComments()->getCommentById((int)$element->id) ?? $element;

        return ['element' => $this->serialize($comment), 'moderation' => $result];
    }

    public function prepareValidation(ElementInterface $element, array $attributes, array $fields, User $actor): void
    {
        /* @var Comment $element */
        if ($fields !== []) {
            throw new ToolCallException('Comments’ custom fields can’t be changed through MCP.');
        }

        if (!isset($attributes['status'])) {
            return;
        }

        $this->_moderation()->plan($element, (string)$attributes['status'], $actor, $attributes['reason'] ?? null);

        // A status change isn't saved through the element, so the rules for an author saving it from the site,
        // which `elements_validate` checks, don't decide whether it can be made. The plan above does.
        $element->on(Element::EVENT_AFTER_VALIDATE, static fn() => $element->clearErrors());
    }


    // Protected Methods
    // =========================================================================

    protected function criteriaProperties(): array
    {
        return [
            'ownerId' => [...ElementQueryCriteria::IntegerOrIntegersSchema, 'description' => 'ID of the element the comments are on, such as an entry.'],
            'ownerSiteId' => [...ElementQueryCriteria::IntegerOrIntegersSchema, 'description' => 'Site ID of the element the comments are on.'],
            'userId' => [...ElementQueryCriteria::IntegerOrIntegersSchema, 'description' => 'ID of the member who wrote the comments.'],
            'parentId' => [...ElementQueryCriteria::IntegerOrIntegersSchema, 'description' => 'ID of the comment the comments reply to.'],
            'rootId' => [...ElementQueryCriteria::IntegerOrIntegersSchema, 'description' => 'ID of the top-level comment that starts the thread.'],
            'moderationState' => [...ElementQueryCriteria::StringOrStringsSchema, 'description' => 'approved, pending, spam or removed.'],
            'hasOpenReports' => ['type' => 'boolean', 'description' => 'Whether the comments have open reports.'],
            'authorRemoved' => ['type' => 'boolean', 'description' => 'Whether the comments were deleted by their author.'],
        ];
    }

    protected function updateAttributesSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'status' => ['type' => 'string', 'enum' => CommentMcpModeration::STATUSES, 'description' => 'The status to move the comment to.'],
                'reason' => ['type' => 'string', 'enum' => array_column(RemovalReason::cases(), 'value'), 'description' => 'Why the comment is being removed. Only with status removed.'],
                'note' => ['type' => 'string', 'description' => 'An internal note for other moderators, kept with the comment.'],
            ],
            'required' => ['status'],
            'additionalProperties' => false,
        ];
    }

    protected function notes(): array
    {
        return [
            'Comments list every status by default and use the status values approved, pending, spam and removed. author-removed means the comment’s author deleted it.',
            'elements_update changes a comment’s status through Comments’ moderation, as the control panel does, with the same history, notifications and events. Setting a reported comment that is already approved to approved keeps it and dismisses its reports.',
            'Use comments_moderation_queue for what is waiting, comments_set_status to change several comments at once, and comments_thread to read an element’s comments as a thread.',
            'Removing a comment (status removed) hides it and can be undone. elements_delete deletes it, which needs the Delete comments permission.',
            'Creating comments and editing their text or custom fields aren’t supported.',
            // Craft's validate and restore tools load the element themselves, from the site they're given or
            // the current one, rather than through this adapter's `findQuery()`.
            'A comment only exists on the site it was posted on. elements_validate and elements_restore only find a comment on another site when you pass its siteId, which elements_get and elements_list include.',
        ];
    }

    protected function findQuery(): ElementQueryInterface
    {
        // A comment only exists on the site it was posted on, which needn't be the primary one.
        return Comment::find()->status(null)->siteId('*');
    }


    // Private Methods
    // =========================================================================

    private function _moderation(): CommentMcpModeration
    {
        return $this->_moderation ??= new CommentMcpModeration();
    }
}
