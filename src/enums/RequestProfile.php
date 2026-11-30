<?php
namespace verbb\comments\enums;

/**
 * Where a front end calling the data API lives relative to Craft, sent by the comments package in the
 * `X-Comments-Profile` header. It moved to verbb-base with the rest of the shared data API code, and
 * this name stays as an alias of `verbb\base\api\RequestProfile`, so either name compares equal.
 */
if (!class_exists('verbb\comments\enums\RequestProfile', false)) {
    class_alias(\verbb\base\api\RequestProfile::class, 'verbb\comments\enums\RequestProfile');
}
