<?php
return [
    'initial_admin' => [
        'name' => env('BNI_ADMIN_NAME', 'BNI PLC Administrator'),
        'email' => env('BNI_ADMIN_EMAIL'),
        'password' => env('BNI_ADMIN_PASSWORD'),
    ],
    'project_categories' => ['IT & Digital Transformation', 'Business Process', 'Infrastructure', 'Compliance', 'Other'],
    'project_status_labels' => ['planning' => 'Planning', 'active' => 'Active', 'on_hold' => 'On Hold', 'completed' => 'Completed', 'cancelled' => 'Cancelled'],
    'milestone_status_labels' => ['not_started' => 'Not Started', 'in_progress' => 'In Progress', 'completed' => 'Completed', 'on_hold' => 'On Hold', 'cancelled' => 'Cancelled'],
    'update_statuses' => [
        'draft' => ['label' => 'Draft', 'progress' => 0],
        'submitted' => ['label' => 'Submitted', 'progress' => 25],
        'processing' => ['label' => 'Processing', 'progress' => 50],
        'achieved' => ['label' => 'Achieved', 'progress' => 75],
        'completed' => ['label' => 'Completed', 'progress' => 100],
    ],
    'workflow' => ['allow_reopen' => true, 'require_cancellation_reason' => true, 'require_director_completion' => false],
    'document' => ['max_upload_kb' => 20480, 'allowed_mimes' => 'pdf,doc,docx,xls,xlsx,ppt,pptx,csv,jpg,jpeg,png,txt'],
    'audit' => ['enabled' => true, 'retention_days' => 0],
];
