<?php
namespace verbb\comments\controllers;

use verbb\comments\Comments;
use verbb\comments\exceptions\ApiException;
use verbb\comments\models\AllowedOrigin;
use verbb\comments\services\Api;
use verbb\comments\services\Frontend;

use Craft;
use craft\base\ElementInterface;

use yii\web\Response;
use yii\web\UploadedFile;

use verbb\base\api\BaseApiController;
use verbb\base\api\RequestProfile;

/**
 * The data API, `comments/api/*`, which every thread is drawn from. Its JSON format has an API version:
 * every response says `"apiVersion": 1`, and a request naming another version in the
 * `X-Comments-Api-Version` header is refused rather than answered in a format it can't read.
 *
 * `thread`, `replies`, `comment` and `structured-data` never read who's asking, start a session or set a
 * cookie, so anyone can cache them. They're built as nobody and kept in Craft's data cache, and only a
 * build counts against the stricter limit for public reads. Everything personal comes from `viewer` and
 * `edit`, which are never cached. Writes need an `operationId`, and a repeat of one returns the first
 * result rather than acting twice.
 *
 * Everything else goes through the sign-in tiers in `SignIn`: the request's `X-Comments-Profile` must
 * fit the origin it came from, other origins get CORS headers only when **Allowed Origins** lists them,
 * and a front end on another site is identified by a member token or a guest session token rather than
 * a cookie. `member-token` and `revoke-member-tokens` are for a site's own server, signed with the
 * Member Token Key, and send no CORS headers, so no browser can read them.
 *
 * The request handling every Verbb plugin's data API shares is verbb-base's `BaseApiController`.
 */
class ApiController extends BaseApiController
{
    // Constants
    // =========================================================================

    public const API_VERSION_HEADER = 'X-Comments-Api-Version';


    // Properties
    // =========================================================================

    protected array $publicActions = ['thread', 'replies', 'comment', 'structured-data'];
    protected array $signedActions = ['member-token', 'revoke-member-tokens'];

    protected array|bool|int $allowAnonymous = [
        'thread' => self::ALLOW_ANONYMOUS_LIVE,
        'replies' => self::ALLOW_ANONYMOUS_LIVE,
        'comment' => self::ALLOW_ANONYMOUS_LIVE,
        'structured-data' => self::ALLOW_ANONYMOUS_LIVE,
        'viewer' => self::ALLOW_ANONYMOUS_LIVE,
        'protection' => self::ALLOW_ANONYMOUS_LIVE,
        'session' => self::ALLOW_ANONYMOUS_LIVE,
        'edit' => self::ALLOW_ANONYMOUS_LIVE,
        'mentions' => self::ALLOW_ANONYMOUS_LIVE,
        'upload' => self::ALLOW_ANONYMOUS_LIVE,
        'create' => self::ALLOW_ANONYMOUS_LIVE,
        'update' => self::ALLOW_ANONYMOUS_LIVE,
        'delete' => self::ALLOW_ANONYMOUS_LIVE,
        'vote' => self::ALLOW_ANONYMOUS_LIVE,
        'report' => self::ALLOW_ANONYMOUS_LIVE,
        'follow' => self::ALLOW_ANONYMOUS_LIVE,
        'moderate' => self::ALLOW_ANONYMOUS_LIVE,
        'member-token' => self::ALLOW_ANONYMOUS_LIVE,
        'revoke-member-tokens' => self::ALLOW_ANONYMOUS_LIVE,
    ];


    // Public Methods
    // =========================================================================

    /**
     * `GET comments/api/thread`: a page of a thread, with `ownerId` or `ownerUri`, `siteId`, `sort`,
     * `limit` and `cursor`.
     */
    public function actionThread(): Response
    {
        return $this->publicRead(fn(): array => Comments::$plugin->getApi()->thread(
            $this->_owner(),
            $this->request->getQueryParam('sort'),
            $this->request->getQueryParam('limit'),
            $this->request->getQueryParam('cursor'),
        ), cachesItself: true);
    }

    /**
     * `GET comments/api/replies`: a page of a comment's replies, with `parentUid`, `limit` and `cursor`.
     */
    public function actionReplies(): Response
    {
        return $this->publicRead(fn(): array => Comments::$plugin->getApi()->replies(
            $this->request->getQueryParam('parentUid'),
            $this->request->getQueryParam('limit'),
            $this->request->getQueryParam('cursor'),
        ), cachesItself: true);
    }

    /**
     * `GET comments/api/comment`: one comment in its thread, by `uid`, or by `id`, the number in its
     * permalink (`#comment-123`), for a link to it.
     */
    public function actionComment(): Response
    {
        return $this->publicRead(fn(): array => Comments::$plugin->getApi()->comment($this->request->getQueryParam('uid'), $this->request->getQueryParam('id')), cachesItself: true);
    }

