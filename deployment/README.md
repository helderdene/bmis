# BMIS Production Deployment Guide

This directory contains all the necessary files and configurations for deploying the Barangay Management Information System (BMIS) to a production hosting environment.

## 📋 Pre-Deployment Checklist

### Server Requirements
- **PHP**: 8.2 or higher
- **Database**: MySQL 8.0+ or MariaDB 10.3+
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **Node.js**: 18+ (for building assets)
- **Composer**: 2.0+
- **SSL Certificate**: Required for HTTPS

### Server Extensions Required
```bash
php-cli php-fpm php-mysql php-mbstring php-xml php-curl 
php-zip php-gd php-bcmath php-json php-tokenizer
```

## 🚀 Deployment Steps

### 1. Prepare Your Server

#### For Ubuntu/Debian:
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install required packages
sudo apt install -y nginx mysql-server php8.2-fpm php8.2-cli php8.2-mysql \
    php8.2-mbstring php8.2-xml php8.2-curl php8.2-zip php8.2-gd \
    php8.2-bcmath php8.2-json php8.2-tokenizer composer nodejs npm

# Secure MySQL installation
sudo mysql_secure_installation
```

### 2. Upload Your Application

```bash
# Create application directory
sudo mkdir -p /var/www/bmis
sudo chown $USER:$USER /var/www/bmis

# Upload your application files (excluding .git, node_modules, vendor)
# You can use rsync, scp, or your hosting provider's file manager
```

### 3. Configure Environment

```bash
# Copy environment template
cp deployment/production.env.template .env

# Edit the .env file with your production values
nano .env
```

**Important .env variables to configure:**
- `APP_URL` - Your domain URL
- `DB_*` - Database credentials
- `APP_KEY` - Will be generated during deployment
- `MAIL_*` - Email configuration for notifications

### 4. Run Deployment Script

```bash
# Make script executable (if not already)
chmod +x deployment/deploy.sh

# Run deployment
./deployment/deploy.sh
```

### 5. Configure Web Server

#### For Nginx:
```bash
# Copy configuration
sudo cp deployment/nginx.conf /etc/nginx/sites-available/bmis

# Update the configuration with your domain and SSL certificate paths
sudo nano /etc/nginx/sites-available/bmis

# Enable site
sudo ln -s /etc/nginx/sites-available/bmis /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx
```

#### For Apache:
```bash
# Copy .htaccess to web root
cp deployment/.htaccess public/

# Configure virtual host (create /etc/apache2/sites-available/bmis.conf)
# Enable required modules
sudo a2enmod rewrite ssl headers expires deflate
sudo a2ensite bmis
sudo systemctl reload apache2
```

### 6. Set Up Database

```bash
# Create database and user
mysql -u root -p
```

```sql
CREATE DATABASE bmis_production CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'bmis_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON bmis_production.* TO 'bmis_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 7. Set Up Cron Jobs

```bash
# Add to crontab
crontab -e
```

Add these lines:
```bash
# Laravel Scheduler
* * * * * cd /var/www/bmis && php artisan schedule:run >> /dev/null 2>&1

# Queue Worker (alternative to supervisor)
@reboot cd /var/www/bmis && php artisan queue:work --daemon --sleep=3 --tries=3 >> /dev/null 2>&1
```

### 8. Set Up Queue Worker (Recommended)

Install Supervisor for better queue management:

```bash
sudo apt install supervisor

# Create supervisor configuration
sudo nano /etc/supervisor/conf.d/bmis-worker.conf
```

```ini
[program:bmis-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/bmis/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/log/bmis-worker.log
stopwaitsecs=3600
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start bmis-worker:*
```

## 🔧 Post-Deployment Configuration

### 1. SSL Certificate Setup

Use Let's Encrypt for free SSL:
```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com
```

### 2. Backup Configuration

Set up automated backups:
```bash
# Create backup script
sudo nano /usr/local/bin/bmis-backup.sh
```

### 3. Monitoring Setup

- Configure log rotation
- Set up uptime monitoring
- Configure error alerting
- Monitor disk space and performance

### 4. Security Hardening

- Change default SSH port
- Configure firewall (UFW)
- Set up fail2ban for brute force protection
- Regular security updates

## 🔍 Troubleshooting

### Common Issues:

1. **Permission Errors:**
   ```bash
   sudo chown -R www-data:www-data /var/www/bmis/storage
   sudo chown -R www-data:www-data /var/www/bmis/bootstrap/cache
   sudo chmod -R 775 /var/www/bmis/storage
   sudo chmod -R 775 /var/www/bmis/bootstrap/cache
   ```

2. **Database Connection Issues:**
   - Check database credentials in `.env`
   - Verify MySQL service is running
   - Check firewall rules

3. **Asset Issues:**
   ```bash
   npm run build
   php artisan storage:link
   ```

4. **Queue Not Processing:**
   ```bash
   php artisan queue:restart
   sudo supervisorctl restart bmis-worker:*
   ```

## 📞 Support

For deployment issues:
1. Check application logs: `tail -f storage/logs/laravel.log`
2. Check web server logs: `tail -f /var/log/nginx/bmis_error.log`
3. Check queue status: `php artisan queue:work --verbose`

## 🔄 Updates

To update the application:
```bash
git pull origin main
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan queue:restart
```

---

**Security Note:** Always test deployments in a staging environment first and keep regular backups of your database and files.
