<?php

use craft\console\controllers\McpController as ConsoleMcpController;
use craft\elements\User;
use craft\mcp\capabilities\Elements as ElementTools;
use craft\mcp\capabilities\Search as SearchTools;
use craft\mcp\CapabilityDiscovery;
use craft\mcp\elements\ElementAdapterRegistry;
use craft\mcp\serializers\ElementSerializer;
use craft\services\Mcp as McpService;
use craft\services\UserPermissions;
use Mcp\Exception\ToolCallException;
use Mcp\Schema\Request\CallToolRequest;
use Mcp\Server\RequestContext;
use Mcp\Server\Session\InMemorySessionStore;
use Mcp\Server\Session\Session;
use Tests\Support\Fixtures\CommentsFixtureFactory;
use Tests\Support\Fixtures\MultiSiteFixtureFactory;
use verbb\comments\Comments;
use verbb\comments\elements\Comment;
use verbb\comments\enums\ModerationState;
use verbb\comments\events\ModerationEvent;
use verbb\comments\integrations\CommentMcpAdapter;
use verbb\comments\integrations\CommentMcpTools;
use verbb\comments\models\CommentSubmission;
use verbb\comments\services\Moderation;
use yii\base\Event;

/**
 * Craft 5.12's MCP server: the comment element adapter, Comments' moderation tools, the serializer
 * handler that keeps addresses admin-only, and the search guard for people who can't see comments.
 */

uses()->group('mcp');

beforeEach(function() {
    if (!class_exists(ElementAdapterRegistry::class)) {
        $this->markTestSkipped('Craft’s MCP server needs Craft 5.12 or later.');
    }

    $settings = Comments::$plugin->getSettings();
    $settings->requireModeration = false;
    $settings->participantNotifications = [];
    $settings->staffNotifications = [];

    $this->admin = Craft::$app->getUser()->getIdentity();
    // Nobody moderates their own comment, so the admin acting here doesn't write them.
    $this->author = CommentsFixtureFactory::user('mcpAuthor');
    $this->mcp = Craft::$app->get('mcp');
    $this->tools = fn(): CommentMcpTools => $this->mcp->getCapabilityContainer()->get(CommentMcpTools::class);
    $this->elements = fn(): ElementTools => $this->mcp->getCapabilityContainer()->get(ElementTools::class);
    $this->context = fn(string $tool, array $arguments = []): RequestContext => new RequestContext(
        new Session(new InMemorySessionStore()),
        new CallToolRequest($tool, $arguments),
    );

    // A user with exactly these permissions, the cache cleared so they apply straight away.
    $this->user = function(array $permissions, array $attributes = []): User {
        $user = CommentsFixtureFactory::user('mcp' . bin2hex(random_bytes(3)));

        foreach ($attributes as $name => $value) {
            $user->$name = $value;
        }

        if ($attributes) {
            expect(Craft::$app->getElements()->saveElement($user))->toBeTrue();
        }

        // Every site unless the test says which, since another test may have added a second one.
        if (!array_filter($permissions, static fn(string $permission): bool => str_starts_with($permission, 'editSite:'))) {
            foreach (Craft::$app->getSites()->getAllSites(true) as $site) {
                $permissions[] = 'editSite:' . $site->uid;
            }
        }

        Craft::$app->set('userPermissions', new UserPermissions());
        expect(Craft::$app->getUserPermissions()->saveUserPermissions((int)$user->id, ['accessCp', ...$permissions]))->toBeTrue();

        return User::find()->id($user->id)->status(null)->one();
    };

    $this->as = function(User $user, callable $callback): mixed {
        $session = Craft::$app->getUser();
        $previous = $session->getIdentity();
        $session->setIdentity($user);

        try {
            return $callback();
        } finally {
            $session->setIdentity($previous);
        }
    };

    // A comment by `$author` in `$state`, posted through Comments rather than saved directly.
    $this->comment = function(string $text, ModerationState $state = ModerationState::Approved, ?User $author = null, $owner = null, array $extra = []): Comment {
        $owner ??= CommentsFixtureFactory::entry('MCP owner ' . uniqid());
        $comment = Comments::$plugin->getComments()->create(new CommentSubmission([
            'ownerId' => (int)$owner->id,
            'siteId' => (int)$owner->siteId,
            'content' => $text,
            'userId' => (int)($author ?? $this->author)->id,
            ...$extra,
        ]))->comment;

        if ($state !== ModerationState::Approved) {
            Comments::$plugin->getModeration()->setState($comment, $state);
        }

        return Comment::find()->id($comment->id)->status(null)->siteId('*')->one();
    };

    $this->report = function(Comment $comment, string $reason = 'spam', ?string $details = null): void {
        $reporter = CommentsFixtureFactory::user('mcpReporter');
        $identity = Comments::$plugin->getIdentities()->getOrCreateForUser($reporter);
        Comments::$plugin->getReports()->create((int)$comment->id, (int)$identity->id, $reason, $details);
    };

    $this->state = fn(Comment $comment): string => Comment::find()->id($comment->id)->status(null)->siteId('*')->one()->moderationState;
});