    /**
     * `GET comments/api/structured-data`: the thread's schema.org JSON-LD, with `ownerId` or `ownerUri`,
     * `siteId`, `limit`, `includeAuthors` and `id`.
     */
    public function actionStructuredData(): Response
    {
        return $this->publicRead(function(): array {
            $includeAuthors = $this->request->getQueryParam('includeAuthors');

            return [
                'apiVersion' => Frontend::API_VERSION,
                'status' => 'ok',
                'structuredData' => Comments::$plugin->getApi()->structuredData($this->_owner(), [
                    'limit' => $this->request->getQueryParam('limit'),
                    'includeAuthors' => in_array($includeAuthors, ['1', 'true', 1, true], true),
                    'id' => $this->request->getQueryParam('id'),
                ]),
            ];
        }, cachesItself: true);
    }

    /**
     * `GET comments/api/viewer`: everything personal for the window a `thread` request covers, with the
     * same `sort`, `limit` and `cursor`, plus `uids[]` for comments loaded since and `ids[]` for ones
     * a link names by number.
     */
    public function actionViewer(): Response
    {
        return $this->viewerRead(function(): array {
            $api = Comments::$plugin->getApi();
            $api->rateLimit('viewer', $api::VIEWER_READS_PER_MINUTE);
            // Someone Craft has signed in without a cookie, such as through HTTP authentication, is
            // answered in full too, as `session` answers them. Asking doesn't start a session.
            $slim = !$api->hasSession() && !Comments::$plugin->getService()->getUser();
            $owner = $this->_owner();
            $csrf = $slim ? null : $this->csrfData();

            return Comments::$plugin->getApi()->viewer(
                $owner,
                $this->request->getQueryParam('sort'),
                $this->request->getQueryParam('limit'),
                $this->request->getQueryParam('cursor'),
                $this->request->getQueryParam('uids', []),
                $slim,
                $csrf,
                ids: $this->request->getQueryParam('ids', []),
            );
        });
    }

    /**
     * `GET comments/api/edit`: what the asker needs to edit their own comment, by `uid`.
     */
    public function actionEdit(): Response
    {
        return $this->viewerRead(fn(): array => Comments::$plugin->getApi()->edit($this->request->getQueryParam('uid')));
    }

    /**
     * `GET comments/api/protection`: a fresh protection preparation and CSRF token for someone about to
     * write, with `ownerId` or `ownerUri`, `siteId`, `commentUid` for an edit, and `channel`.
     */
    public function actionProtection(): Response
    {
        return $this->viewerRead(fn(): array => [
            'apiVersion' => Frontend::API_VERSION,
            'status' => 'ok',
            'protection' => $this->_limited('protection', Comments::$plugin->getApi()::PROTECTION_READS_PER_MINUTE)->protection(
                $this->_owner(),
                $this->request->getQueryParam('commentUid'),
                $this->request->getQueryParam('channel'),
            ),
            // Someone starting to write is the moment a guest's session and CSRF cookie begin.
            'csrf' => $this->csrfData(),
        ]);
    }

    /**
     * `GET comments/api/session`: who's signed in and the CSRF token, for a front end about to write
     * without one, such as a guest's first vote or a sibling subdomain (tier 2). It starts a guest's
     * session, and for a guest on another site (`cross-origin-public`) it issues a guest session token
     * in `X-Comments-Session`, or refreshes the one sent, which writes need from then on. `ownerId` or
     * `ownerUri` and `siteId` are optional, for that thread's `viewer`.
     */
    public function actionSession(): Response
    {
        return $this->viewerRead(function(): array {
            $api = $this->_limited('session', Api::SESSION_READS_PER_MINUTE);
            $hasOwner = $this->request->getQueryParam('ownerId') !== null || $this->request->getQueryParam('ownerUri') !== null;

            return $api->session($hasOwner ? $this->_owner() : null, $this->csrfData());
        }, startGuestSession: true);
    }

    /**
     * `GET` or `POST comments/api/mentions`: Editor's mention search for a member, with Editor's
     * `context`, `scope` and `query`, answered in Editor's format (`results`) under the sign-in tiers.
     * Editor posts JSON with the CSRF token; the comments package sends a `GET`.
     */
    public function actionMentions(): Response
    {
        return $this->signedInRequest(function(): array {
            if (!$this->request->getIsGet() && !$this->request->getIsHead() && !$this->request->getIsPost()) {
                throw new ApiException(Craft::t('comments', 'This action only accepts GET and POST requests.'), 'method_not_allowed', 405);
            }

            $api = $this->_limited('mentions', Api::MENTION_SEARCHES_PER_MINUTE);
            $params = $this->request->getIsPost() ? $this->request->getBodyParams() : $this->request->getQueryParams();

            return $api->mentions($params['context'] ?? null, $params['scope'] ?? [], $params['query'] ?? '');
        }, $this->request->getIsPost());
    }

