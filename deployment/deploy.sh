#!/bin/bash

# BMIS Production Deployment Script
# This script prepares and deploys the Barangay Management Information System

set -e  # Exit on any error

echo "🚀 Starting BMIS Deployment Process..."

# Color codes for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if we're in the correct directory
if [ ! -f "artisan" ]; then
    print_error "This script must be run from the Laravel project root directory"
    exit 1
fi

# Check if .env file exists
if [ ! -f ".env" ]; then
    print_error ".env file not found. Please copy deployment/production.env.template to .env and configure it."
    exit 1
fi

# Step 1: Update dependencies
print_status "Step 1: Installing Composer dependencies..."
composer install --no-dev --optimize-autoloader

# Step 2: Install Node.js dependencies and build assets
print_status "Step 2: Building frontend assets..."
npm ci
npm run build

# Step 3: Generate application key if not set
print_status "Step 3: Checking application key..."
if grep -q "APP_KEY=$" .env; then
    print_warning "Generating new application key..."
    php artisan key:generate --force
fi

# Step 4: Clear and cache configurations
print_status "Step 4: Optimizing application..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear

# Cache configurations for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Step 5: Set proper permissions
print_status "Step 5: Setting file permissions..."
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chmod -R 755 public/storage

# Step 6: Create symbolic link for storage
print_status "Step 6: Creating storage link..."
php artisan storage:link

# Step 7: Run database migrations (with confirmation)
print_warning "Step 7: Database migration required."
read -p "Do you want to run database migrations? (y/N): " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    print_status "Running database migrations..."
    php artisan migrate --force
else
    print_warning "Skipping database migrations. Remember to run them manually: php artisan migrate --force"
fi

# Step 8: Seed essential data (optional)
read -p "Do you want to seed essential data (roles, permissions, etc.)? (y/N): " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    print_status "Seeding essential data..."
    php artisan db:seed --class=RolePermissionSeeder --force
else
    print_warning "Skipping data seeding. You may need to run seeders manually."
fi

# Step 9: Clear any cached data
print_status "Step 9: Final cleanup..."
php artisan queue:restart

# Step 10: Security check
print_status "Step 10: Running security checks..."

# Check if APP_DEBUG is false
if grep -q "APP_DEBUG=true" .env; then
    print_error "SECURITY WARNING: APP_DEBUG should be false in production!"
    exit 1
fi

# Check if APP_ENV is production
if ! grep -q "APP_ENV=production" .env; then
    print_warning "APP_ENV should be set to 'production' for production deployment"
fi

# Check if HTTPS is enforced
if ! grep -q "FORCE_HTTPS=true" .env; then
    print_warning "Consider enabling FORCE_HTTPS=true for production security"
fi

print_status "✅ Deployment completed successfully!"
print_status "🔧 Post-deployment checklist:"
echo "   1. Verify your web server configuration"
echo "   2. Set up SSL/TLS certificate"
echo "   3. Configure automated backups"
echo "   4. Set up monitoring and logging"
echo "   5. Test all critical functionality"
echo "   6. Configure cron jobs for scheduled tasks"

# Display important URLs and commands
print_status "📋 Important commands for production:"
echo "   • Clear cache: php artisan cache:clear"
echo "   • Update app: git pull && composer install --no-dev && npm run build && php artisan migrate"
echo "   • View logs: php artisan pail"
echo "   • Queue worker: php artisan queue:work --daemon"

print_status "🎉 BMIS is ready for production!"