afterEach(function() {
    if (isset($this->mcp)) {
        $this->mcp->tokenScopes = null;
    }

    Craft::$app->controller = null;
});

it('registers the comment adapter under its own handle and the comment reference handle', function() {
    $registry = $this->mcp->getElementAdapterRegistry();

    expect($registry->handles())->toContain('comments')
        ->and($registry->find('comment'))->toBeInstanceOf(CommentMcpAdapter::class)
        ->and($registry->find('comments')->schema()['updateAttributes']['properties']['status']['enum'])
        ->toBe(['approved', 'pending', 'spam', 'removed']);
});

it('keeps addresses, IP addresses and user agents for admins, and never exposes spam protection data', function() {
    $guest = CommentsFixtureFactory::guestComment(CommentsFixtureFactory::entry(), 'A guest’s view', 'Pat Guest', 'pat@example.test');
    $guest->ipAddress = '203.0.113.9';
    $guest->userAgent = 'Test agent';
    Craft::$app->getElements()->saveElement($guest, false);

    $adapter = $this->mcp->getElementAdapterRegistry()->find('comments');
    $moderator = ($this->user)(['comments-view', 'comments-moderate']);

    $asAdmin = $adapter->serialize(Comment::find()->id($guest->id)->status(null)->one());
    $asModerator = ($this->as)($moderator, fn() => $adapter->serialize(Comment::find()->id($guest->id)->status(null)->one()));

    expect($asAdmin)->toMatchArray(['email' => 'pat@example.test', 'ipAddress' => '203.0.113.9', 'userAgent' => 'Test agent', 'authorName' => 'Pat Guest'])
        ->and($asAdmin)->not->toHaveKey('protection')
        ->and($asModerator)->toMatchArray(['id' => (int)$guest->id, 'comment' => 'A guest’s view', 'authorName' => 'Pat Guest', 'status' => 'approved'])
        ->and($asModerator)->not->toHaveKeys(['email', 'ipAddress', 'userAgent', 'url', 'protection', 'bodyContent']);
});

it('doesn’t show a member’s address as their name to anyone but admins', function() {
    $email = 'mcp-' . uniqid() . '@example.test';
    $member = ($this->user)([], ['username' => $email, 'email' => $email, 'firstName' => null, 'lastName' => null, 'fullName' => null]);
    $comment = ($this->comment)('Named by address', author: $member);
    $moderator = ($this->user)(['comments-view', 'comments-moderate']);
    $adapter = $this->mcp->getElementAdapterRegistry()->find('comments');

    $asModerator = ($this->as)($moderator, fn() => $adapter->serialize($comment));

    expect($asModerator['authorName'])->toBe('Member')
        ->and($adapter->serialize($comment)['authorName'])->toBe($email);
});

