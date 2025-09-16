<?php

return [
    /*
    |--------------------------------------------------------------------------
    | BMIS Security Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains security settings specific to the Barangay Management
    | Information System. These settings ensure compliance with government
    | security standards and Philippine data privacy laws.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Security Headers
    |--------------------------------------------------------------------------
    */
    'headers' => [
        'enabled' => env('SECURITY_HEADERS_ENABLED', true),
        'force_https' => env('FORCE_HTTPS', env('APP_ENV') === 'production'),
        'hsts_max_age' => env('HSTS_MAX_AGE', 31536000), // 1 year
        'csp_enabled' => env('CONTENT_SECURITY_POLICY_ENABLED', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    */
    'rate_limiting' => [
        'enabled' => env('RATE_LIMITING_ENABLED', true),
        'global_per_minute' => env('RATE_LIMIT_PER_MINUTE', 60),
        'login_attempts' => env('RATE_LIMIT_LOGIN_ATTEMPTS', 5),
        'api_attempts' => env('RATE_LIMIT_API_ATTEMPTS', 60),
        'import_attempts' => env('RATE_LIMIT_IMPORT_ATTEMPTS', 3),
        'report_attempts' => env('RATE_LIMIT_REPORT_ATTEMPTS', 10),
        'upload_attempts' => env('RATE_LIMIT_UPLOAD_ATTEMPTS', 20),
    ],

    /*
    |--------------------------------------------------------------------------
    | Session Security
    |--------------------------------------------------------------------------
    */
    'session' => [
        'timeout_minutes' => env('SESSION_LIFETIME', 480), // 8 hours for government use
        'encrypt' => env('SESSION_ENCRYPT', true),
        'secure' => env('SESSION_SECURE', env('APP_ENV') === 'production'),
        'http_only' => env('SESSION_HTTP_ONLY', true),
        'same_site' => env('SESSION_SAME_SITE', 'strict'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Security
    |--------------------------------------------------------------------------
    */
    'passwords' => [
        'bcrypt_rounds' => env('BCRYPT_ROUNDS', 14),
        'min_length' => env('PASSWORD_MIN_LENGTH', 12),
        'require_uppercase' => env('PASSWORD_REQUIRE_UPPERCASE', true),
        'require_lowercase' => env('PASSWORD_REQUIRE_LOWERCASE', true),
        'require_numbers' => env('PASSWORD_REQUIRE_NUMBERS', true),
        'require_symbols' => env('PASSWORD_REQUIRE_SYMBOLS', true),
        'history_count' => env('PASSWORD_HISTORY_COUNT', 5), // Remember last 5 passwords
        'expiry_days' => env('PASSWORD_EXPIRY_DAYS', 90), // Force change every 90 days
    ],

    /*
    |--------------------------------------------------------------------------
    | File Security
    |--------------------------------------------------------------------------
    */
    'files' => [
        'max_photo_size_mb' => env('BMIS_PHOTO_MAX_SIZE', 5),
        'max_document_size_mb' => env('BMIS_DOCUMENT_MAX_SIZE', 10),
        'max_import_size_mb' => env('BMIS_IMPORT_MAX_SIZE', 50),
        'allowed_photo_types' => ['jpeg', 'jpg', 'png', 'webp'],
        'allowed_document_types' => ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv'],
        'scan_uploads' => env('SCAN_UPLOADS_FOR_MALWARE', true),
        'quarantine_suspicious' => env('QUARANTINE_SUSPICIOUS_FILES', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Data Privacy (RA 10173 Compliance)
    |--------------------------------------------------------------------------
    */
    'data_privacy' => [
        'enabled' => env('DATA_PRIVACY_ENABLED', true),
        'retention_period_years' => env('DATA_RETENTION_PERIOD', 7),
        'anonymization_enabled' => env('DATA_ANONYMIZATION_ENABLED', true),
        'consent_logging' => env('CONSENT_LOGGING_ENABLED', true),
        'data_portability' => env('DATA_PORTABILITY_ENABLED', true),
        'right_to_deletion' => env('RIGHT_TO_DELETION_ENABLED', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Activity Logging
    |--------------------------------------------------------------------------
    */
    'logging' => [
        'activity_log_enabled' => env('ACTIVITY_LOG_ENABLED', true),
        'security_log_enabled' => env('SECURITY_LOG_ENABLED', true),
        'audit_log_enabled' => env('AUDIT_LOG_ENABLED', true),
        'log_failed_logins' => env('SECURITY_LOG_FAILED_LOGINS', true),
        'log_privilege_escalation' => env('SECURITY_LOG_PRIVILEGE_ESCALATION', true),
        'log_data_access' => env('SECURITY_LOG_DATA_ACCESS', true),
        'retention_days' => [
            'security' => 90,
            'audit' => 365,
            'activity' => 180,
            'performance' => 7,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Intrusion Detection
    |--------------------------------------------------------------------------
    */
    'intrusion_detection' => [
        'enabled' => env('INTRUSION_DETECTION_ENABLED', true),
        'suspicious_activity_threshold' => env('SUSPICIOUS_ACTIVITY_THRESHOLD', 10),
        'auto_block_enabled' => env('AUTO_BLOCK_ENABLED', false),
        'block_duration_minutes' => env('BLOCK_DURATION_MINUTES', 60),
        'alert_administrators' => env('ALERT_ADMINISTRATORS', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | IP Restrictions
    |--------------------------------------------------------------------------
    */
    'ip_restrictions' => [
        'admin_whitelist_enabled' => env('ADMIN_IP_WHITELIST_ENABLED', false),
        'admin_whitelist' => array_filter(explode(',', env('ADMIN_IP_WHITELIST', ''))),
        'blocked_ips' => array_filter(explode(',', env('BLOCKED_IPS', ''))),
        'geo_blocking_enabled' => env('GEO_BLOCKING_ENABLED', false),
        'allowed_countries' => array_filter(explode(',', env('ALLOWED_COUNTRIES', 'PH'))),
    ],

    /*
    |--------------------------------------------------------------------------
    | Backup Security
    |--------------------------------------------------------------------------
    */
    'backup' => [
        'encryption_enabled' => env('BACKUP_ENCRYPTION_ENABLED', true),
        'encryption_key' => env('BACKUP_ENCRYPTION_KEY'),
        'offsite_storage' => env('BACKUP_OFFSITE_STORAGE', false),
        'integrity_checks' => env('BACKUP_INTEGRITY_CHECKS', true),
        'retention_days' => env('BACKUP_RETENTION_DAYS', 30),
    ],

    /*
    |--------------------------------------------------------------------------
    | Government Compliance
    |--------------------------------------------------------------------------
    */
    'government' => [
        'barangay_code' => env('BARANGAY_CODE'),
        'barangay_name' => env('BARANGAY_NAME'),
        'city' => env('BARANGAY_CITY', 'Manila'),
        'province' => env('BARANGAY_PROVINCE', 'Metro Manila'),
        'region' => env('BARANGAY_REGION', 'NCR'),
        'compliance_officer' => env('COMPLIANCE_OFFICER_NAME'),
        'compliance_contact' => env('COMPLIANCE_OFFICER_CONTACT'),
        'data_protection_officer' => env('DATA_PROTECTION_OFFICER'),
        'incident_response_team' => env('INCIDENT_RESPONSE_TEAM'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Monitoring
    |--------------------------------------------------------------------------
    */
    'monitoring' => [
        'enabled' => env('SECURITY_MONITORING_ENABLED', true),
        'log_all_requests' => env('LOG_ALL_REQUESTS', false),
        'log_sensitive_operations' => env('LOG_SENSITIVE_OPERATIONS', true),
        'alert_thresholds' => [
            'failed_logins_per_hour' => 50,
            'suspicious_activity_per_hour' => 20,
            'rate_limit_violations_per_hour' => 100,
            'file_upload_failures_per_hour' => 30,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Feature Security
    |--------------------------------------------------------------------------
    */
    'features' => [
        'two_factor_auth_enabled' => env('TWO_FACTOR_AUTH_ENABLED', false),
        'captcha_enabled' => env('CAPTCHA_ENABLED', false),
        'email_verification_required' => env('EMAIL_VERIFICATION_REQUIRED', true),
        'admin_approval_required' => env('ADMIN_APPROVAL_REQUIRED', true),
        'device_tracking_enabled' => env('DEVICE_TRACKING_ENABLED', true),
        'location_tracking_enabled' => env('LOCATION_TRACKING_ENABLED', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | External Services Security
    |--------------------------------------------------------------------------
    */
    'external_services' => [
        'verify_ssl_certificates' => env('VERIFY_SSL_CERTIFICATES', true),
        'timeout_seconds' => env('EXTERNAL_SERVICE_TIMEOUT', 30),
        'allowed_domains' => array_filter(explode(',', env('ALLOWED_EXTERNAL_DOMAINS', ''))),
        'api_key_rotation_days' => env('API_KEY_ROTATION_DAYS', 90),
    ],
];