    /**
     * `POST comments/api/upload`: a member's upload for Editor's attachments or inline images, as
     * Editor sends it (`file`, `kind`, `context` and `scope` as JSON), under the sign-in tiers and
     * Comments' upload rules, answered in Editor's format (`asset`).
     *
     * With `field`, an upload for an Assets custom field instead, by anyone the field is offered to on
     * that comment: `ownerId` or `ownerUri` and `siteId` (with `parentUid` for a reply), or `commentUid`
     * for the asker's own comment. It answers `field` and `file`, whose `id` a comment is then posted
     * with in `fields`.
     */
    public function actionUpload(): Response
    {
        return $this->signedInRequest(function(): array {
            if (!$this->request->getIsPost()) {
                throw new ApiException(Craft::t('comments', 'This action only accepts POST requests.'), 'method_not_allowed', 405);
            }

            // A guest on another site uploads as the guest their session token names, as for a write.
            $signIn = Comments::$plugin->getSignIn()->current();

            if ($this->request->getBodyParam('field') !== null && $signIn?->profile === RequestProfile::CrossOriginPublic && $signIn->guestSecret === null) {
                throw new ApiException(Craft::t('comments', 'Your session expired. Refresh the page and try again.'), 'session_expired', 401);
            }

            $api = $this->_limited('uploads', Api::UPLOADS_PER_MINUTE);

            return $api->upload(UploadedFile::getInstanceByName('file'), $this->request->getBodyParams());
        }, true);
    }

    /**
     * `POST comments/api/member-token`, from a site's own server: a member token for `user` (`{ uid }`,
     * `{ id }` or `{ email }`) on `origin`, which must be listed with member tokens, lasting
     * `expiresIn` seconds (15 minutes at most, and by default). Signed in `X-Comments-Signature`.
     */
    public function actionMemberToken(): Response
    {
        return $this->serverRequest('comments/api/member-token', function(array $body): array {
            $tokens = Comments::$plugin->getMemberTokens();
            $user = $tokens->eligibleUser($body['user'] ?? null);
            $origin = Comments::$plugin->getSignIn()->allowedOrigin(AllowedOrigin::normalize($body['origin'] ?? null));

            if (!$origin || !$origin->memberTokens) {
                throw new ApiException(Craft::t('comments', 'This origin isn’t allowed member tokens.'), 'origin_not_allowed', 403);
            }

            return $tokens->mint($user, $origin, $body['expiresIn'] ?? null);
        }, Api::SIGNED_REQUESTS_PER_MINUTE);
    }

    /**
     * `POST comments/api/revoke-member-tokens`, from a site's own server: revoke every token a member
     * has, such as when they sign out there. Signed in `X-Comments-Signature`.
     */
    public function actionRevokeMemberTokens(): Response
    {
        return $this->serverRequest('comments/api/revoke-member-tokens', function(array $body): array {
            $tokens = Comments::$plugin->getMemberTokens();
            $user = $tokens->eligibleUser($body['user'] ?? null, true);

            return ['revoked' => $tokens->revokeForUser((int)$user->id)];
        }, Api::SIGNED_REQUESTS_PER_MINUTE);
    }

    public function actionCreate(): Response
    {
        return $this->write('create', fn(array $body): array => Comments::$plugin->getApi()->create($body));
    }

    public function actionUpdate(): Response
    {
        return $this->write('update', fn(array $body): array => Comments::$plugin->getApi()->update($body));
    }

    public function actionDelete(): Response
    {
        return $this->write('delete', fn(array $body): array => Comments::$plugin->getApi()->delete($body));
    }

    public function actionVote(): Response
    {
        return $this->write('vote', fn(array $body): array => Comments::$plugin->getApi()->vote($body));
    }

    public function actionReport(): Response
    {
        return $this->write('report', fn(array $body): array => Comments::$plugin->getApi()->report($body));
    }

    public function actionFollow(): Response
    {
        return $this->write('follow', fn(array $body): array => Comments::$plugin->getApi()->follow($body));
    }

    public function actionModerate(): Response
    {
        return $this->write('moderate', fn(array $body): array => Comments::$plugin->getApi()->moderate($body));
    }


    // Protected Methods
    // =========================================================================

    protected function api(): Api
    {
        return Comments::$plugin->getApi();
    }


    // Private Methods
    // =========================================================================

    private function _owner(): ElementInterface
    {
        return Comments::$plugin->getApi()->resolveOwner(
            $this->request->getQueryParam('ownerId'),
            $this->request->getQueryParam('ownerUri'),
            $this->request->getQueryParam('siteId'),
        );
    }

    /**
     * The API service, once this address is within its limit for `$bucket`.
     */
    private function _limited(string $bucket, int $limit): Api
    {
        $api = Comments::$plugin->getApi();
        $api->rateLimit($bucket, $limit);

        return $api;
    }
}