it('gives Craft’s own search tool the same comment shape', function() {
    $comment = CommentsFixtureFactory::guestComment(CommentsFixtureFactory::entry(), 'Searchable heliotrope comment', 'Sam Guest', 'sam@example.test');
    Craft::$app->getSearch()->indexElementAttributes($comment);
    $moderator = ($this->user)(['comments-view', 'comments-moderate']);

    $result = ($this->as)($moderator, fn() => $this->mcp->getCapabilityContainer()->get(SearchTools::class)->query(
        ($this->context)('search_query', ['query' => 'heliotrope']),
        'heliotrope',
        ['comment'],
        ['status' => null],
    ));
    $element = $result->structuredContent['results'][0]['element'] ?? null;

    expect($element)->not->toBeNull()
        ->and($element['id'])->toBe((int)$comment->id)
        ->and($element)->not->toHaveKeys(['email', 'ipAddress', 'userAgent', 'protection']);
});

it('doesn’t let Craft’s search tool hint at comments to someone who can’t see them', function() {
    $owner = CommentsFixtureFactory::entry();

    foreach (['first', 'second', 'third'] as $word) {
        $comment = ($this->comment)("Marigold {$word} waiting comment", ModerationState::Pending, owner: $owner);
        Craft::$app->getSearch()->indexElementAttributes($comment);
    }

    $editor = ($this->user)([]);
    $search = fn() => $this->mcp->getCapabilityContainer()->get(SearchTools::class)->query(
        ($this->context)('search_query', ['query' => 'marigold']),
        'marigold',
        ['comment'],
        ['status' => null, 'limit' => 1],
    )->structuredContent;

    // Outside an MCP request, a comment query searches as it always has.
    expect((int)Comment::find()->status(null)->search('marigold')->count())->toBe(3);

    Craft::$app->controller = new ConsoleMcpController('mcp', Craft::$app);

    $asEditor = ($this->as)($editor, $search);
    $asAdmin = $search();

    expect($asEditor['count'])->toBe(0)
        ->and($asEditor['pagination']['comment']['nextOffset'])->toBeNull()
        ->and($asAdmin['count'])->toBe(1)
        ->and($asAdmin['pagination']['comment']['nextOffset'])->toBe(1);
});

it('lists comments in every status for someone who can see comments, and refuses anyone else', function() {
    $owner = CommentsFixtureFactory::entry();
    $approved = ($this->comment)('Listed approved', owner: $owner);
    $spam = ($this->comment)('Listed spam', ModerationState::Spam, owner: $owner);
    $viewer = ($this->user)(['comments-view']);
    $list = fn() => ($this->elements)()->list(($this->context)('elements_list'), 'comments', ['ownerId' => (int)$owner->id]);

    $ids = array_column(($this->as)($viewer, $list)->structuredContent['elements'], 'id');

    expect($ids)->toBe([(int)$approved->id, (int)$spam->id]);
    expect(fn() => ($this->as)(($this->user)([]), $list))->toThrow(ToolCallException::class, 'not authorized to view comments');
});

it('lists the moderation queues oldest first, with report reasons, by element', function() {
    $owner = CommentsFixtureFactory::entry();
    $other = CommentsFixtureFactory::entry();
    $first = ($this->comment)('Waiting first', ModerationState::Pending, owner: $owner);
    $second = ($this->comment)('Waiting second', ModerationState::Pending, owner: $owner);
    $elsewhere = ($this->comment)('Waiting elsewhere', ModerationState::Pending, owner: $other);
    $reported = ($this->comment)('Reported one', owner: $owner);
    ($this->report)($reported, 'spam', 'Selling things');
    ($this->comment)('Fine and approved', owner: $owner);
    ($this->comment)('Already spam', ModerationState::Spam, owner: $owner);

    $queue = ($this->tools)()->moderationQueue(elementId: (int)$owner->id);

    expect(array_column($queue['queues']['needs-review']['comments'], 'id'))->toBe([(int)$first->id, (int)$second->id])
        ->and($queue['queues']['needs-review']['total'])->toBe(2)
        ->and(array_column($queue['queues']['reported']['comments'], 'id'))->toBe([(int)$reported->id])
        ->and($queue['queues']['reported']['comments'][0]['reports'][0])->toMatchArray(['reason' => 'spam', 'details' => 'Selling things'])
        ->and($queue['queues']['reported']['comments'][0]['element']['id'])->toBe((int)$owner->id);

    $all = ($this->tools)()->moderationQueue('needs-review', limit: 1);

    expect($all['queues'])->toHaveKey('needs-review')
        ->and($all['queues'])->not->toHaveKey('reported')
        ->and($all['queues']['needs-review']['total'])->toBe(3)
        ->and($all['queues']['needs-review']['nextOffset'])->toBe(1)
        ->and(array_column(($this->tools)()->moderationQueue('needs-review', offset: 2)['queues']['needs-review']['comments'], 'id'))->toBe([(int)$elsewhere->id]);
});

