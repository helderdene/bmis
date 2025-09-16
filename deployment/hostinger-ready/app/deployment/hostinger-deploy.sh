#!/bin/bash

# BMIS Hostinger Deployment Preparation Script
# This script prepares your Laravel application for Hostinger shared hosting

set -e

echo "🚀 Preparing BMIS for Hostinger Shared Hosting..."

# Color codes for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

print_step() {
    echo -e "${BLUE}[STEP]${NC} $1"
}

# Check if we're in the correct directory
if [ ! -f "artisan" ]; then
    print_error "This script must be run from the Laravel project root directory"
    exit 1
fi

# Step 1: Create deployment folder structure
print_step "Step 1: Creating deployment structure..."
mkdir -p deployment/hostinger-ready/{app,public_html}

# Step 2: Install production dependencies
print_step "Step 2: Installing production dependencies..."
composer install --no-dev --optimize-autoloader --no-interaction

# Step 3: Build frontend assets
print_step "Step 3: Building frontend assets..."
npm ci --silent
npm run build

# Step 4: Clear all caches
print_step "Step 4: Clearing caches..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

# Step 5: Copy application files (excluding public)
print_step "Step 5: Copying application files..."
rsync -av --exclude='public/' \
    --exclude='node_modules/' \
    --exclude='.git/' \
    --exclude='tests/' \
    --exclude='storage/logs/' \
    --exclude='.env' \
    --exclude='deployment/hostinger-ready/' \
    ./ deployment/hostinger-ready/app/

# Step 6: Copy public directory contents
print_step "Step 6: Copying public directory..."
cp -r public/* deployment/hostinger-ready/public_html/

# Step 7: Update index.php for Hostinger structure
print_step "Step 7: Updating index.php for Hostinger..."
cat > deployment/hostinger-ready/public_html/index.php << 'EOF'
<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

/*
|--------------------------------------------------------------------------
| Check If The Application Is Under Maintenance
|--------------------------------------------------------------------------
|
| If the application is in maintenance / demo mode via the "down" command
| we will load this file so that any pre-rendered content can be shown
| instead of starting the framework, which could cause an exception.
|
*/

if (file_exists($maintenance = __DIR__.'/../app/storage/framework/maintenance.php')) {
    require $maintenance;
}

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| this application. We just need to utilize it! We'll simply require it
| into the script here so we don't need to manually load our classes.
|
*/

require __DIR__.'/../app/vendor/autoload.php';

/*
|--------------------------------------------------------------------------
| Run The Application
|--------------------------------------------------------------------------
|
| Once we have the application, we can handle the incoming request using
| the application's HTTP kernel. Then, we will send the response back
| to this client's browser, allowing them to enjoy our application.
|
*/

$app = require_once __DIR__.'/../app/bootstrap/app.php';

$kernel = $app->make(Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
EOF

# Step 8: Copy environment template
print_step "Step 8: Copying environment template..."
cp deployment/hostinger.env.template deployment/hostinger-ready/env-template

# Step 9: Copy .htaccess for Hostinger
print_step "Step 9: Setting up .htaccess..."
cp deployment/hostinger-htaccess deployment/hostinger-ready/public_html/.htaccess

# Step 10: Create storage directories
print_step "Step 10: Creating storage structure..."
mkdir -p deployment/hostinger-ready/app/storage/{app/{public,private/{exports,documents,backups}},framework/{cache,sessions,views},logs}
mkdir -p deployment/hostinger-ready/app/bootstrap/cache

# Step 11: Set proper permissions for local testing
print_step "Step 11: Setting permissions..."
chmod -R 755 deployment/hostinger-ready/app/storage
chmod -R 755 deployment/hostinger-ready/app/bootstrap/cache

# Step 12: Create database migration file
print_step "Step 12: Creating database export..."
if [ -f "database/database.sqlite" ]; then
    print_status "Exporting SQLite database structure..."
    php artisan schema:dump --database=sqlite --path=deployment/hostinger-ready/database-schema.sql
elif command -v mysqldump &> /dev/null; then
    print_warning "Create a MySQL dump manually: mysqldump -u username -p database_name > deployment/hostinger-ready/database-dump.sql"
else
    print_warning "Please create a database dump manually for your production database"
fi

# Step 13: Create deployment instructions
print_step "Step 13: Creating deployment instructions..."
cat > deployment/hostinger-ready/DEPLOYMENT-INSTRUCTIONS.txt << 'EOF'
BMIS Hostinger Deployment Instructions
=====================================

Your application is ready for Hostinger deployment!

FOLDER STRUCTURE:
- app/ → Upload to your home directory (outside public_html)
- public_html/ → Upload contents to your public_html folder
- env-template → Rename to .env and configure

NEXT STEPS:

1. Create MySQL database in Hostinger hPanel
2. Upload 'app' folder to your home directory (same level as public_html)
3. Upload 'public_html' contents to your public_html folder
4. Rename 'env-template' to '.env' and configure database settings
5. Run database migrations (if you have SSH access)
6. Test your application

DATABASE SETUP:
- Import database-schema.sql or database-dump.sql via phpMyAdmin
- Or run: php artisan migrate --force (if SSH available)

IMPORTANT FILES:
- .htaccess is already configured for Hostinger
- index.php is updated for the new folder structure
- Storage permissions may need to be set via File Manager

For detailed instructions, see: deployment/hostinger-setup.md
EOF

# Step 14: Create a zip file for easy upload
print_step "Step 14: Creating deployment package..."
cd deployment/hostinger-ready
zip -r ../bmis-hostinger-ready.zip . -x "*.DS_Store" "*/.*"
cd ../..

# Final summary
print_status "✅ Deployment preparation completed!"
echo ""
echo "📦 Your application is ready for Hostinger deployment:"
echo "   📁 deployment/hostinger-ready/ - All files ready for upload"
echo "   📦 deployment/bmis-hostinger-ready.zip - Convenient zip package"
echo ""
echo "📋 Next steps:"
echo "   1. Read deployment/hostinger-setup.md for detailed instructions"
echo "   2. Create database in Hostinger hPanel"
echo "   3. Upload files using File Manager or FTP"
echo "   4. Configure environment variables"
echo "   5. Import database"
echo ""
print_warning "Remember to:"
echo "   • Configure your .env file with Hostinger database details"
echo "   • Set up SSL certificate in hPanel"
echo "   • Test all functionality after deployment"
echo "   • Set up regular backups"
echo ""
print_status "🎉 Good luck with your deployment!"
