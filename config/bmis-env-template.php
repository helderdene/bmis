<?php

/**
 * BMIS Environment Configuration Template
 * 
 * This file serves as documentation for all available environment variables
 * that can be configured for the Barangay Management Information System.
 * 
 * Copy the variables you need to your .env file and set appropriate values.
 */

return [
    'template' => [
        // Application Settings
        'APP_NAME' => 'Barangay Management Information System',
        'APP_ENV' => 'production',
        'APP_DEBUG' => false,
        'APP_URL' => 'https://bmis.yourbarangay.gov.ph',
        'APP_TIMEZONE' => 'Asia/Manila',
        'BCRYPT_ROUNDS' => 14,

        // Security Settings
        'SESSION_DRIVER' => 'database',
        'SESSION_LIFETIME' => 480, // 8 hours
        'SESSION_ENCRYPT' => true,
        'SESSION_SECURE' => true,
        'SESSION_HTTP_ONLY' => true,
        'SESSION_SAME_SITE' => 'strict',
        'FORCE_HTTPS' => true,
        'RATE_LIMIT_PER_MINUTE' => 60,
        'RATE_LIMIT_LOGIN_ATTEMPTS' => 5,

        // Database Configuration
        'DB_CONNECTION' => 'mysql',
        'DB_DATABASE' => 'bmis_production',
        'DB_USERNAME' => 'bmis_user',
        
        // Queue System
        'QUEUE_CONNECTION' => 'database',
        'BMIS_QUEUE_RETRY_AFTER' => 300,
        'BMIS_IMPORT_TIMEOUT' => 1800,
        'BMIS_REPORT_TIMEOUT' => 3600,

        // File Storage
        'BMIS_PHOTO_MAX_SIZE' => 5, // MB
        'BMIS_DOCUMENT_MAX_SIZE' => 10, // MB
        'BMIS_EXPORT_TTL' => 86400, // 24 hours

        // Logging
        'LOG_LEVEL' => 'info',
        'LOG_DAILY_RETENTION' => 14,
        'ACTIVITY_LOG_ENABLED' => true,

        // Government-specific
        'BARANGAY_CITY' => 'Manila',
        'BARANGAY_PROVINCE' => 'Metro Manila',
        'BARANGAY_REGION' => 'NCR',
        'BMIS_VERSION' => '1.0.0',
        'BMIS_TIMEZONE' => 'Asia/Manila',

        // Data Privacy (RA 10173 Compliance)
        'DATA_PRIVACY_ENABLED' => true,
        'DATA_RETENTION_PERIOD' => 7, // years
        'DATA_ANONYMIZATION_ENABLED' => true,
        'CONSENT_LOGGING_ENABLED' => true,

        // Security Monitoring
        'SECURITY_LOG_ENABLED' => true,
        'SECURITY_LOG_FAILED_LOGINS' => true,
        'INTRUSION_DETECTION_ENABLED' => true,

        // Backup Settings
        'DB_BACKUP_ENABLED' => true,
        'DB_BACKUP_RETENTION' => 30, // days
        'FILE_BACKUP_ENABLED' => true,
    ],

    'production_requirements' => [
        'APP_ENV' => 'production',
        'APP_DEBUG' => false,
        'APP_KEY' => 'required - generate with php artisan key:generate',
        'DB_PASSWORD' => 'required - strong password',
        'SESSION_ENCRYPT' => true,
        'SESSION_SECURE' => true,
        'FORCE_HTTPS' => true,
        'LOG_LEVEL' => 'info',
        'BCRYPT_ROUNDS' => '>=12',
    ],

    'security_checklist' => [
        '✓ APP_DEBUG=false in production',
        '✓ Strong APP_KEY generated',
        '✓ Database credentials secured',
        '✓ Session encryption enabled',
        '✓ HTTPS enforced',
        '✓ Rate limiting configured',
        '✓ Activity logging enabled',
        '✓ File upload limits set',
        '✓ Password hashing rounds >= 12',
        '✓ Log retention configured',
    ],
];
