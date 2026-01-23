# 📋 Mapping Admin SPPG ke Mitra

## ✅ Masalah yang Diperbaiki

Sebelumnya, Admin SPPG ter-assign ke DEFAULT SPPG yang **tidak memiliki mitra_id**, sehingga tidak muncul di monitoring Super Admin Dashboard.

## 🔧 Solusi

### 1. Update SppgSeeder
- **DEFAULT SPPG** (SPPG Jakarta Selatan) → Assign ke **MITRA-ABC**
- **SPPG Bandung** → Assign ke **MITRA-XYZ**
- **SPPG Jakarta Utara** → Assign ke **MITRA-ABC**
- **PLATFORM SPPG** → Tidak terikat ke mitra (untuk Super Admin)

### 2. Update UserSeeder
Admin SPPG sekarang ter-distribute ke SPPG yang berbeda:

| Admin SPPG | Email | SPPG | Mitra |
|------------|-------|------|-------|
| Admin SPPG 1 | `admin-sppg1@sppg.test` | SPPG Jakarta Selatan (DEFAULT) | **MITRA-ABC** |
| Admin SPPG 2 | `admin-sppg2@sppg.test` | SPPG Bandung | **MITRA-XYZ** |
| Admin SPPG 3 | `admin-sppg3@sppg.test` | SPPG Jakarta Utara | **MITRA-ABC** |

## 📊 Struktur SPPG & Mitra

```
MITRA-ABC
├── SPPG Jakarta Selatan (DEFAULT)
│   └── Admin SPPG 1 (admin-sppg1@sppg.test)
└── SPPG Jakarta Utara
    └── Admin SPPG 3 (admin-sppg3@sppg.test)

MITRA-XYZ
└── SPPG Bandung
    └── Admin SPPG 2 (admin-sppg2@sppg.test)
```

## 🎯 Cara Monitoring di Super Admin Dashboard

1. **Login sebagai Super Admin:**
   - `admin-sistem@sppg.test`
   - `super-admin1@sppg.test`
   - `super-admin2@sppg.test`

2. **Di Dashboard Super Admin:**
   - Semua SPPG yang memiliki `mitra_id` akan muncul
   - Bisa filter berdasarkan Mitra
   - Bisa lihat detail setiap SPPG dan admin-nya

3. **Monitoring per Mitra:**
   - **MITRA-ABC** memiliki 2 SPPG:
     - SPPG Jakarta Selatan (Admin: admin-sppg1@sppg.test)
     - SPPG Jakarta Utara (Admin: admin-sppg3@sppg.test)
   - **MITRA-XYZ** memiliki 1 SPPG:
     - SPPG Bandung (Admin: admin-sppg2@sppg.test)

## 🔄 Cara Update Data

Jika ingin mengubah mapping, jalankan:

```bash
php artisan db:seed --class=SppgSeeder
php artisan db:seed --class=UserSeeder
```

Atau reset semua:

```bash
php artisan migrate:fresh --seed
```

## ✅ Verifikasi

Setelah seeder berjalan, cek di database:

```sql
-- Cek SPPG dan mitra-nya
SELECT s.id, s.name, s.code, m.name as mitra_name, m.code as mitra_code
FROM sppgs s
LEFT JOIN mitras m ON s.mitra_id = m.id
WHERE s.code IN ('DEFAULT', 'SPPG-BANDUNG', 'SPPG-JAKARTA-UTARA');

-- Cek Admin SPPG dan SPPG-nya
SELECT u.id, u.name, u.email, s.name as sppg_name, m.name as mitra_name
FROM users u
JOIN sppgs s ON u.sppg_id = s.id
LEFT JOIN mitras m ON s.mitra_id = m.id
WHERE u.email IN ('admin-sppg1@sppg.test', 'admin-sppg2@sppg.test', 'admin-sppg3@sppg.test');
```

## 📝 Catatan

- Semua SPPG sekarang memiliki `mitra_id` (kecuali PLATFORM SPPG)
- Admin SPPG ter-distribute ke SPPG yang berbeda untuk demo
- Super Admin bisa monitoring semua SPPG berdasarkan mitra
- Mitra user bisa monitoring SPPG milik mereka (read-only)