it('refuses the moderation queue to someone who can’t moderate', function() {
    ($this->as)(($this->user)(['comments-view']), fn() => ($this->tools)()->moderationQueue());
})->throws(ToolCallException::class, 'not authorized to moderate');

it('changes several comments at once through Comments’ moderation, recording who did it', function() {
    $moderator = ($this->user)(['comments-view', 'comments-moderate']);
    $pending = ($this->comment)('Approve me', ModerationState::Pending);
    $approved = ($this->comment)('Already approved');
    $events = [];
    $handler = static function(ModerationEvent $event) use (&$events): void {
        $events[] = [$event->comment->id, $event->previousState, $event->state, $event->actor?->id];
    };
    Event::on(Moderation::class, Moderation::EVENT_AFTER_CHANGE_STATE, $handler);

    try {
        $result = ($this->as)($moderator, fn() => ($this->tools)()->setStatus([(int)$pending->id, (int)$approved->id, 999999], 'approved', note: 'Looks fine'));
    } finally {
        Event::off(Moderation::class, Moderation::EVENT_AFTER_CHANGE_STATE, $handler);
    }

    $action = Comments::$plugin->getModeration()->getActions((int)$pending->id)[0];
    $results = array_column($result['results'], null, 'id');

    expect($result)->toMatchArray(['changed' => 1, 'unchanged' => 1, 'failed' => 1])
        ->and($results[$pending->id])->toMatchArray(['result' => 'changed', 'previousStatus' => 'pending', 'status' => 'approved'])
        ->and($results[$approved->id]['result'])->toBe('unchanged')
        ->and($results[999999]['error'])->toBe('Comment not found.')
        ->and(($this->state)($pending))->toBe('approved')
        ->and($action->action)->toBe(Moderation::ACTION_APPROVE)
        ->and((int)$action->userId)->toBe((int)$moderator->id)
        ->and(Comments::$plugin->getModeration()->getNotes((int)$pending->id)[0]->note)->toBe('Looks fine')
        ->and($events)->toBe([[(int)$pending->id, ModerationState::Pending, ModerationState::Approved, (int)$moderator->id]]);
});

it('uses the control panel’s decision for each change', function(ModerationState $from, string $to, string $action) {
    $moderator = ($this->user)(['comments-view', 'comments-moderate', 'comments-trash']);
    $comment = ($this->comment)('Decision ' . $to, $from);

    $result = ($this->as)($moderator, fn() => ($this->tools)()->setStatus([(int)$comment->id], $to));

    expect($result['changed'])->toBe(1)
        ->and(($this->state)($comment))->toBe($to)
        ->and(Comments::$plugin->getModeration()->getActions((int)$comment->id)[0]->action)->toBe($action);
})->with([
    'spam to pending is Not spam' => [ModerationState::Spam, 'pending', Moderation::ACTION_MARK_NOT_SPAM],
    'removed to approved is Restore' => [ModerationState::Removed, 'approved', Moderation::ACTION_RESTORE],
    'approved to pending holds it' => [ModerationState::Approved, 'pending', Moderation::ACTION_HOLD],
    'pending to spam' => [ModerationState::Pending, 'spam', Moderation::ACTION_MARK_SPAM],
]);

