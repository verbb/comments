<?php
namespace verbb\comments\exceptions;

/**
 * An error the data API returns as JSON, with its stable code, HTTP status and any field errors keyed
 * by field (`content`, `guest.name`, `fields.<handle>`). It moved to verbb-base with the rest of the
 * shared data API code, and this name stays as an alias of `verbb\base\api\ApiException`, so catching
 * either name catches every data API error.
 */
if (!class_exists('verbb\comments\exceptions\ApiException', false)) {
    class_alias(\verbb\base\api\ApiException::class, 'verbb\comments\exceptions\ApiException');
}
