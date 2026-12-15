<?php
use Tests\Support\Fixtures\CommentsFixtureFactory;
use verbb\comments\Comments;
use verbb\comments\elements\Comment;
use verbb\comments\exceptions\ProtectionException;
use verbb\comments\models\CommentSubmission;
use verbb\comments\models\Settings;
use verbb\protect\checks\RateLimit;
use verbb\protect\models\RequestSignals;
use verbb\protect\Protect;

/**
 * Minimum Time Between Comments: a wait of that many seconds after each person's last comment, by user or
 * by IP address for a guest, rather than one comment per window of the clock. Edits don't count.
 */

beforeEach(function() {
    $settings = Comments::$plugin->getSettings();
    $settings->requireModeration = false;
    $settings->participantNotifications = [];
    $settings->staffNotifications = [];
    $settings->securityFlooding = '60';
    $settings->allowGuest = true;

    $this->entry = CommentsFixtureFactory::entry('Comment wait ' . uniqid());
    $this->member = CommentsFixtureFactory::user('wait' . bin2hex(random_bytes(3)));
    $this->ip = '198.51.100.' . random_int(1, 254);

    $this->post = fn(string $text, array $extra = []) => Comments::$plugin->getComments()->create(new CommentSubmission([
        'ownerId' => (int)$this->entry->id,
        'siteId' => (int)$this->entry->siteId,
        'content' => $text,
        'protectionRequest' => new RequestSignals($this->ip),
        ...$extra,
    ]));

    // Moves the person's last comment back in time, as if they'd waited.
    $this->waited = function(string $who, int $seconds): void {
        $key = Protect::getInstance()->stateKey(['comments-wait', $who]);
        Craft::$app->getCache()->set($key, Craft::$app->getCache()->get($key) - $seconds, 60);
    };
});

it('refuses a member’s next comment until the wait after their last one has passed, wherever the clock is', function() {
    ($this->post)('First', ['userId' => (int)$this->member->id]);

    try {
        ($this->post)('Second', ['userId' => (int)$this->member->id]);
        $this->fail('The second comment should have been refused.');
    } catch (ProtectionException $e) {
        expect($e->errorCode)->toBe('rate_limited')
            ->and($e->httpStatus)->toBe(429)
            ->and($e->retryAfter)->toBeGreaterThanOrEqual(59)->toBeLessThanOrEqual(60);
    }

    ($this->waited)('user:' . $this->member->id, 30);

    expect(fn() => ($this->post)('Still too soon', ['userId' => (int)$this->member->id]))->toThrow(ProtectionException::class);

    ($this->waited)('user:' . $this->member->id, 31);

    expect(($this->post)('After the wait', ['userId' => (int)$this->member->id])->comment->id)->not->toBeNull()
        ->and((int)Comment::find()->ownerId($this->entry->id)->status(null)->count())->toBe(2);
});

it('keeps guests to a wait by IP address, and each person to their own', function() {
    ($this->post)('A guest', ['name' => 'Guest One', 'email' => 'one-' . uniqid() . '@example.test']);

    expect(fn() => ($this->post)('Another guest on the same address', ['name' => 'Guest Two', 'email' => 'two-' . uniqid() . '@example.test']))->toThrow(ProtectionException::class)
        ->and(($this->post)('A member on the same address', ['userId' => (int)$this->member->id])->comment->id)->not->toBeNull();
});

it('doesn’t count edits, or start the wait for a comment that wasn’t saved', function() {
    $admin = Craft::$app->getUser()->getIdentity();
    $comment = ($this->post)('Mine', ['userId' => (int)$admin->id])->comment;

    foreach (['Mine, edited', 'Mine, edited again'] as $text) {
        Comments::$plugin->getApi()->update(['uid' => $comment->uid, 'content' => ['format' => 'plain', 'text' => $text]]);
    }

    expect(Comment::find()->id($comment->id)->status(null)->one()->comment)->toBe('Mine, edited again');

    // A guest whose comment is refused as it's written can post another straight away.
    $this->ip = '203.0.113.' . random_int(1, 254);
    Comments::$plugin->getSettings()->maxReplyDepth = '0';

    expect(fn() => ($this->post)('A reply too deep', ['name' => 'Guest', 'email' => 'deep-' . uniqid() . '@example.test', 'parentId' => (int)$comment->id]))->toThrow(Exception::class, 'maximum reply depth')
        ->and(($this->post)('A comment instead', ['name' => 'Guest', 'email' => 'deep-' . uniqid() . '@example.test'])->comment->id)->not->toBeNull();
});

it('applies with spam protection off, and puts no fixed window in the protection plan', function() {
    $siteId = (int)Craft::$app->getSites()->getPrimarySite()->id;
    $settings = new Settings(['enableSpamChecks' => true, 'rateLimitEnabled' => false, 'securityFlooding' => 100000]);
    $rateLimits = array_filter(Comments::$plugin->getProtection()->plan($siteId, true, settings: $settings)->checks(), static fn($check): bool => $check instanceof RateLimit && $check->enabled);

    expect($rateLimits)->toBe([])
        ->and(Comments::$plugin->getProtection()->configurationError($settings))->toBeNull()
        ->and($settings->validate(['securityFlooding']))->toBeTrue()
        ->and(Comments::$plugin->getSettings()->enableSpamChecks)->toBeFalse();

    ($this->post)('First', ['userId' => (int)$this->member->id]);

    expect(fn() => ($this->post)('Second', ['userId' => (int)$this->member->id]))->toThrow(ProtectionException::class);
});

it('refuses someone still waiting before spam checks run, and caps the wait at a day', function() {
    Comments::$plugin->getSettings()->securityFlooding = '200000';
    $protection = Comments::$plugin->getProtection();
    $comment = new Comment(['userId' => (int)$this->member->id]);
    $request = new RequestSignals($this->ip);

    $protection->checkCommentWait($comment, $request);
    $protection->claimCommentWait($comment, $request);

    try {
        $protection->checkCommentWait($comment, $request);
        $this->fail('A comment during the wait should have been refused.');
    } catch (ProtectionException $e) {
        expect($e->retryAfter)->toBeGreaterThan(86000)->toBeLessThanOrEqual(86400);
    }
});
