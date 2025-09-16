# BMIS Deployment Guide for Hostinger Shared Hosting

This guide provides step-by-step instructions for deploying the Barangay Management Information System (BMIS) to Hostinger shared hosting.

## 📋 Pre-Deployment Requirements

### Hostinger Plan Requirements
- **Minimum Plan**: Premium Shared Hosting or higher
- **PHP Version**: 8.1 or 8.2 (configure in hPanel)
- **Database**: MySQL (included in plan)
- **SSL Certificate**: Free Let's Encrypt (included)

### What You'll Need
- Hostinger hosting account
- Domain name (can be subdomain)
- FTP/File Manager access
- Database access via phpMyAdmin

## 🚀 Step-by-Step Deployment

### Step 1: Prepare Your Application Locally

```bash
# Build production assets
npm run build

# Install production dependencies only
composer install --no-dev --optimize-autoloader

# Clear all caches
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
```

### Step 2: Create Database in hPanel

1. Login to Hostinger hPanel
2. Go to **Databases** → **MySQL Databases**
3. Create a new database:
   - Database name: `u123456789_bmis` (example)
   - Username: `u123456789_bmis_user`
   - Password: (generate strong password)
4. Note down the database details

### Step 3: Configure Environment File

Copy `deployment/hostinger.env.template` to `.env` and update:

```env
APP_NAME="Barangay Management Information System"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
APP_KEY=base64:your-generated-key-here

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=u123456789_bmis
DB_USERNAME=u123456789_bmis_user
DB_PASSWORD=your-database-password

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync

# Hostinger-specific settings
FORCE_HTTPS=true
SESSION_SECURE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=strict
```

### Step 4: Upload Files

#### Option A: Using File Manager (Recommended for beginners)

1. Go to hPanel → **File Manager**
2. Navigate to `public_html` folder
3. Upload ALL files EXCEPT:
   - `.git/` folder
   - `node_modules/` folder
   - `vendor/` folder (will be recreated)
   - `.env` file (upload separately)
4. Upload the `.env` file separately

#### Option B: Using FTP Client

```bash
# Example using rsync (if you have FTP access)
rsync -avz --exclude='node_modules' --exclude='.git' --exclude='vendor' \
    /path/to/bmis/ username@ftp.hostinger.com:/public_html/
```

### Step 5: Move Laravel to Root

**IMPORTANT**: For security, move Laravel outside public_html:

1. Create folder `bmis_app` in your home directory (same level as public_html)
2. Move ALL files except `public/` folder contents to `bmis_app/`
3. Move contents of `public/` folder to `public_html/`
4. Update `public_html/index.php`:

```php
<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Updated paths for Hostinger structure
require __DIR__.'/../bmis_app/vendor/autoload.php';

$app = require_once __DIR__.'/../bmis_app/bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
```

### Step 6: Install Dependencies via Terminal/SSH

If you have SSH access (Business plan+):

```bash
cd bmis_app
composer install --no-dev --optimize-autoloader
php artisan key:generate
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

If NO SSH access, upload the `vendor/` folder manually after running `composer install` locally.

### Step 7: Set Up Database

1. Go to hPanel → **Databases** → **phpMyAdmin**
2. Select your database
3. Import the database schema by running migrations manually or import a SQL dump

**Manual Migration** (if you have SSH):
```bash
php artisan migrate --force
php artisan db:seed --class=RolePermissionSeeder --force
```

**Without SSH**: Export your local database and import via phpMyAdmin.

### Step 8: Configure File Permissions

In File Manager, set permissions:
- `bmis_app/storage/` and subdirectories: **755**
- `bmis_app/bootstrap/cache/`: **755**
- All PHP files: **644**

### Step 9: Set Up Cron Jobs (if available)

In hPanel → **Advanced** → **Cron Jobs**, add:

```bash
# Laravel Scheduler (every minute)
* * * * * /usr/bin/php /home/username/bmis_app/artisan schedule:run >/dev/null 2>&1
```

### Step 10: Configure SSL

1. Go to hPanel → **Security** → **SSL/TLS**
2. Enable "Force HTTPS Redirect"
3. Install free Let's Encrypt certificate

## 🔧 Hostinger-Specific Configurations

### PHP Configuration

Create `public_html/.htaccess`:

```apache
# Enable HTTPS redirect
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Laravel URL rewriting
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]

# Security headers
<IfModule mod_headers.c>
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-XSS-Protection "1; mode=block"
</IfModule>

# Hide sensitive files
<Files ".env">
    Order allow,deny
    Deny from all
</Files>
```

### Storage Links Setup

Since `php artisan storage:link` might not work, create manual symlink:

1. In File Manager, go to `public_html/`
2. Create folder `storage`
3. Inside, create symlinks or copy files from `bmis_app/storage/app/public/`

## 🚨 Important Notes for Hostinger

### Limitations on Shared Hosting:
- **No SSH** on starter plans (need Business+ for SSH)
- **No Composer** directly (upload vendor folder)
- **No Queue Workers** (use sync driver)
- **Limited Cron Jobs** (basic plans may not have this)
- **File Upload Limits** (usually 64MB max)

### Performance Optimization:
```env
# Use file-based caching for shared hosting
CACHE_STORE=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync

# Optimize for shared hosting
DB_SLOW_QUERY_LOG=false
LOG_LEVEL=error
```

### Memory Management:
Add to `public_html/.htaccess`:

```apache
# Increase memory limit
php_value memory_limit 256M
php_value max_execution_time 300
php_value max_input_vars 3000
php_value upload_max_filesize 10M
php_value post_max_size 10M
```

## 🔍 Troubleshooting

### Common Issues:

1. **500 Internal Server Error**:
   - Check file permissions
   - Verify .env file is uploaded
   - Check error logs in hPanel

2. **Database Connection Error**:
   - Verify database credentials
   - Ensure database exists
   - Check DB_HOST setting

3. **Missing Assets**:
   - Run `npm run build` locally
   - Upload `public/build/` folder
   - Check asset paths in .env

4. **File Upload Issues**:
   - Check PHP upload limits
   - Verify storage permissions
   - Ensure storage links are created

### Debugging Steps:

1. Enable error reporting temporarily:
   ```env
   APP_DEBUG=true
   LOG_LEVEL=debug
   ```

2. Check Laravel logs:
   - `bmis_app/storage/logs/laravel.log`

3. Check server error logs in hPanel

## 📞 Support Resources

- **Hostinger Knowledge Base**: [help.hostinger.com](https://help.hostinger.com)
- **Laravel Documentation**: [laravel.com/docs](https://laravel.com/docs)
- **BMIS Support**: Check application logs and error messages

## ✅ Post-Deployment Checklist

- [ ] Website loads correctly
- [ ] SSL certificate is active
- [ ] Database connection works
- [ ] User login/registration works
- [ ] File uploads work
- [ ] Email notifications work (if configured)
- [ ] All major features tested
- [ ] Performance monitoring set up
- [ ] Regular backups configured

---

**Security Reminder**: Always keep your application updated and monitor for security vulnerabilities. Regularly backup your database and files.
