# Troubleshooting Guide

## Error 500 (Internal Server Error)

Jika mendapatkan error 500, kemungkinan penyebabnya:

### 1. Database Belum Di-migrate

**Solusi:**
```bash
php artisan migrate
```

Pastikan semua tabel sudah dibuat. Jika ada error, check:
- Database connection di `.env`
- Pastikan database sudah dibuat
- Check migration files

### 2. Tabel Kosong

Beberapa endpoint mungkin error jika tabel kosong. Sistem sudah di-update untuk handle empty data dengan return default values.

**Test:**
```bash
# Test API langsung
curl http://sistem-sppg-mbg.test/api/daily-balance/realtime
```

### 3. Model/Relationship Error

Jika ada error tentang relationship, pastikan:
- Semua models sudah dibuat
- Relationships sudah didefinisikan dengan benar
- Foreign keys sudah ada di database

**Check:**
```bash
php artisan tinker
>>> \App\Models\DailyBalance::count()
>>> \App\Models\Invoice::count()
```

## Vue Warning: TransitionGroup children must be keyed

**Status: FIXED** ✅

Toast component sudah diperbaiki dengan:
- Key yang unique: `:key="`toast-${toast.id}`"`
- Conditional rendering: `v-if="toasts.length > 0"`

Jika masih muncul warning, refresh browser (hard refresh: Ctrl+Shift+R)

## API 404 Errors

**Status: FIXED** ✅

Semua API calls sudah diperbaiki untuk menghapus double `/api/` prefix.

**Check:**
- Base URL di `resources/js/bootstrap.js` sudah `/api`
- Semua axios calls tidak menggunakan `/api/` prefix lagi

## Setup Database

Jika belum setup database:

```bash
# 1. Setup .env
cp .env.example .env
php artisan key:generate

# 2. Update database config di .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_sppg_mbg
DB_USERNAME=root
DB_PASSWORD=

# 3. Create database
# (via phpMyAdmin atau command line)

# 4. Run migrations
php artisan migrate

# 5. Seed roles
php artisan db:seed --class=RoleSeeder
```

## Test API Endpoints

Test endpoints secara manual:

```bash
# Daily Balance
curl http://sistem-sppg-mbg.test/api/daily-balance/realtime

# Shopping Lists
curl http://sistem-sppg-mbg.test/api/shopping-lists

# Invoices
curl http://sistem-sppg-mbg.test/api/invoices

# Stocks
curl http://sistem-sppg-mbg.test/api/stocks
```

Jika semua return JSON (meskipun empty), berarti backend OK.

## Check Laravel Logs

Jika masih ada error, check log:

```bash
tail -f storage/logs/laravel.log
```

Atau buka file: `storage/logs/laravel.log`

## Common Issues

### Issue: "Class not found"
**Solution:** Run `composer dump-autoload`

### Issue: "Table doesn't exist"
**Solution:** Run `php artisan migrate`

### Issue: "Route not found"
**Solution:** Check `routes/web.php` dan pastikan route sudah terdaftar

### Issue: "Method not found"
**Solution:** Check controller dan pastikan method ada

## Next Steps

Setelah semua error fixed:
1. ✅ Test semua halaman
2. ✅ Test form submissions
3. ✅ Test API endpoints
4. ✅ Add sample data untuk testing
5. ✅ Setup authentication (optional)
