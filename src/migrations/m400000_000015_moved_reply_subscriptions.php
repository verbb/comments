<?php
namespace verbb\comments\migrations;

use verbb\comments\enums\SubscriptionType;

use craft\db\Migration;
use craft\db\Query;

/**
 * Moving a thread to another element left its reply subscriptions on the old element's conversation, where
 * nothing looks for them, so people stopped hearing about replies they followed and opt-outs were ignored.
 * They join their comment's conversation, as a move does now.
 */
class m400000_000015_moved_reply_subscriptions extends Migration
{
    // Public Methods
    // =========================================================================

    public function safeUp(): bool
    {
        $rows = (new Query())
            ->select(['s.commentId', 'c.conversationId'])
            ->distinct()
            ->from(['s' => '{{%comments_subscriptions}}'])
            ->innerJoin(['c' => '{{%comments_comments}}'], '[[c.id]] = [[s.commentId]]')
            ->where(['s.type' => SubscriptionType::Replies->value])
            ->andWhere(['not', ['c.conversationId' => null]])
            ->andWhere('[[s.conversationId]] <> [[c.conversationId]]')
            ->all($this->db);

        $commentIds = [];

        foreach ($rows as $row) {
            $commentIds[(int)$row['conversationId']][] = (int)$row['commentId'];
        }

        foreach ($commentIds as $conversationId => $ids) {
            foreach (array_chunk($ids, 500) as $chunk) {
                $this->_moveReplySubscriptions($chunk, $conversationId);
            }
        }

        return true;
    }

    public function safeDown(): bool
    {
        echo "m400000_000015_moved_reply_subscriptions cannot be reverted.\n";

        return false;
    }


    // Private Methods
    // =========================================================================

    /**
     * Keeps one reply subscription per person and comment, on the comment's conversation. A copy of what
     * `Subscriptions::moveReplySubscriptions()` does at the time of writing, so later changes to the service
     * don't change what this migration does on sites that haven't run it yet.
     */
    private function _moveReplySubscriptions(array $commentIds, int $conversationId): void
    {
        $rows = (new Query())
            ->select(['id', 'conversationId', 'identityId', 'commentId'])
            ->from('{{%comments_subscriptions}}')
            ->where(['commentId' => $commentIds, 'type' => SubscriptionType::Replies->value])
            ->orderBy(['dateUpdated' => SORT_DESC, 'id' => SORT_DESC])
            ->all($this->db);

        // A row on the comment's conversation is what the person has seen since the move, so it wins. The sort
        // is stable, so the rest stay newest first.
        usort($rows, fn(array $a, array $b): int => ((int)$b['conversationId'] === $conversationId) <=> ((int)$a['conversationId'] === $conversationId));

        $seen = [];
        $removeIds = [];
        $moveIds = [];

        foreach ($rows as $row) {
            $key = $row['identityId'] . ':' . $row['commentId'];

            if (isset($seen[$key])) {
                $removeIds[] = (int)$row['id'];

                continue;
            }

            $seen[$key] = true;

            if ((int)$row['conversationId'] !== $conversationId) {
                $moveIds[] = (int)$row['id'];
            }
        }

        // The older duplicates go first, so the moved rows can't collide on the unique key.
        if ($removeIds) {
            $this->delete('{{%comments_subscriptions}}', ['id' => $removeIds]);
        }

        if ($moveIds) {
            $this->update('{{%comments_subscriptions}}', ['conversationId' => $conversationId], ['id' => $moveIds], [], false);
        }
    }
}
