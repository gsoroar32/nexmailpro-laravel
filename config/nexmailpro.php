<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | NexMailPro API Key
    |--------------------------------------------------------------------------
    |
    | Create an API key in your NexMailPro dashboard and store it here via
    | environment variables.
    |
    */
    'api_key' => env('NEXMAILPRO_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | NexMailPro Base URL
    |--------------------------------------------------------------------------
    |
    | This package accepts the API root you requested for environment setup.
    | Values like https://nexmailpro.com/api/v1 are normalized internally to
    | the host format expected by nexmailpro/php-sdk.
    |
    */
    'base_url' => env('NEXMAILPRO_BASE_URL', 'https://nexmailpro.com/api/v1'),

    /*
    |--------------------------------------------------------------------------
    | Request Timeout
    |--------------------------------------------------------------------------
    |
    | Timeout is passed through to the underlying SDK client in seconds.
    |
    */
    'timeout' => (int) env('NEXMAILPRO_TIMEOUT', 15),

    /*
    |--------------------------------------------------------------------------
    | Additional Headers
    |--------------------------------------------------------------------------
    |
    | Provide any additional request headers you want to send with every SDK
    | request. Header values must be scalar.
    |
    */
    'headers' => [],
];
