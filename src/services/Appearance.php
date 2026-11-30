<?php
namespace verbb\comments\services;

use verbb\comments\Comments as CommentsPlugin;
use verbb\comments\models\Settings;

use Craft;
use craft\base\Component;

/**
 * The Appearance settings on the site. Each one feeds `--comments-appearance-*` properties on `:root`,
 * which the thread's own `--comments-*` tokens fall back to, so a site that sets those tokens itself
 * still wins. Settings left at their default print nothing.
 */
class Appearance extends Component
{
    // Constants
    // =========================================================================

    public const SYSTEM_FONT = 'system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif';

    // The backgrounds the accent colour as text must read against: the light theme's surfaces, and the
    // dark theme's panel and surfaces.
    private const LIGHT_BACKGROUNDS = ['#ffffff', '#f5f6f7'];
    private const DARK_BACKGROUNDS = ['#17191c', '#1f2226', '#2a2e33'];

    // Text on an accent colour too pale for white, the light theme's own text colour.
    private const DARK_TEXT = '#1f2328';


    // Public Methods
    // =========================================================================

    /**
     * Add the Appearance properties to the page, for a thread in a theme other than None, with the
     * `nonce` a template gave `render()`. A page with several threads gets them once.
     */
    public function register(?string $nonce = null): void
    {
        if (CommentsPlugin::$plugin->getSettings()->resolveTheme() === 'none') {
            return;
        }

        if ($css = $this->getCss()) {
            Craft::$app->getView()->registerCss($css, $nonce ? ['nonce' => $nonce] : [], 'comments-appearance');
        }
    }

    /**
     * The `--comments-appearance-*` properties the settings set, keyed by name. Defaults set nothing.
     */
    public function getProperties(?Settings $settings = null): array
    {
        $settings ??= CommentsPlugin::$plugin->getSettings();
        $properties = [];

        if ($this->_isHex($settings->accentColor)) {
            $accent = strtolower($settings->accentColor);
            $properties['--comments-appearance-accent'] = $accent;
            $properties['--comments-appearance-on-accent'] = $this->readableTextColor($accent);

            // Fills keep the accent colour. Links and focus rings in it are darkened on light and
            // lightened on dark only as far as they need to read at 4.5:1, which a pale or deep accent
            // doesn't on its own.
            $properties['--comments-appearance-link'] = $this->accessibleTextColor($accent, false);
            $properties['--comments-appearance-link-dark'] = $this->accessibleTextColor($accent, true);
            $properties['--comments-appearance-focus'] = $properties['--comments-appearance-link'];
            $properties['--comments-appearance-focus-dark'] = $properties['--comments-appearance-link-dark'];
        }

        if ($settings->corners !== 'round' && isset(Settings::CORNERS[$settings->corners])) {
            $properties['--comments-appearance-radius'] = Settings::CORNERS[$settings->corners];
        }

        if ($settings->font === 'system') {
            $properties['--comments-appearance-font'] = self::SYSTEM_FONT;
        }

        return $properties;
    }

    /**
     * A `:root` rule with the properties, or an empty string when everything is at its default.
     */
    public function getCss(?Settings $settings = null): string
    {
        $properties = $this->getProperties($settings);

        return $properties ? ':root{' . $this->_declarations($properties) . '}' : '';
    }

