<?php
use verbb\comments\Comments;
use verbb\comments\elements\Comment;
use verbb\comments\queue\jobs\FetchAvatars;
use verbb\comments\queue\jobs\SendEmailConfirmation;
use verbb\comments\queue\jobs\SendNotification;

/** Craft doesn’t load a disabled plugin, so it has no instance or translations. */
function whileCommentsIsDisabled(Closure $callback): mixed
{
    $plugin = Comments::$plugin;
    $i18n = Craft::$app->getI18n();
    $translations = $i18n->translations['comments'];

    Comments::$plugin = null;
    unset($i18n->translations['comments']);

    try {
        return $callback();
    } finally {
        Comments::$plugin = $plugin;
        $i18n->translations['comments'] = $translations;
    }
}

it('keeps a waiting job without stopping the queue while Comments is disabled', function(string $jobClass, array $config, string $description) {
    $queue = Craft::$app->getQueue();
    $job = new $jobClass($config);
    $id = $queue->push($job);

    try {
        expect($job->getDescription())->toBe($description);

        whileCommentsIsDisabled(function() use ($queue, $id, $description) {
            expect($queue->getJobDetails($id)['job']->getDescription())->toBe($description)
                // An error while Craft names the job is thrown from here, and ends the whole run.
                ->and($queue->executeJob($id))->toBeTrue()
                ->and($queue->isFailed($id))->toBeTrue('The job is kept, so it can be retried once Comments is enabled.');
        });
    } finally {
        $queue->release($id);
    }
})->with([
    'avatars' => [FetchAvatars::class, ['identityIds' => [0]], 'Fetching commenters’ Gravatar images.'],
    'email confirmation' => [SendEmailConfirmation::class, ['identityId' => 0, 'email' => 'guest@example.test', 'siteId' => 1], 'Sending comment email confirmation.'],
    'email notification' => [SendNotification::class, ['commentId' => 0, 'siteId' => 1, 'type' => 'admin'], 'Sending comment notification.'],
]);

it('names comments for Craft’s own jobs while Comments is disabled', function() {
    expect(Comment::displayName())->toBe('Comment')
        ->and(whileCommentsIsDisabled(fn(): string => Comment::displayName()))->toBe('Comment');
});
