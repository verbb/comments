<?php
namespace verbb\comments\migrations;

use verbb\comments\Comments;

use craft\db\Migration;
use craft\db\Query;
use craft\db\Table;

/**
 * Comments 3's GraphQL mutations and its Feed Me element type saved comments without an owner site. Sites
 * that upgraded before the upgrade gave them the site the comment was saved on have them in no
 * conversation, so they're missing from their element's thread and counts. They take that site and join
 * their element's conversation there, as the upgrade does now.
 *
 * Only rows the upgrade migrated are changed, which have an identity. Fresh installs have none.
 */
class m400000_000014_owner_sites extends Migration
{
    // Constants
    // =========================================================================

    private const BATCH_SIZE = 500;


    // Public Methods
    // =========================================================================

    public function safeUp(): bool
    {
        $query = (new Query())
            ->select(['c.id', 'c.ownerId', 'siteId' => 'MIN([[es.siteId]])'])
            ->from(['c' => '{{%comments_comments}}'])
            ->innerJoin(['es' => Table::ELEMENTS_SITES], '[[es.elementId]] = [[c.id]]')
            ->where(['c.ownerSiteId' => null, 'c.conversationId' => null])
            ->andWhere(['not', ['c.ownerId' => null]])
            ->andWhere(['not', ['c.identityId' => null]])
            ->groupBy(['c.id', 'c.ownerId'])
            ->orderBy(['c.id' => SORT_ASC])
            ->limit(self::BATCH_SIZE);

        $conversationIds = [];
        $cursor = 0;

        do {
            $rows = (clone $query)->andWhere(['>', 'c.id', $cursor])->all($this->db);

            foreach ($rows as $row) {
                $conversationId = $this->_conversationId((int)$row['ownerId'], (int)$row['siteId']);
                $conversationIds[$conversationId] = true;

                $this->update('{{%comments_comments}}', [
                    'ownerSiteId' => (int)$row['siteId'],
                    'conversationId' => $conversationId,
                ], ['id' => $row['id']], [], false);

                $cursor = (int)$row['id'];
            }
        } while (count($rows) === self::BATCH_SIZE);

        // The counts and latest activity now include them.
        $conversations = Comments::$plugin->getConversations();

        foreach (array_keys($conversationIds) as $conversationId) {
            $conversations->rebuildAggregates($conversationId);
        }

        $conversations->clearCaches();

        return true;
    }

    public function safeDown(): bool
    {
        echo "m400000_000014_owner_sites cannot be reverted.\n";

        return false;
    }


    // Private Methods
    // =========================================================================

    /**
     * The element's conversation on the site, made as the upgrade makes it when there isn't one, without
     * checking the element is on that site.
     */
    private function _conversationId(int $ownerId, int $siteId): int
    {
        $id = (new Query())
            ->select(['id'])
            ->from('{{%comments_conversations}}')
            ->where(['ownerId' => $ownerId, 'siteId' => $siteId])
            ->scalar($this->db);

        if ($id) {
            return (int)$id;
        }

        $this->insert('{{%comments_conversations}}', [
            'ownerId' => $ownerId,
            'siteId' => $siteId,
        ]);

        return (int)$this->db->getLastInsertID('{{%comments_conversations}}');
    }
}
