# Akun Demo untuk Testing Sistem SPPG MBG

Semua akun demo menggunakan password: **`password`**

## 📋 Daftar Akun Demo

### 🔴 Admin SPPG (Master Controller)
Mengelola seluruh sistem, master data, dan konfigurasi

| Email | Nama | Password |
|-------|------|----------|
| admin-sppg1@sppg.test | Admin SPPG 1 | password |
| admin-sppg2@sppg.test | Admin SPPG 2 | password |
| admin-sppg3@sppg.test | Admin SPPG 3 | password |

### 🔴 Admin (Legacy)
Administrator sistem (maps to Admin SPPG)

| Email | Nama | Password |
|-------|------|----------|
| admin@sppg.test | Administrator | password |
| admin2@sppg.test | Admin 2 | password |

### 🟡 Petugas Dapur
Input stok, pemakaian bahan, penerimaan barang

| Email | Nama | Password |
|-------|------|----------|
| petugas-dapur1@sppg.test | Petugas Dapur 1 | password |
| petugas-dapur2@sppg.test | Petugas Dapur 2 | password |
| petugas-dapur3@sppg.test | Petugas Dapur 3 | password |
| petugas-dapur4@sppg.test | Petugas Dapur 4 | password |
| petugas-dapur5@sppg.test | Petugas Dapur 5 | password |

### 🟢 Ahli Gizi
Menentukan standar gizi & validasi menu

| Email | Nama | Password |
|-------|------|----------|
| ahli-gizi1@sppg.test | Ahli Gizi 1 | password |
| ahli-gizi2@sppg.test | Ahli Gizi 2 | password |
| ahli-gizi3@sppg.test | Ahli Gizi 3 | password |

### 🔵 Bagian Keuangan
Verifikasi invoice, pembayaran, laporan keuangan

| Email | Nama | Password |
|-------|------|----------|
| keuangan1@sppg.test | Bagian Keuangan 1 | password |
| keuangan2@sppg.test | Bagian Keuangan 2 | password |
| keuangan3@sppg.test | Bagian Keuangan 3 | password |

### 🟣 Pimpinan
Monitoring, approval, evaluasi

| Email | Nama | Password |
|-------|------|----------|
| pimpinan1@sppg.test | Pimpinan 1 | password |
| pimpinan2@sppg.test | Pimpinan 2 | password |

### 🟠 Supplier
Mengirim invoice & data pengiriman

| Email | Nama | Password |
|-------|------|----------|
| supplier1@sppg.test | Supplier 1 | password |
| supplier2@sppg.test | Supplier 2 | password |
| supplier3@sppg.test | Supplier 3 | password |

### ⚪ Mitra (Legacy)
Mitra SPPG

| Email | Nama | Password |
|-------|------|----------|
| mitra@sppg.test | Mitra SPPG | password |
| mitra2@sppg.test | Mitra 2 | password |

### ⚪ SPPI (Legacy)
Staf SPPI

| Email | Nama | Password |
|-------|------|----------|
| sppi@sppg.test | Staf SPPI | password |
| sppi2@sppg.test | Staf SPPI 2 | password |

## 📊 Ringkasan

- **Total Akun**: 25 akun demo
- **Password**: `password` (untuk semua akun)
- **Format Email**: `{role}{number}@sppg.test`

## 🚀 Cara Menggunakan

1. Jalankan seeder:
   ```bash
   php artisan db:seed --class=UserSeeder
   ```

2. Login dengan salah satu akun di atas

3. Test semua fungsionalitas sesuai dengan role masing-masing

## ⚠️ Catatan

- Semua akun menggunakan password yang sama untuk kemudahan testing
- **JANGAN** gunakan akun ini di production
- Pastikan untuk mengubah password setelah deployment ke production
