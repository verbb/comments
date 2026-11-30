<?php
namespace verbb\comments\models;

/**
 * How the data API request being handled identifies the person making it, once its profile and origin
 * have been checked. It moved to verbb-base with the rest of the shared data API code, and this name
 * stays as an alias of `verbb\base\api\RequestSignIn`, which `SignIn::current()` returns.
 */
if (!class_exists('verbb\comments\models\RequestSignIn', false)) {
    class_alias(\verbb\base\api\RequestSignIn::class, 'verbb\comments\models\RequestSignIn');
}
