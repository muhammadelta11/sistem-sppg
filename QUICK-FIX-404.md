# Quick Fix 404 Error

## ✅ Perbaikan yang Sudah Dilakukan

1. **Double `/api/` prefix** - FIXED
   - `Login.vue`: `/api/auth/login` → `/auth/login`
   - `MainLayout.vue`: `/api/auth/user` → `/auth/user`
   - `MainLayout.vue`: `/api/auth/logout` → `/auth/logout`
   - `router/index.js`: `/api/auth/user` → `/auth/user`

2. **Base URL** sudah benar di `bootstrap.js`:
   ```javascript
   window.axios.defaults.baseURL = '/api';
   ```

## 🔍 Troubleshooting 404

### 1. Cek Browser Console
Buka browser console (F12) dan lihat:
- URL yang di-request
- Error message
- Status code

### 2. Cek Network Tab
Di browser Network tab:
- Lihat request URL
- Lihat response
- Lihat status code

### 3. Test API Langsung
Test langsung di browser:
```
http://sistem-sppg-mbg.test/api/auth/user
```

Jika return JSON (meskipun 401), berarti route OK.

### 4. Cek Routes
Pastikan routes terdaftar. Jika PHP 8.2+ sudah tersedia:
```bash
php artisan route:list | grep api
```

Atau cek manual di `routes/web.php`:
- Line 11-15: Auth routes
- Line 17-77: API routes

### 5. Common Issues

#### Issue: 404 pada `/api/auth/login`
**Check:**
- File `app/Http/Controllers/AuthController.php` ada
- Route terdaftar di `routes/web.php`
- Namespace benar: `\App\Http\Controllers\AuthController::class`

#### Issue: 404 pada semua API
**Check:**
- `.env` - `APP_URL` benar
- Web server (Laragon) running
- Route cache: `php artisan route:clear`

#### Issue: 404 hanya setelah login
**Check:**
- Session driver di `.env`
- Session table ada (jika menggunakan database)
- CSRF token issue

## 🚀 Quick Test

1. **Test Login Page:**
   - Buka: `http://sistem-sppg-mbg.test/login`
   - Harus load tanpa error

2. **Test API (via browser):**
   - Buka: `http://sistem-sppg-mbg.test/api/auth/user`
   - Harus return JSON (401 jika belum login)

3. **Test Login:**
   - Masukkan: `admin@sppg.test` / `password`
   - Harus redirect ke dashboard

## 📝 Checklist

- [ ] Routes terdaftar di `routes/web.php`
- [ ] `AuthController` ada di `app/Http/Controllers/`
- [ ] Base URL sudah `/api` di `bootstrap.js`
- [ ] Tidak ada double `/api/` di axios calls
- [ ] Web server running
- [ ] Database connected

## 💡 Next Steps

Jika masih 404:
1. Check browser console untuk detail error
2. Check Network tab untuk request URL
3. Test API langsung di browser
4. Check Laravel log: `storage/logs/laravel.log`