    /**
     * The same choices as the thread's own `--comments-*` tokens on its root, for pasting into a site's
     * stylesheet, which is what the settings page's Copy as CSS copies. The links' and focus rings'
     * lighter shades for the dark theme follow the Theme setting.
     */
    public function getTokenCss(?Settings $settings = null): string
    {
        $settings ??= CommentsPlugin::$plugin->getSettings();
        $tokens = [
            '--comments-appearance-accent' => '--comments-color-accent',
            '--comments-appearance-on-accent' => '--comments-color-on-accent',
            '--comments-appearance-link' => '--comments-color-link',
            '--comments-appearance-focus' => '--comments-color-focus',
            '--comments-appearance-radius' => '--comments-radius',
            '--comments-appearance-font' => '--comments-font-family',
        ];
        $light = [];
        $dark = [];

        foreach ($this->getProperties($settings) as $name => $value) {
            if (isset($tokens[$name])) {
                $light[$tokens[$name]] = $value;
            } elseif (str_ends_with($name, '-dark')) {
                $dark[$tokens[substr($name, 0, -5)]] = $value;
            }
        }

        if (!$light) {
            return '';
        }

        $css = "[data-comments-root] {\n" . $this->_lines($light) . '}';
        $theme = $settings->resolveTheme();

        if ($dark && $theme === 'dark') {
            $css .= "\n\n[data-comments-root][data-comments-theme='dark'] {\n" . $this->_lines($dark) . '}';
        } elseif ($dark && $theme === 'auto') {
            $css .= "\n\n@media (prefers-color-scheme: dark) {\n    [data-comments-root][data-comments-theme='auto'] {\n" . $this->_lines($dark, '        ') . "    }\n}";
        }

        return $css;
    }

    /**
     * White or near-black, whichever reads better on the colour. White wins whenever it reaches 4.5:1,
     * since near-black can't then, and below that the higher contrast wins, as Critic's does.
     */
    public function readableTextColor(string $hex): string
    {
        return $this->contrastRatio('#ffffff', $hex) >= $this->contrastRatio(self::DARK_TEXT, $hex) ? '#ffffff' : self::DARK_TEXT;
    }

    /**
     * The colour, moved toward black for the light theme or white for the dark one in small steps, until
     * it reads at 4.5:1 against each of the theme's backgrounds. A colour that already does is returned
     * as it is.
     */
    public function accessibleTextColor(string $hex, bool $dark): string
    {
        $hex = strtolower($hex);
        $target = $dark ? '#ffffff' : '#000000';
        $backgrounds = $dark ? self::DARK_BACKGROUNDS : self::LIGHT_BACKGROUNDS;

        for ($step = 0; $step <= 20; $step++) {
            $color = $this->_mix($target, $hex, $step / 20);
            $passes = true;

            foreach ($backgrounds as $background) {
                if ($this->contrastRatio($color, $background) < 4.5) {
                    $passes = false;

                    break;
                }
            }

            if ($passes) {
                return $color;
            }
        }

        return $target;
    }

    public function contrastRatio(string $first, string $second): float
    {
        $a = $this->_luminance($first);
        $b = $this->_luminance($second);

        return (max($a, $b) + 0.05) / (min($a, $b) + 0.05);
    }


    // Private Methods
    // =========================================================================

    /**
     * `$amount` of the first colour mixed into the second, in sRGB as CSS's `color-mix()` does by default.
     */
    private function _mix(string $first, string $second, float $amount): string
    {
        $a = str_split(substr($first, 1), 2);
        $b = str_split(substr($second, 1), 2);
        $mixed = '#';

        foreach ([0, 1, 2] as $i) {
            $mixed .= sprintf('%02x', (int)round(hexdec($a[$i]) * $amount + hexdec($b[$i]) * (1 - $amount)));
        }

        return $mixed;
    }

    private function _declarations(array $properties): string
    {
        $css = '';

        foreach ($properties as $name => $value) {
            $css .= $name . ':' . $value . ';';
        }

        return $css;
    }

    private function _lines(array $properties, string $indent = '    '): string
    {
        $css = '';

        foreach ($properties as $name => $value) {
            $css .= $indent . $name . ': ' . $value . ";\n";
        }

        return $css;
    }

    private function _isHex(string $value): bool
    {
        return (bool)preg_match('/^#[0-9a-f]{6}$/i', $value);
    }

    private function _luminance(string $hex): float
    {
        $channels = array_map(static function(string $pair): float {
            $value = hexdec($pair) / 255;

            return $value <= 0.03928 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
        }, str_split(substr($hex, 1), 2));

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }
}
