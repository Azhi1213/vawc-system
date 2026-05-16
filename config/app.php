<?php
// File: config/app.php (Additional configuration)

/*
|--------------------------------------------------------------------------
| VAWC System Configuration
|--------------------------------------------------------------------------
|
| Additional configuration for the VAWC Reporting System
|
*/

return [
    
    // ... existing Laravel config ...
    
    /*
    |--------------------------------------------------------------------------
    | VAWC System Settings
    |--------------------------------------------------------------------------
    */
    
    'vawc' => [
        'system_name' => 'Violence Against Women and Children Reporting System',
        'version' => '1.0.0',
        'emergency_hotlines' => [
            'main' => '8888',
            'text' => '2366',
            'police' => '911',
            'dswd' => '(02) 8931-8101',
        ],
        'file_upload' => [
            'max_size' => 10 * 1024 * 1024, // 10MB
            'allowed_types' => ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx'],
            'incidents_path' => 'incidents',
            'referrals_path' => 'referrals',
            'bpo_path' => 'bpo',
        ],
        'notification' => [
            'auto_read_after_days' => 30,
            'max_notifications_per_user' => 100,
        ],
        'security' => [
            'session_timeout' => 120, // minutes
            'max_login_attempts' => 5,
            'password_min_length' => 8,
        ],
        'reports' => [
            'items_per_page' => 15,
            'export_formats' => ['pdf', 'excel', 'csv'],
        ],
    ],
];
