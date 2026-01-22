# Setup Database - Quick Guide

## Langkah-langkah Setup

### 1. Setup Environment
```bash
# Copy .env jika belum ada
cp .env.example .env

# Generate app key
php artisan key:generate
```

### 2. Konfigurasi Database di .env
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_sppg_mbg
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Create Database
Buat database baru di phpMyAdmin atau via command:
```sql
CREATE DATABASE sistem_sppg_mbg CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Run Migrations
```bash
php artisan migrate
```

Ini akan membuat semua tabel yang diperlukan (24 tabel).

### 5. Seed Roles
```bash
php artisan db:seed --class=RoleSeeder
```

Ini akan membuat 4 role: Mitra, SPPI, Admin, Supplier.

### 6. Test Database
```bash
php artisan tinker
```

Di tinker:
```php
>>> \App\Models\Role::count()
// Harus return 4

>>> \App\Models\DailyBalance::count()
// Boleh 0 (belum ada data)
```

### 7. Setup Storage Link (untuk foto nota)
```bash
php artisan storage:link
```

## Troubleshooting

### Error: "Access denied for user"
- Check username dan password di .env
- Pastikan user MySQL punya akses

### Error: "Unknown database"
- Buat database terlebih dahulu
- Check nama database di .env

### Error: "Table already exists"
```bash
php artisan migrate:fresh
php artisan db:seed --class=RoleSeeder
```

**WARNING**: `migrate:fresh` akan menghapus semua data!

### Error: "Class not found"
```bash
composer dump-autoload
```

## Verifikasi Setup

Setelah setup, test API:
```bash
# Test daily balance (harus return JSON dengan value 0)
curl http://sistem-sppg-mbg.test/api/daily-balance/realtime

# Test shopping lists (harus return JSON dengan items: [])
curl http://sistem-sppg-mbg.test/api/shopping-lists

# Test invoices (harus return JSON dengan data: [])
curl http://sistem-sppg-mbg.test/api/invoices
```

Semua harus return JSON, meskipun data kosong. Jika masih error 500, check `storage/logs/laravel.log`.
