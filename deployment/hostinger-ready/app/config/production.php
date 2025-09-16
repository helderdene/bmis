<?php

/**
 * BMIS Production Configuration
 * 
 * This file contains production-specific configuration overrides
 * that enhance security, performance, and reliability for production deployments.
 */

return [
    
    /*
    |--------------------------------------------------------------------------
    | Production Security Settings
    |--------------------------------------------------------------------------
    */
    
    'security' => [
        'force_https' => env('FORCE_HTTPS', true),
        'hsts_max_age' => env('HSTS_MAX_AGE', 31536000), // 1 year
        'content_security_policy' => env('CSP_ENABLED', true),
        'rate_limiting' => [
            'enabled' => true,
            'per_minute' => env('RATE_LIMIT_PER_MINUTE', 60),
            'login_attempts' => env('RATE_LIMIT_LOGIN_ATTEMPTS', 5),
        ],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Performance Optimizations
    |--------------------------------------------------------------------------
    */
    
    'performance' => [
        'opcache_enabled' => true,
        'session_gc_probability' => 1,
        'session_gc_divisor' => 1000,
        'cache_config' => true,
        'cache_routes' => true,
        'cache_views' => true,
    ],
    
    /*
    |--------------------------------------------------------------------------
    | File Upload Limits
    |--------------------------------------------------------------------------
    */
    
    'uploads' => [
        'photo_max_size' => env('BMIS_PHOTO_MAX_SIZE', 5) * 1024 * 1024, // Convert MB to bytes
        'document_max_size' => env('BMIS_DOCUMENT_MAX_SIZE', 10) * 1024 * 1024,
        'allowed_photo_types' => ['image/jpeg', 'image/png', 'image/webp'],
        'allowed_document_types' => ['application/pdf', 'image/jpeg', 'image/png'],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Backup Configuration
    |--------------------------------------------------------------------------
    */
    
    'backup' => [
        'enabled' => env('DB_BACKUP_ENABLED', true),
        'retention_days' => env('DB_BACKUP_RETENTION', 30),
        'schedule' => '0 2 * * *', // Daily at 2 AM
        'include_files' => env('FILE_BACKUP_ENABLED', true),
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Data Privacy & Compliance
    |--------------------------------------------------------------------------
    */
    
    'privacy' => [
        'enabled' => env('DATA_PRIVACY_ENABLED', true),
        'retention_years' => env('DATA_RETENTION_PERIOD', 7),
        'anonymization_enabled' => env('DATA_ANONYMIZATION_ENABLED', true),
        'consent_logging' => env('CONSENT_LOGGING_ENABLED', true),
        'audit_trail' => env('ACTIVITY_LOG_ENABLED', true),
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Queue Configuration
    |--------------------------------------------------------------------------
    */
    
    'queue' => [
        'retry_after' => env('BMIS_QUEUE_RETRY_AFTER', 300),
        'max_attempts' => env('BMIS_QUEUE_MAX_ATTEMPTS', 3),
        'timeouts' => [
            'import' => env('BMIS_IMPORT_TIMEOUT', 1800), // 30 minutes
            'export' => env('BMIS_EXPORT_TIMEOUT', 3600), // 1 hour
            'report' => env('BMIS_REPORT_TIMEOUT', 3600), // 1 hour
        ],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Logging Configuration
    |--------------------------------------------------------------------------
    */
    
    'logging' => [
        'security_log' => env('SECURITY_LOG_ENABLED', true),
        'failed_login_log' => env('SECURITY_LOG_FAILED_LOGINS', true),
        'intrusion_detection' => env('INTRUSION_DETECTION_ENABLED', true),
        'retention_days' => env('LOG_DAILY_RETENTION', 14),
        'emergency_contacts' => env('LOG_EMERGENCY_CONTACTS', ''),
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Government Specific Configuration
    |--------------------------------------------------------------------------
    */
    
    'government' => [
        'city' => env('BARANGAY_CITY', 'Manila'),
        'province' => env('BARANGAY_PROVINCE', 'Metro Manila'),
        'region' => env('BARANGAY_REGION', 'NCR'),
        'version' => env('BMIS_VERSION', '1.0.0'),
        'timezone' => env('BMIS_TIMEZONE', 'Asia/Manila'),
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Maintenance Mode Configuration
    |--------------------------------------------------------------------------
    */
    
    'maintenance' => [
        'allowed_ips' => explode(',', env('MAINTENANCE_ALLOWED_IPS', '')),
        'retry_after' => env('MAINTENANCE_RETRY_AFTER', 60),
        'secret' => env('MAINTENANCE_SECRET'),
    ],
    
];