it('keeps a reported comment and dismisses its reports when it’s approved again', function() {
    $comment = ($this->comment)('Reported but fine');
    ($this->report)($comment);

    $result = ($this->tools)()->setStatus([(int)$comment->id], 'approved');
    Comments::$plugin->getModeration()->clearQueueCounts();

    expect($result['results'][0])->toMatchArray(['result' => 'changed', 'status' => 'approved', 'reportsDismissed' => true])
        ->and(Comments::$plugin->getReports()->getOpenForComment((int)$comment->id))->toBe([])
        ->and(Comments::$plugin->getModeration()->getQueueCounts()['reported'])->toBe(0);
});

it('resolves reports and keeps the reason when a reported comment is removed', function() {
    $comment = ($this->comment)('Reported and removed');
    ($this->report)($comment);

    ($this->tools)()->setStatus([(int)$comment->id], 'removed', 'harassment');

    expect(($this->state)($comment))->toBe('removed')
        ->and(Comments::$plugin->getModeration()->getActions((int)$comment->id)[0]->reason)->toBe('harassment')
        ->and(Comments::$plugin->getReports()->getOpenForComment((int)$comment->id))->toBe([]);
});

it('applies the control panel’s moderation permissions to each comment', function() {
    $moderator = ($this->user)(['comments-view', 'comments-moderate']);
    $own = ($this->comment)('My own', ModerationState::Pending, $moderator);
    $other = ($this->comment)('Someone else’s', ModerationState::Pending);
    $removed = ($this->comment)('Removed already', ModerationState::Removed);

    $result = ($this->as)($moderator, fn() => ($this->tools)()->setStatus([(int)$own->id, (int)$other->id], 'removed'));
    $restore = ($this->as)($moderator, fn() => ($this->tools)()->setStatus([(int)$removed->id], 'pending'));

    expect(array_column($result['results'], 'error'))->toBe([
        'You can’t moderate your own comment (' . $own->id . ').',
        'Removing or restoring a comment needs the “Trash other users’ comments” permission.',
    ])
        ->and($restore['results'][0]['error'])->toBe('Removing or restoring a comment needs the “Trash other users’ comments” permission.')
        ->and(($this->state)($other))->toBe('pending')
        ->and(($this->state)($removed))->toBe('removed');
});

it('refuses a batch over the cap and a reason without a removal', function() {
    $comment = ($this->comment)('Reason check', ModerationState::Pending);

    expect(fn() => ($this->tools)()->setStatus(range(1, CommentMcpTools::MAX_BATCH + 1), 'approved'))->toThrow(ToolCallException::class, 'at most 50')
        ->and(($this->tools)()->setStatus([(int)$comment->id], 'approved', 'harassment')['results'][0]['error'])->toBe('A reason only applies when removing a comment.')
        ->and(fn() => ($this->tools)()->setStatus([(int)$comment->id], 'trashed'))->toThrow(ToolCallException::class, 'Invalid status')
        ->and(($this->state)($comment))->toBe('pending');
});

it('changes a status through elements_update and checks one through elements_validate', function() {
    $comment = ($this->comment)('Update me', ModerationState::Pending);

    $validated = ($this->elements)()->validate('comments', id: (int)$comment->id, attributes: ['status' => 'spam']);
    expect($validated['valid'])->toBeTrue()
        ->and(($this->state)($comment))->toBe('pending');

    $updated = ($this->elements)()->update('comments', id: (int)$comment->id, attributes: ['status' => 'spam', 'note' => 'Link farm']);

    expect($updated['element'])->toMatchArray(['id' => (int)$comment->id, 'status' => 'spam', 'moderationState' => 'spam'])
        ->and($updated['moderation'])->toMatchArray(['changed' => true, 'previousStatus' => 'pending'])
        ->and(fn() => ($this->elements)()->update('comments', id: (int)$comment->id, attributes: ['comment' => 'Edited']))->toThrow(ToolCallException::class)
        ->and(fn() => ($this->elements)()->update('comments', id: (int)$comment->id, attributes: ['status' => 'approved'], fields: ['anything' => 'x']))->toThrow(ToolCallException::class, 'custom fields')
        ->and(fn() => ($this->elements)()->create('comments', ['status' => 'approved']))->toThrow(ToolCallException::class);
});

