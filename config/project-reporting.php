<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Director report URL
    |--------------------------------------------------------------------------
    |
    | false: /project-report/{project-slug} (public URL)
    | true:  /project-report/{secret-token} (bearer-token URL)
    |
    | This is a global setting and applies to every project.
    */
    'secure_url' => (bool) env('PROJECT_REPORT_SECURE_URL', false),
    'url_prefix' => 'project-report',

    'token' => [
        'length' => 64,
        'expires' => null,
    ],

    'public' => [
        'allow_indexing' => false,
        'show_project_code' => true,
    ],

    'attachments' => [
        'disk' => 'public',
        'max_size' => 10240,
    ],

    'progress' => [
        'decimal_places' => 1,
        'require_total_weight' => 100,
    ],

    'notifications' => [
        'enabled' => true,
        'queue' => true,
        'notify_on_first_publish' => true,
    ],
];
