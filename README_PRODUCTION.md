# Primalogi TMS - Production Ready

Transport Management System untuk PT Prima Anugerah Logistik

## 📦 Apa yang Sudah Disiapkan?

### ✅ Clean Database
- **Hanya 1 Super Admin account**
- Tidak ada dummy data
- Tidak ada test users
- Database bersih siap production

### ✅ Production Seeder
File: `database/seeders/ProductionSeeder.php`
- Membuat 6 roles (SUPERADMIN, ADMIN, DISPATCHER, MANAJER, DRIVER, KLIEN)
- Membuat 1 Super Admin user saja

### ✅ Development Seeder (Tetap Tersedia)
File: `database/seeders/DatabaseSeeder.php`
- Berisi dummy data lengkap untuk testing
- **JANGAN digunakan di production!**

## 🚀 Quick Start Production

```bash
# 1. Setup environment
cp .env.example .env
php artisan key:generate

# 2. Configure .env (database, mail, etc)
nano .env

# 3. Run migrations
php artisan migrate --force

# 4. Run PRODUCTION seeder (PENTING!)
php artisan db:seed --class=ProductionSeeder

# 5. Build assets
npm ci --production
npm run build

# 6. Optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan filament:cache-components
```

## 🔐 Default Login

```
URL: https://yourdomain.com/admin
Email: superadmin@primalogistic.com
Password: Primalogi@2025
```

⚠️ **PENTING:** Segera ganti password setelah login pertama!

## 📂 Struktur File Seeder

```
database/seeders/
├── DatabaseSeeder.php      ❌ DEVELOPMENT ONLY (dengan dummy data)
├── ProductionSeeder.php    ✅ PRODUCTION (clean, hanya SuperAdmin)
├── RoleSeeder.php          (digunakan oleh ProductionSeeder)
├── AdminUserSeeder.php     (hanya untuk development)
└── DummyDataSeeder.php     (hanya untuk development)
```

## 🗑️ Membersihkan Database (Jika Sudah Ada Data)

Jika Anda sudah pernah run seeder development dan ingin membersihkan:

```bash
# Reset database
php artisan migrate:fresh

# Run production seeder
php artisan db:seed --class=ProductionSeeder
```

## 📋 Checklist Sebelum Go Live

### Database
- [ ] Database production sudah dibuat
- [ ] Migrations sudah dijalankan
- [ ] **ProductionSeeder sudah dijalankan** (BUKAN DatabaseSeeder!)
- [ ] Hanya ada 1 user (Super Admin)
- [ ] Password sudah diganti dari default

### Configuration
- [ ] `.env` APP_ENV=production
- [ ] `.env` APP_DEBUG=false
- [ ] `.env` Database credentials benar
- [ ] `.env` Mail configuration benar
- [ ] `.env` APP_URL sesuai domain

### Security
- [ ] Storage link dibuat (`php artisan storage:link`)
- [ ] File permissions benar (755/644)
- [ ] SSL certificate installed
- [ ] Force HTTPS enabled

### Optimization
- [ ] Config cached (`php artisan config:cache`)
- [ ] Routes cached (`php artisan route:cache`)
- [ ] Views cached (`php artisan view:cache`)
- [ ] Filament cached (`php artisan filament:cache-components`)
- [ ] Assets built (`npm run build`)

### Monitoring
- [ ] Queue worker running (if used)
- [ ] Cron job configured
- [ ] Log files writable
- [ ] Error logging configured

## 🔄 Deployment Script

Buat file `deploy.sh`:

```bash
#!/bin/bash

echo "🚀 Deploying Primalogi TMS..."

# Pull latest changes
git pull origin main

# Install dependencies
composer install --optimize-autoloader --no-dev
npm ci --production

# Build assets
npm run build

# Run migrations
php artisan migrate --force

# Clear and optimize
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan filament:cache-components

# Restart services
sudo supervisorctl restart primalogi-worker:*

echo "✅ Deployment completed!"
```

## 📱 Features

### Public Pages
- Landing page dengan banner
- Halaman tracking pengiriman (clean & professional)
- Responsive design

### Admin Panel (Filament v5)
- Dashboard dengan widgets & charts
- CRUD untuk semua resources
- Role-based access control
- Real-time order tracking
- Document management
- Export reports (Excel)

### Resources
- Orders (dengan tracking logs)
- Clients
- Drivers
- Vehicles
- Carriers
- Material Types
- Documents (Surat Jalan, Invoice, POD)
- Users & Roles

## 🛠️ Tech Stack

- **Backend:** Laravel 11
- **Admin Panel:** Filament v5
- **Frontend:** Inertia.js v3 + React
- **Styling:** Tailwind CSS
- **Database:** MySQL 8.0
- **Icons:** Heroicons

## 📞 Support

**PT Prima Anugerah Logistik**
- Email: primaanugerahlogistik@gmail.com
- Phone: 0856-4636-1990
- Phone 2: 0822-2666-7250
- Location: Surabaya, Jawa Timur

## 📄 Documentation

- [DEPLOYMENT.md](DEPLOYMENT.md) - Complete deployment guide
- [RULES.md](RULES.md) - Development rules & guidelines
- [design.md](design.md) - Design specifications
- [laravel-best-practice.md](laravel-best-practice.md) - Laravel best practices

## ⚠️ Important Notes

1. **JANGAN run `php artisan db:seed` di production!**
   - Itu akan membuat dummy data
   - Gunakan `php artisan db:seed --class=ProductionSeeder`

2. **Database akan bersih dengan hanya:**
   - 6 roles
   - 1 Super Admin user
   - Tidak ada data lain

3. **Setelah deployment:**
   - Login segera
   - Ganti password default
   - Mulai input data real

## 🎉 Ready for Production!

Aplikasi sudah siap untuk production dengan database yang bersih dan hanya 1 Super Admin account.

---

**Version:** 1.0.0  
**Last Updated:** June 2026  
**Developed for:** PT Prima Anugerah Logistik
