<?php
namespace verbb\comments\services;

use verbb\comments\Comments as CommentsPlugin;

use verbb\base\api\MemberTokens as BaseMemberTokens;

/**
 * Member tokens sign a member in to the data API from a front end on another site (tier 3), where the
 * browser can't carry Craft's session. They're verbb-base's shared member tokens, in Comments' own
 * tables and with its `cmt_` prefix.
 *
 * The site's own server, which knows who its visitor is, asks for one with a request signed by the
 * **Member Token Key** (`memberTokenKey`): an HMAC-SHA256 over the timestamp, a nonce, the method, the
 * action and the body, in `X-Comments-Signature`. A request more than five minutes out, or whose
 * nonce has been seen in the last ten, is refused. During a rotation the previous key
 * (`memberTokenPreviousKey`) is accepted too.
 *
 * A token is 256 random bits, stored only as a hash. It lasts 15 minutes, works only from the origin
 * it was minted for and only on the data API (including Editor's mentions and uploads through it), and
 * stops working when it's revoked, its origin is removed or no longer allows member tokens, or its
 * member is suspended, deleted or changes their password. The front end gets a new one by asking its
 * own server again; there's no refresh token in the browser.
 */
class MemberTokens extends BaseMemberTokens
{
    // Constants
    // =========================================================================

    public const SIGNATURE_HEADER = 'X-Comments-Signature';
    public const TOKEN_PREFIX = 'cmt_';

    public const TABLE = '{{%comments_member_tokens}}';
    public const NONCE_TABLE = '{{%comments_member_token_nonces}}';


    // Public Methods
    // =========================================================================

    public function init(): void
    {
        parent::init();

        if (!isset($this->api)) {
            $this->api = CommentsPlugin::$plugin->getApi();
        }

        $this->table = $this->table ?: self::TABLE;
        $this->nonceTable = $this->nonceTable ?: self::NONCE_TABLE;
        $this->tokenPrefix = $this->tokenPrefix ?: self::TOKEN_PREFIX;
    }
}
