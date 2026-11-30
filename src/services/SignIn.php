<?php
namespace verbb\comments\services;

use verbb\comments\Comments as CommentsPlugin;
use verbb\comments\models\AllowedOrigin;

use verbb\base\api\SignIn as BaseSignIn;

/**
 * The data API's sign-in tiers: which request profile a request uses, which origins may use it, the
 * CORS headers each answer carries, and who a request identifies once it's allowed. The tiers are
 * verbb-base's shared code, for Comments' `X-Comments-*` headers and **Allowed Origins**.
 *
 * - `same-origin-browser` (tier 1): Craft's own pages. Craft's session, the CSRF token on writes, and
 *   no other origin.
 * - `same-site-credentialed` (tier 2): another subdomain listed with `credentials`. Craft's session
 *   through credentialed CORS for that exact origin, with the CSRF token on writes.
 * - `cross-origin-member` (tier 3): a member on a site listed with `memberTokens`, by a member token
 *   bound to that origin. No cookies are read, so no CSRF token is needed.
 * - `cross-origin-public` (tier 3): a guest on any listed site, by an opaque guest session token bound
 *   to that origin. No cookies are read either.
 *
 * Public reads never come here: they answer everyone the same, with `Access-Control-Allow-Origin: *`.
 */
class SignIn extends BaseSignIn
{
    // Constants
    // =========================================================================

    public const PROFILE_HEADER = 'X-Comments-Profile';
    public const SESSION_HEADER = 'X-Comments-Session';

    // Headers a front end may send. Core sends the API version and profile, the CSRF token or a token in
    // `Authorization` or `X-Comments-Session`, and Editor sends JSON with `Accept`.
    public const ALLOWED_HEADERS = ['Accept', 'Content-Type', 'X-Comments-Api-Version', 'X-Comments-Profile', 'X-CSRF-Token', 'Authorization', 'X-Comments-Session', 'X-Requested-With'];

    // Headers a front end on another origin needs to read: the version check, a refreshed guest session
    // and how long to wait after `rate_limited`.
    public const EXPOSED_HEADERS = ['X-Comments-Api-Version', 'X-Comments-Session', 'Retry-After'];


    // Public Methods
    // =========================================================================

    public function init(): void
    {
        parent::init();

        // The plugin's own data API, which names the headers, the origins and the member tokens.
        if (!isset($this->api)) {
            $this->api = CommentsPlugin::$plugin->getApi();
        }
    }

    /**
     * The **Allowed Origins** entry for an origin in canonical form, with its own challenge keys.
     */
    public function allowedOrigin(?string $origin): ?AllowedOrigin
    {
        $allowed = $this->api->allowedOrigin($origin);

        return $allowed instanceof AllowedOrigin ? $allowed : null;
    }
}
