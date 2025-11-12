<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Connection Details
    |--------------------------------------------------------------------------
    |
    | These are the connection details used to connect to the Omni reporting
    | API:
    | - host = The host address of the Omni API
    | - user = The client ID to authenticate as
    | - password = The client password used in authentication
    | - exemption = Leave this empty unless it is specifically required by the project and has been authorised
    |
    */
    'host'         => 'https://omni.ridgeoncloud.com/',
    'key'          => env('OMNI_SECRET'),
    'exemption'    => env('OMNI_EXEMPTION'),

    /*
    |--------------------------------------------------------------------------
    | Data Storage for Omni tracking
    |--------------------------------------------------------------------------
    |
    | Omni may need to keep track of certain pieces of data, such as position
    | in a log file or failed queue ID. It stores this information in the JSON
    | file to reduce the need for database tables etc.
    |
    */
    'data_storage' => storage_path('app/omni.json'),

    /*
    |--------------------------------------------------------------------------
    | Reporting
    |--------------------------------------------------------------------------
    |
    | These options configure various aspects of the reporting provided by
    | the omni integration. These are applied to integrations like JavaScript.
    |
    */
    'reporting'    => [
        // Whether to report errors from PHP's "error_get_last": "on", "fatal", "off"
        'php_last_error'   => 'on',

        // Whether to enable reporting routes that can be used via the client side (JavaScript)
        'client_reporting' => false,

        // Which environments should the errors be reported for?
        'environments'     => ['production'],

        // Which middleware should be applied to the client reporting.
        'middleware'       => ['web'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Watchers
    |--------------------------------------------------------------------------
    |
    | Watchers configured here that are enabled will be used by Omni to "watch"
    | the item in question for changes, such as new log entries and alert on
    | them.
    |
    */
    'watchers'     => [
        'log' => [
            'enabled' => true,

            'path' => storage_path('logs'),

            'ignore' => [],
        ],

        'failed_jobs' => [
            'enabled' => true,
        ],
    ],
];
