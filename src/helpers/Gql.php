<?php
namespace verbb\comments\helpers;

use Craft;
use craft\errors\GqlException;
use craft\helpers\Gql as GqlHelper;

class Gql extends GqlHelper
{
    // Constants
    // =========================================================================

    /** The schema permission to read commenters' email addresses, which only private schemas honour. */
    public const EMAILS_SCOPE = 'commentEmails:read';


    // Static Methods
    // =========================================================================

    public static function canQueryComments($schema = null): bool
    {
        $allowedEntities = self::extractAllowedEntitiesFromSchema('read', $schema);

        return isset($allowedEntities['comments']);
    }

    public static function isPublicSchema(): bool
    {
        try {
            return Craft::$app->getGql()->getActiveSchema()->isPublic;
        } catch (GqlException) {
            return false;
        }
    }

    /**
     * Whether the active schema may read commenters' email addresses: a private schema given **View
     * commenters' email addresses** (SD-57). A public schema never may, whatever it's given.
     *
     * This runs for every comment query, and outside GraphQL no schema is active. Craft's `canSchema()`
     * logs an exception when it has to look for the schema itself, so the schema is found quietly here
     * and passed in.
     */
    public static function canReadCommentEmails(): bool
    {
        try {
            $schema = Craft::$app->getGql()->getActiveSchema();
        } catch (GqlException) {
            return false;
        }

        return !$schema->isPublic && self::canSchema('commentEmails', 'read', $schema);
    }

    public static function canMutateComments($schema = null): bool
    {
        foreach (['edit', 'save', 'delete', 'moderate'] as $action) {
            if (isset(self::extractAllowedEntitiesFromSchema($action, $schema)['comments'])) {
                return true;
            }
        }

        return false;
    }
}