it('only deletes for someone with the Delete comments permission', function() {
    $comment = ($this->comment)('Delete me');
    $moderator = ($this->user)(['comments-view', 'comments-moderate', 'comments-trash']);

    expect(fn() => ($this->as)($moderator, fn() => ($this->elements)()->delete('comments', id: (int)$comment->id)))->toThrow(ToolCallException::class)
        ->and(($this->elements)()->delete('comments', id: (int)$comment->id)['deleted'])->toBeTrue();
});

it('returns an element’s comments as a nested thread with a count of each status', function() {
    $owner = CommentsFixtureFactory::entry('Thread owner');
    $root = ($this->comment)('Root', owner: $owner);
    $reply = ($this->comment)('Reply', owner: $owner, extra: ['parentId' => (int)$root->id]);
    ($this->comment)('Nested reply', owner: $owner, extra: ['parentId' => (int)$reply->id]);
    $spam = ($this->comment)('Spam root', ModerationState::Spam, owner: $owner);

    $thread = ($this->tools)()->thread((int)$owner->id);

    expect($thread['element'])->toMatchArray(['id' => (int)$owner->id, 'type' => $owner::class, 'title' => (string)$owner])
        ->and($thread['counts'])->toMatchArray(['approved' => 3, 'spam' => 1, 'pending' => 0])
        ->and(array_column($thread['comments'], 'id'))->toBe([(int)$root->id, (int)$spam->id])
        ->and($thread['comments'][0]['replies'][0]['comment'])->toBe('Reply')
        ->and($thread['comments'][0]['replies'][0]['replies'][0]['comment'])->toBe('Nested reply')
        ->and($thread['truncated'])->toBeFalse();

    $approvedOnly = ($this->tools)()->thread((int)$owner->id, statuses: ['approved'], limit: 2);

    expect($approvedOnly['count'])->toBe(2)
        ->and($approvedOnly['truncated'])->toBeTrue()
        ->and(array_column($approvedOnly['comments'], 'id'))->toBe([(int)$root->id]);
});

it('keeps moderators to the sites they can edit', function() {
    ['primary' => $primary, 'secondary' => $secondary] = MultiSiteFixtureFactory::sameOwnerDifferentSites('MCP multi-site owner');
    // Craft remembers whether it's multi-site for the request, and element queries ignore `siteId` while it
    // thinks it isn't, so the second site may need it to check again.
    Craft::$app->getIsMultiSite(true);
    Craft::$app->getIsMultiSite(true, true);
    $here = ($this->comment)('Primary site waiting', ModerationState::Pending, owner: $primary);
    $there = ($this->comment)('Secondary site waiting', ModerationState::Pending, owner: $secondary);
    $moderator = ($this->user)(['comments-view', 'comments-moderate', 'editSite:' . Craft::$app->getSites()->getPrimarySite()->uid]);

    $queue = ($this->as)($moderator, fn() => ($this->tools)()->moderationQueue('needs-review'));
    $change = ($this->as)($moderator, fn() => ($this->tools)()->setStatus([(int)$there->id], 'approved'));

    expect(array_column($queue['queues']['needs-review']['comments'], 'id'))->toBe([(int)$here->id])
        ->and($change['results'][0]['error'])->toBe('Comment not found.')
        ->and(($this->state)($there))->toBe('pending')
        ->and(fn() => ($this->as)($moderator, fn() => ($this->tools)()->thread((int)$secondary->id, (int)$secondary->siteId)))->toThrow(ToolCallException::class, 'you can edit')
        ->and(array_column(($this->tools)()->moderationQueue('needs-review', siteId: (int)$secondary->siteId)['queues']['needs-review']['comments'], 'id'))->toBe([(int)$there->id]);

    // Asking for the other site by ID can't widen what elements_list reads.
    $listed = ($this->as)($moderator, fn() => ($this->elements)()->list(($this->context)('elements_list'), 'comments', ['siteId' => (int)$secondary->siteId, 'status' => null]));

    expect($listed->structuredContent['elements'])->toBe([])
        ->and($listed->structuredContent['nextOffset'])->toBeNull()
        ->and(fn() => ($this->as)($moderator, fn() => ($this->elements)()->get('comments', id: (int)$there->id)))->toThrow(ToolCallException::class, 'not found');
});

