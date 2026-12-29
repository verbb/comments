<?php
namespace verbb\comments\queue\jobs;

use verbb\comments\Comments;

use Craft;
use craft\queue\BaseJob;

/**
 * Fetches commenters' Gravatar images for the site to serve, away from the page that needed them.
 */
class FetchAvatars extends BaseJob
{
    // Properties
    // =========================================================================

    /** @var int[] */
    public array $identityIds = [];


    // Public Methods
    // =========================================================================

    public function getDescription(): ?string
    {
        // Craft also asks for this just before running the job, where an error would stop the rest of the queue. Comments’
        // translations aren’t available while the plugin is disabled.
        return Comments::$plugin ? Craft::t('comments', 'Fetching commenters’ Gravatar images.') : 'Fetching commenters’ Gravatar images.';
    }

    public function execute($queue): void
    {
        Comments::$plugin->getAvatars()->refresh($this->identityIds);
    }
}
