<?php
return [
    'initial_admin' => [
        'name' => env('BNI_ADMIN_NAME', 'BNI PLC Administrator'),
        'email' => env('BNI_ADMIN_EMAIL'),
        'password' => env('BNI_ADMIN_PASSWORD'),
    ],
    'update_statuses' => [
        'draft' => ['label' => 'Draft', 'progress' => 0],
        'submitted' => ['label' => 'Submitted', 'progress' => 25],
        'processing' => ['label' => 'Processing', 'progress' => 50],
        'achieved' => ['label' => 'Achieved', 'progress' => 75],
        'completed' => ['label' => 'Completed', 'progress' => 100],
    ],
];
