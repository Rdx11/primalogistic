# Deployment Guide - Primalogi TMS

## 📋 Prerequisites

- PHP 8.2 atau lebih tinggi
- Composer
- Node.js 18+ dan NPM
- MySQL 8.0 atau lebih tinggi
- Web server (Apache/Nginx)

## 🚀 Deployment Steps

### 1. Clone & Install Dependencies

```bash
# Clone repository (jika dari git)
git clone [repository-url]
cd primalogi

# Install PHP dependencies
composer install --optimize-autoloader --no-dev

# Install JavaScript dependencies
npm ci --production
npm run build
```

### 2. Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

Edit `.env` file dan sesuaikan dengan server production:

```env
APP_NAME="Primalogi TMS"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=primalogi_tms
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### 3. Database Setup

```bash
# Create database
mysql -u root -p
CREATE DATABASE primalogi_tms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;

# Run migrations
php artisan migrate --force

# IMPORTANT: Run PRODUCTION seeder (NOT the default seeder)
php artisan db:seed --class=ProductionSeeder
```

**⚠️ PENTING:** Gunakan `ProductionSeeder` untuk production, BUKAN `DatabaseSeeder` (yang berisi dummy data)!

### 4. Storage & Cache

```bash
# Create storage link
php artisan storage:link

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan filament:cache-components

# Set permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 5. Web Server Configuration

#### Nginx Configuration

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name yourdomain.com;
    root /var/www/primalogi/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

#### Apache Configuration

```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAdmin admin@yourdomain.com
    DocumentRoot /var/www/primalogi/public

    <Directory /var/www/primalogi/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/primalogi-error.log
    CustomLog ${APACHE_LOG_DIR}/primalogi-access.log combined
</VirtualHost>
```

### 6. SSL Certificate (Recommended)

```bash
# Using Certbot (Let's Encrypt)
sudo certbot --nginx -d yourdomain.com
```

### 7. Queue Worker (Optional but Recommended)

```bash
# Setup supervisor for queue worker
sudo nano /etc/supervisor/conf.d/primalogi-worker.conf
```

```ini
[program:primalogi-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/primalogi/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/primalogi/storage/logs/worker.log
stopwaitsecs=3600
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start primalogi-worker:*
```

### 8. Scheduler (Required for automated tasks)

```bash
# Add to crontab
crontab -e

# Add this line:
* * * * * cd /var/www/primalogi && php artisan schedule:run >> /dev/null 2>&1
```

## 🔐 Default Login Credentials

```
Email: superadmin@primalogistic.com
Password: Primalogi@2025
```

**⚠️ PENTING:** Segera ganti password setelah login pertama kali!

## 📝 Post-Deployment Checklist

- [ ] Environment file configured correctly
- [ ] Database migrated successfully
- [ ] Production seeder run (only SuperAdmin created)
- [ ] Storage linked
- [ ] Caches cleared and optimized
- [ ] File permissions set correctly
- [ ] Web server configured
- [ ] SSL certificate installed
- [ ] Queue worker running (if using)
- [ ] Cron job configured
- [ ] First login successful
- [ ] Password changed from default
- [ ] Test tracking page works
- [ ] Test admin panel access

## 🔄 Updating Application

```bash
# Pull latest changes (if using git)
git pull origin main

# Update dependencies
composer install --optimize-autoloader --no-dev
npm ci --production
npm run build

# Run migrations
php artisan migrate --force

# Clear and cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan filament:cache-components

# Restart queue workers (if using)
sudo supervisorctl restart primalogi-worker:*
```

## 🛠️ Troubleshooting

### Storage Permission Issues
```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### Clear All Caches
```bash
php artisan optimize:clear
php artisan filament:cache-components
```

### Database Connection Issues
- Check `.env` database credentials
- Ensure MySQL service is running
- Verify user has proper permissions

### 500 Error
- Check `storage/logs/laravel.log`
- Ensure `APP_DEBUG=false` in production
- Verify file permissions

## 📞 Support

Untuk bantuan deployment, hubungi:
- Email: primaanugerahlogistik@gmail.com
- Phone: 0856-4636-1990 / 0822-2666-7250

---

**Catatan:** Dokumentasi ini untuk deployment production. Untuk development, gunakan `php artisan db:seed` (dengan dummy data).
