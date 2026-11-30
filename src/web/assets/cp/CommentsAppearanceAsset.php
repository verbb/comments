<?php
namespace verbb\comments\web\assets\cp;

use craft\web\AssetBundle;
use craft\web\assets\cp\CpAsset;

/**
 * The Appearance settings pane: Plugin Kit's browser frame around a preview of the thread that follows
 * the controls, Reset to Defaults and Copy as CSS.
 */
class CommentsAppearanceAsset extends AssetBundle
{
    // Public Methods
    // =========================================================================

    public function init(): void
    {
        $this->sourcePath = __DIR__ . '/dist';

        $this->depends = [
            CpAsset::class,
            CommentsCpAsset::class,
        ];

        $this->js = [
            'comments-appearance.js',
        ];

        $this->jsOptions = [
            'type' => 'module',
        ];

        $this->css = [
            'plugin-kit.css',
            'comments-appearance.css',
        ];

        parent::init();
    }
}
