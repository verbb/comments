<?php
namespace verbb\comments\migrations;

use craft\db\Migration;

/**
 * Counting the comments waiting for review, for the badge on every control panel page a moderator opens,
 * scanned the whole comments table. Installs and upgrades from Comments 3 create this index now.
 */
class m400000_000017_moderation_queue_index extends Migration
{
    // Public Methods
    // =========================================================================

    public function safeUp(): bool
    {
        $this->createIndexIfMissing('{{%comments_comments}}', ['moderationState', 'authorRemovedAt']);

        return true;
    }

    public function safeDown(): bool
    {
        echo "m400000_000017_moderation_queue_index cannot be reverted.\n";

        return false;
    }
}
