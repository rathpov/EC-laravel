<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Default Firebase Project
    |--------------------------------------------------------------------------
    */

    'default' => env('FIREBASE_PROJECT', 'app'),

    /*
    |--------------------------------------------------------------------------
    | Firebase Projects
    |--------------------------------------------------------------------------
    */

    'projects' => [
        'app' => [

            /*
            |--------------------------------------------------------------------------
            | Credentials
            |--------------------------------------------------------------------------
            |
            | Decodes FIREBASE_CREDENTIALS_BASE64 into a credentials array so
            | OpenSSL private keys never break from escaped newlines (\n) in env vars.
            | Falls back to FIREBASE_CREDENTIALS if needed.
            |
            */

            'credentials' => (function () {
                $base64 = env('FIREBASE_CREDENTIALS_BASE64');

                if (is_string($base64) && trim($base64) !== '') {
                    $decoded = base64_decode(trim($base64), true);

                    if ($decoded !== false) {
                        $json = json_decode($decoded, true);

                        if (is_array($json) && !empty($json['private_key'])) {
                            return $json;
                        }
                    }
                }

                return env('FIREBASE_CREDENTIALS');
            })(),

            /*
            |--------------------------------------------------------------------------
            | Realtime Database
            |--------------------------------------------------------------------------
            */

            'database' => [
                'url' => env('FIREBASE_DATABASE_URL'),
            ],

            /*
            |--------------------------------------------------------------------------
            | Cloud Storage
            |--------------------------------------------------------------------------
            */

            'storage' => [
                'default_bucket' => env('FIREBASE_STORAGE_DEFAULT_BUCKET'),
            ],

            /*
            |--------------------------------------------------------------------------
            | Dynamic Config / Cache / HTTP Client / Logs
            |--------------------------------------------------------------------------
            */

            'cache_store' => env('FIREBASE_CACHE_STORE', 'file'),

            'http_client_options' => [
                'proxy' => env('FIREBASE_HTTP_CLIENT_PROXY'),
                'timeout' => env('FIREBASE_HTTP_CLIENT_TIMEOUT'),
            ],

            'logging' => [
                'http_log_channel' => env('FIREBASE_HTTP_LOG_CHANNEL'),
                'http_debug_log_channel' => env('FIREBASE_HTTP_DEBUG_LOG_CHANNEL'),
            ],

        ],
    ],

];