# Panduan Seeder Data Sample

## Cara Menjalankan Seeder

### 1. Seed Semua Data (Recommended)
```bash
php artisan db:seed
```

Ini akan menjalankan:
- RoleSeeder (roles)
- UserSeeder (users)
- SampleDataSeeder (sample data)

### 2. Seed Hanya Sample Data
```bash
php artisan db:seed --class=SampleDataSeeder
```

### 3. Fresh Migration + Seed
```bash
php artisan migrate:fresh --seed
```

**WARNING**: `migrate:fresh` akan menghapus semua data!

## Data yang Akan Dibuat

### 1. Suppliers (3 suppliers)
- **PT Sumber Pangan Sejahtera** (SUP001)
  - Contact: Budi Santoso (081234567890)
- **CV Bumbu Nusantara** (SUP002)
  - Contact: Siti Nurhaliza (081987654321)
- **UD Sayur Segar** (SUP003)
  - Contact: Ahmad Fauzi (081112223334)

### 2. Raw Materials (10 bahan baku)
- Beras Premium (BR001) - 100 kg
- Minyak Goreng (MG001) - 30 liter
- Kecap Manis (KC001) - 15 botol
- Garam (GR001) - 10 kg
- Gula Pasir (GP001) - 20 kg
- Bawang Merah (BM001) - 8 kg
- Bawang Putih (BP001) - 5 kg
- Cabai Merah (CM001) - 3 kg
- Tomat (TM001) - 8 kg
- Ayam Potong (AP001) - 15 kg

### 3. Institutions (3 instansi)
- SD Negeri 01 Jakarta (SDN001)
- SD Negeri 02 Jakarta (SDN002)
- SMP Negeri 01 Jakarta (SMPN001)

### 4. Menu & Menu Items
- Menu: "Menu Bulan Januari 2024"
- Menu Items untuk hari ini:
  - Nasi Goreng (lunch) - 100 porsi
  - Sayur Asem (lunch) - 100 porsi
  - Ayam Goreng (lunch) - 100 porsi

## Verifikasi Data

Setelah seeder berjalan, cek di database:

```sql
-- Cek suppliers
SELECT * FROM suppliers;

-- Cek raw materials
SELECT * FROM raw_materials;

-- Cek institutions
SELECT * FROM institutions;

-- Cek menus
SELECT * FROM menus;

-- Cek menu items
SELECT * FROM menu_items;
```

## Testing dengan Data Sample

### 1. Test Purchase
1. Login sebagai **Mitra**
2. Klik **Purchases** → **Tambah**
3. Pilih supplier dari dropdown (ada 3 pilihan)
4. Pilih bahan baku dari dropdown (ada 10 pilihan)
5. Isi quantity dan harga
6. Simpan

### 2. Test Shopping List
1. Login sebagai **Admin**
2. Klik **Shopping Lists**
3. Generate shopping list
4. Lihat kebutuhan belanja

### 3. Test Suppliers
1. Login sebagai **Admin** atau **Mitra**
2. Klik **Suppliers**
3. Lihat 3 suppliers dengan kontak
4. Tambah supplier baru jika perlu

### 4. Test Stocks
1. Login sebagai **Admin** atau **Mitra**
2. Klik **Stocks**
3. Lihat 10 bahan baku dengan stok

## Troubleshooting

### Error: "Duplicate entry"
**Solution:**
Seeder menggunakan `updateOrCreate`, jadi aman dijalankan berulang kali. Data akan di-update jika sudah ada.

### Error: "Foreign key constraint"
**Solution:**
Pastikan migrations sudah di-run:
```bash
php artisan migrate
```

### Data tidak muncul
**Solution:**
1. Check database connection
2. Check migrations sudah di-run
3. Clear cache:
   ```bash
   php artisan cache:clear
   php artisan config:clear
   ```

## Customize Data

Jika ingin menambah atau mengubah data sample, edit file:
```
database/seeders/SampleDataSeeder.php
```

Kemudian jalankan:
```bash
php artisan db:seed --class=SampleDataSeeder
```

## Status

✅ SampleDataSeeder - Created
✅ DatabaseSeeder - Updated
✅ Data sample - Ready

Silakan jalankan `php artisan db:seed` untuk mengisi data sample!
