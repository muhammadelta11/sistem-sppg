# 🔄 Rename Vendor ke Mitra - Progress

## ✅ Backend - SELESAI

### Migrations
- ✅ `create_vendors_table.php` → `create_mitras_table.php` (tabel `vendors` → `mitras`)
- ✅ `add_vendor_id_to_sppgs_table.php` → `add_mitra_id_to_sppgs_table.php` (field `vendor_id` → `mitra_id`)
- ✅ `add_vendor_id_to_users_table.php` → `add_mitra_id_to_users_table.php` (field `vendor_id` → `mitra_id`)

### Models
- ✅ `Vendor.php` → `Mitra.php` (model baru)
- ✅ `User.php` - Update `vendor_id` → `mitra_id`, `vendor()` → `mitra()`, `isVendor()` → `isMitra()`
- ✅ `Sppg.php` - Update `vendor_id` → `mitra_id`, `vendor()` → `mitra()`

### Controllers
- ✅ `SuperAdmin/VendorController.php` → `SuperAdmin/MitraController.php`
- ✅ `Vendor/VendorDashboardController.php` → `Mitra/MitraDashboardController.php`
- ✅ `UserController.php` - Update `vendor_id` → `mitra_id`
- ✅ `SuperAdmin/SppgController.php` - Update `vendor_id` → `mitra_id`, `vendor` → `mitra`
- ✅ `AuthController.php` - Update `vendor` → `mitra` di load relationships

### Routes
- ✅ `/api/vendor/*` → `/api/mitra/*`
- ✅ `/api/super-admin/vendors/*` → `/api/super-admin/mitras/*`

### Seeders
- ✅ `VendorSeeder.php` → `MitraSeeder.php`
- ✅ `UserSeeder.php` - Update vendor users → mitra users
- ✅ `RoleSeeder.php` - Hapus role 'vendor', update role 'mitra' description
- ✅ `DatabaseSeeder.php` - Update VendorSeeder → MitraSeeder

## ⏳ Frontend - PERLU UPDATE

### Pages
- ⏳ `VendorDashboard.vue` → `MitraDashboard.vue`
- ⏳ `SuperAdminDashboard.vue` - Update semua referensi vendor → mitra
- ⏳ `Login.vue` - Update demo accounts vendor → mitra

### Router
- ⏳ `router/index.js` - Update routes vendor → mitra, redirect logic

### Layouts
- ⏳ `MainLayout.vue` - Update navigation untuk mitra

## 📝 Next Steps

1. Rename file `VendorDashboard.vue` → `MitraDashboard.vue`
2. Update semua referensi "vendor" → "mitra" di frontend files
3. Update routes di router
4. Test login sebagai mitra
5. Update documentation files

## ⚠️ Important Notes

- Role 'vendor' sudah dihapus, menggunakan role 'mitra' yang sudah ada
- Tabel `vendors` akan menjadi `mitras` setelah migration
- Field `vendor_id` akan menjadi `mitra_id` setelah migration
- Semua relationships sudah diupdate
