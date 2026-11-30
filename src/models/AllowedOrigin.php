<?php
namespace verbb\comments\models;

use verbb\base\api\AllowedOrigin as BaseAllowedOrigin;

use craft\helpers\App;

/**
 * One front end on another origin that may use the data API, from the **Allowed Origins** setting
 * (`allowedOrigins`). Listing an origin lets guests there post through a guest session token
 * (`cross-origin-public`). `credentials` adds members signed in through a cookie Craft shares with a
 * sibling subdomain (tier 2), and `memberTokens` adds members signed in by a token the site's own
 * server mints (tier 3). Moderating through a member token is off unless `moderation` is on, so a
 * leaked Member Token Key can't act as a moderator by default.
 *
 * An origin can carry its own challenge provider keys, for a front end that needs its own provider
 * account. Otherwise the site-wide keys are used, with this origin's hostname accepted.
 */
class AllowedOrigin extends BaseAllowedOrigin
{
    // Properties
    // =========================================================================

    public ?string $protectionSiteKey = null;
    public ?string $protectionSecretKey = null;


    // Public Methods
    // =========================================================================

    /**
     * This origin's own challenge keys, read from their environment variables, or null when it uses the
     * site-wide keys.
     */
    public function getProtectionKeys(): ?array
    {
        $siteKey = App::parseEnv($this->protectionSiteKey);
        $secretKey = App::parseEnv($this->protectionSecretKey);

        if (!is_string($siteKey) || $siteKey === '' || !is_string($secretKey) || $secretKey === '') {
            return null;
        }

        return ['siteKey' => $siteKey, 'secretKey' => $secretKey];
    }
}