it('finds a comment on another site for elements_validate and elements_restore when given its siteId, as its notes say', function() {
    ['secondary' => $secondary] = MultiSiteFixtureFactory::sameOwnerDifferentSites('MCP other-site owner');
    Craft::$app->getIsMultiSite(true);
    Craft::$app->getIsMultiSite(true, true);
    $comment = ($this->comment)('Waiting on the other site', ModerationState::Pending, owner: $secondary);
    $siteId = (int)$secondary->siteId;
    $notes = implode(' ', $this->mcp->getElementAdapterRegistry()->find('comments')->schema()['notes']);

    expect($notes)->toContain('elements_validate and elements_restore only find a comment on another site when you pass its siteId')
        ->and(($this->elements)()->validate('comments', id: (int)$comment->id, siteId: $siteId, attributes: ['status' => 'approved'])['valid'])->toBeTrue()
        ->and(($this->elements)()->delete('comments', id: (int)$comment->id)['deleted'])->toBeTrue()
        ->and(($this->elements)()->restore('comments', id: (int)$comment->id, siteId: $siteId)['restored'])->toBeTrue()
        ->and(Comment::find()->id($comment->id)->status(null)->siteId($siteId)->one())->not->toBeNull();
});

it('keeps the status tool out of read-only and public discovery, and the tools from people without the permissions', function() {
    $discovery = new CapabilityDiscovery(Craft::$app->getConfig()->getGeneral(), $this->mcp->getCapabilityRegistry());
    $names = fn() => array_keys($discovery->discover(CRAFT_BASE_PATH, [])->getTools());

    $this->mcp->tokenScopes = [McpService::SCOPE_READ];
    expect($names())->toContain('comments_moderation_queue', 'comments_thread')
        ->not->toContain('comments_set_status');

    $this->mcp->tokenScopes = [McpService::SCOPE_WRITE];
    $tools = $discovery->discover(CRAFT_BASE_PATH, [])->getTools();
    expect($tools)->toHaveKey('comments_set_status')
        ->and($tools['comments_set_status']->tool->inputSchema['properties']['status']['enum'])->toBe(['approved', 'pending', 'spam', 'removed'])
        ->and(array_keys($discovery->discoverPublic(CRAFT_BASE_PATH, [])->getTools()))->not->toContain('comments_moderation_queue', 'comments_set_status', 'comments_thread');

    $viewer = ($this->user)(['comments-view']);
    expect(($this->as)($viewer, $names))->toContain('comments_thread')
        ->not->toContain('comments_moderation_queue', 'comments_set_status');
});

it('shows the public server only what the site’s own thread shows', function() {
    $approved = CommentsFixtureFactory::guestComment(CommentsFixtureFactory::entry(), 'Public comment', 'Pub Guest', 'pub@example.test');
    $waiting = ($this->comment)('Waiting comment', ModerationState::Pending);
    $serializer = $this->mcp->getCapabilityContainer()->get(ElementSerializer::class);

    $public = $serializer->serialize($approved, public: true);

    expect($public)->toMatchArray(['id' => (int)$approved->id, 'comment' => 'Public comment', 'authorName' => 'Pub Guest'])
        ->and($public)->not->toHaveKeys(['email', 'ipAddress', 'userAgent', 'moderationState', 'heldReason', 'cpEditUrl'])
        ->and($serializer->serialize($waiting, public: true))->toBe(['type' => Comment::class, 'id' => (int)$waiting->id, 'status' => 'pending']);
});
