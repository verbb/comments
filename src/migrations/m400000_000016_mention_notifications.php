<?php
namespace verbb\comments\migrations;

use craft\db\Migration;

/**
 * Marks a mention added while its comment waits for review after it was public, such as an author's
 * edit that needs approval again. Approving the comment doesn't tell everyone again, so this is how the
 * people mentioned by that edit are told once it's back on the site. Fresh installs add it through
 * `Install`.
 */
class m400000_000016_mention_notifications extends Migration
{
    // Public Methods
    // =========================================================================

    public function safeUp(): bool
    {
        if (!$this->db->columnExists('{{%comments_mentions}}', 'notifyOnApproval')) {
            $this->addColumn('{{%comments_mentions}}', 'notifyOnApproval', $this->boolean()->notNull()->defaultValue(false));
        }

        return true;
    }

    public function safeDown(): bool
    {
        if ($this->db->columnExists('{{%comments_mentions}}', 'notifyOnApproval')) {
            $this->dropColumn('{{%comments_mentions}}', 'notifyOnApproval');
        }

        return true;
    }
}
