# Quick Fix untuk Error 500

## Masalah
Error 500 terjadi karena:
1. Database belum di-migrate (tabel tidak ada)
2. Tabel kosong menyebabkan query error
3. Relationship error

## Solusi Cepat

### 1. Migrate Database
```bash
php artisan migrate
```

### 2. Seed Roles
```bash
php artisan db:seed --class=RoleSeeder
```

### 3. Test API
Setelah migrate, test API:
```bash
# Test daily balance
curl http://sistem-sppg-mbg.test/api/daily-balance/realtime

# Harus return JSON, meskipun semua value 0
```

### 4. Jika Masih Error 500

Check Laravel log:
```bash
# Windows PowerShell
Get-Content storage\logs\laravel.log -Tail 50

# Atau buka file langsung
notepad storage\logs\laravel.log
```

### 5. Common Fixes

**Error: "Table doesn't exist"**
```bash
php artisan migrate:fresh
php artisan db:seed --class=RoleSeeder
```

**Error: "Class not found"**
```bash
composer dump-autoload
```

**Error: "Route not found"**
- Check `routes/web.php`
- Run `php artisan route:list` untuk melihat semua routes

## Status Perbaikan

✅ **Toast Component** - Fixed (key sudah ada, conditional rendering)
✅ **API Calls** - Fixed (double /api/ sudah dihapus)
✅ **Error Handling** - Added (semua controller sekarang handle empty data)
✅ **Services** - Updated (COALESCE untuk handle null values)

## Next Steps

1. Run migrations
2. Test API endpoints
3. Add sample data jika perlu
4. Check browser console untuk Vue warnings
