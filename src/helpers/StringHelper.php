<?php
namespace verbb\comments\helpers;

use Craft;
use craft\helpers\StringHelper as CraftStringHelper;

use yii\base\InvalidArgumentException;

use LitEmoji\LitEmoji;

class StringHelper extends CraftStringHelper
{
    // Static Methods
    // =========================================================================

    public static function emojiToShortcodes(string $str): string
    {
        // Add delimiters around all 4-byte chars
        $dl = '__MB4_DL__';
        $dr = '__MB4_DR__';
        $str = self::replaceMb4($str, fn($char) => sprintf('%s%s%s', $dl, $char, $dr));

        // Strip out consecutive delimiters
        $str = str_replace(sprintf('%s%s', $dr, $dl), '', $str);

        // Replace all 4-byte sequences individually
        return preg_replace_callback("/$dl(.+?)$dr/", fn($m) => self::_shortcodesFor($m[1]), $str);
    }

    public static function shortcodesToEmoji(string $str): string
    {
        // Most comments have no colon at all, so they skip the lookup through every shortcode.
        if (!str_contains($str, ':')) {
            return $str;
        }

        // Characters without a shortcode first, so a shortcode lookup can't take a colon of theirs.
        if (str_contains($str, ':U+')) {
            $str = preg_replace_callback('/:U\+([0-9A-F]{5,6}):/', static function(array $m): string {
                $codepoint = hexdec($m[1]);

                return $codepoint >= 0x10000 && $codepoint <= 0x10FFFF ? mb_chr($codepoint, 'UTF-8') : $m[0];
            }, $str);
        }

        return LitEmoji::shortcodeToUnicode($str);
    }

    /**
     * Whether a table can store 4-byte characters such as emoji. Craft's own check only reads
     * `elements_sites`, but Comments' tables can differ from Craft's, as `comments_comments` dates
     * from Comments 2 and newer tables take Craft's configured charset. Each answer is kept for the
     * rest of the request.
     */
    public static function tableSupportsMb4(string $table): bool
    {
        $db = Craft::$app->getDb();
        $key = $db->getSchema()->getRawTableName($table);

        if (!isset(self::$_tablesSupportMb4[$key])) {
            try {
                self::$_tablesSupportMb4[$key] = $db->getSchema()->supportsMb4($table);
            } catch (InvalidArgumentException) {
                // A table that doesn't exist yet, such as during an install, follows Craft's check
                // without being remembered, so it's read again once the table is there.
                return $db->getSupportsMb4();
            }
        }

        return self::$_tablesSupportMb4[$key];
    }

    /**
     * Overrides what `tableSupportsMb4()` answers for a table, or forgets it with `null` so the
     * table is checked again.
     */
    public static function setTableSupportsMb4(string $table, ?bool $supportsMb4): void
    {
        $key = Craft::$app->getDb()->getSchema()->getRawTableName($table);

        if ($supportsMb4 === null) {
            unset(self::$_tablesSupportMb4[$key]);
        } else {
            self::$_tablesSupportMb4[$key] = $supportsMb4;
        }
    }

    /**
     * Plain text as it's written to a column of `$table`, comment text by default. A table never
     * converted to utf8mb4 refuses 4-byte characters, so there emoji are stored as shortcodes, as
     * Comments 2 stored them. `CommentQuery` and the records using `EmojiColumnsTrait` turn
     * shortcodes back into emoji as they load.
     */
    public static function emojiForDb(?string $str, string $table = self::COMMENTS_TABLE): ?string
    {
        if ($str === null || static::tableSupportsMb4($table)) {
            return $str;
        }

        return static::emojiToShortcodes($str);
    }

    /**
     * A rich comment's JSON document as it's written to the database. On a table without 4-byte
     * support, emoji become JSON escapes (`\ud83c\udf89`), which decoding the document gives back
     * exactly. Shortcodes aren't used, so text in the document is never rewritten when it loads.
     */
    public static function jsonEmojiForDb(?string $json, string $table = self::COMMENTS_TABLE): ?string
    {
        if ($json === null || static::tableSupportsMb4($table)) {
            return $json;
        }

        // A 4-byte character can only be inside a JSON string, where an escape means the same thing.
        return static::replaceMb4($json, static fn(string $char): string => substr(json_encode($char), 1, -1));
    }


    /**
     * Shortcodes for a run of 4-byte characters. LitEmoji drops emoji newer than its list and leaves
     * other 4-byte characters, such as styled letters and rarer CJK characters, as they are, which the
     * table would refuse. Anything it can't give back exactly is kept by its code point instead, such as
     * `:U+1FA77:`, which `shortcodesToEmoji()` turns back.
     */
    private static function _shortcodesFor(string $chars): string
    {
        $shortcodes = LitEmoji::unicodeToShortcode($chars);

        if (self::_givesBack($shortcodes, $chars)) {
            return $shortcodes;
        }

        // One at a time, so the characters LitEmoji does know keep their shortcodes.
        $stored = '';

        foreach (mb_str_split($chars) as $char) {
            $shortcode = LitEmoji::unicodeToShortcode($char);
            $stored .= self::_givesBack($shortcode, $char) ? $shortcode : sprintf(':U+%X:', mb_ord($char, 'UTF-8'));
        }

        return $stored;
    }

    /**
     * Whether `$shortcodes` can be stored and turns back into `$chars`. LitEmoji's list adds a variation
     * selector to some emoji, which is only a presentation hint, so it isn't counted as a difference.
     */
    private static function _givesBack(string $shortcodes, string $chars): bool
    {
        return $shortcodes !== ''
            && !self::containsMb4($shortcodes)
            && str_replace("\u{FE0F}", '', LitEmoji::shortcodeToUnicode($shortcodes)) === $chars;
    }


    // Constants
    // =========================================================================

    private const COMMENTS_TABLE = '{{%comments_comments}}';


    // Properties
    // =========================================================================

    private static array $_tablesSupportMb4 = [];
}
