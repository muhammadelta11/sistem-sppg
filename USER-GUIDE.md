# Panduan Penggunaan Sistem SPPG

## Alur Penggunaan Sistem

### 1. Login
1. Buka aplikasi di browser
2. Masukkan email dan password
3. Klik "Masuk"
4. Sistem akan redirect ke Dashboard

### 2. Dashboard
- Melihat ringkasan: Saldo, Pending Invoice, Shopping List, Stok Rendah
- Quick Actions untuk akses cepat ke fitur utama
- Recent Activities

### 3. Daftar Belanja (Shopping Lists)
- Lihat kebutuhan belanja per H-1, H-2, H-3, H-7
- Generate shopping list otomatis dari menu plan
- Filter berdasarkan days ahead

### 4. Pembelian (Purchases)
- Tambah pembelian baru dengan form modal
- Upload foto nota belanja
- Input multiple items
- Sistem otomatis generate invoice

### 5. Stok
- Lihat semua bahan baku dengan stok saat ini
- Search bahan baku
- Warning untuk stok rendah
- Tambah stok yayasan

### 6. Invoice
- Lihat semua invoice dari supplier
- Filter berdasarkan status (draft, sent, paid, overdue)
- Mark invoice as paid
- Notifikasi jatuh tempo

### 7. Evaluasi
- **Tab Sisa Porsi**: Lihat kelebihan hasil masak dengan chart
- **Tab Efisiensi Bahan**: Ranking bahan baku paling efisien dengan chart
- **Tab Break & Loss**: Data break & loss harian/mingguan/bulanan dengan chart

### 8. Neraca Keuangan
- Real-time balance
- Pending transactions
- Daily history

### 9. Supplier
- List semua supplier
- Tambah supplier baru (otomatis kontak supplier)
- Detail supplier dengan kontak

## Role Pengguna

### 1. Admin
**Akses:**
- Semua fitur
- Manajemen user
- Konfigurasi sistem

**Tugas:**
- Setup menu plan
- Generate shopping list
- Monitor semua aktivitas
- Generate laporan

### 2. Mitra
**Akses:**
- Dashboard
- Shopping Lists
- Purchases (tambah pembelian)
- Stocks
- Invoices (lihat & bayar)
- Evaluasi
- Daily Balance

**Tugas:**
- Input pembelian dengan foto nota
- Bayar invoice
- Monitor stok
- Lihat evaluasi

### 3. SPPI
**Akses:**
- Dashboard
- Shopping Lists
- Purchases
- Stocks
- Invoices
- Evaluasi
- Daily Balance
- Generate Billings

**Tugas:**
- Generate billing untuk instansi
- Monitor invoice
- Input daily cooking records
- Input break/loss records

### 4. Supplier
**Akses:**
- Dashboard (terbatas)
- Lihat PO yang dikirim ke mereka
- Update harga dan stok

**Tugas:**
- Response price queries
- Update ketersediaan stok

## Cara Login

### Setup Awal
1. **Migrate Database:**
```bash
php artisan migrate
```

2. **Seed Roles & Users:**
```bash
php artisan db:seed
```

Ini akan membuat:
- 4 Role: Admin, Mitra, SPPI, Supplier
- 4 User demo dengan password: `password`

### Akun Demo

| Role | Email | Password | Akses |
|------|-------|----------|-------|
| Admin | admin@sppg.test | password | Full Access |
| Mitra | mitra@sppg.test | password | Mitra Access |
| SPPI | sppi@sppg.test | password | SPPI Access |
| Supplier | supplier@sppg.test | password | Supplier Access |

### Login Steps
1. Buka aplikasi: `http://sistem-sppg-mbg.test`
2. Akan redirect ke `/login` jika belum login
3. Masukkan email dan password
4. Klik "Masuk"
5. Akan redirect ke Dashboard

## Alur Kerja Harian

### Pagi (06:00 - 10:00)
1. **06:00** - Sistem generate shopping list untuk 7 hari ke depan
2. **07:00** - Reset shopping list yang belum dibeli
3. **08:00** - Generate PO harian
4. **09:00** - Kontak supplier untuk cek harga & stok
5. **10:00** - Cek invoice yang jatuh tempo

### Siang
- Mitra: Input pembelian dengan foto nota
- Sistem: Auto generate invoice dari purchase
- SPPI: Input daily cooking records

### Sore
- SPPI: Input break/loss jika ada
- Review stok dan kebutuhan besok

### Malam (23:00)
- Sistem: Calculate daily balance

### Akhir Bulan (28)
- Sistem: Generate billing untuk semua instansi

## Testing Fungsional

### 1. Test Shopping List
1. Login sebagai Admin
2. Buat Menu Plan (via API atau langsung di DB)
3. Generate Shopping List
4. Lihat di halaman Shopping Lists

### 2. Test Purchase
1. Login sebagai Mitra
2. Klik "Tambah" di halaman Purchases
3. Isi form:
   - Pilih Supplier
   - Tanggal pembelian
   - Upload foto nota (optional)
   - Tambah items (bahan baku, quantity, harga)
4. Klik "Simpan"
5. Sistem otomatis:
   - Update stok
   - Generate invoice
   - Mark shopping list sebagai purchased

### 3. Test Invoice
1. Setelah purchase dibuat, invoice otomatis terbuat
2. Lihat di halaman Invoices
3. Invoice akan menampilkan:
   - Selisih harga dengan pembelian terakhir
   - Selisih jumlah pemakaian
4. Mark as paid ketika sudah dibayar

### 4. Test Evaluasi
1. Input beberapa daily cooking records
2. Input break/loss records
3. Lihat di halaman Evaluasi:
   - Chart sisa porsi
   - Chart efisiensi bahan
   - Chart break/loss

### 5. Test Daily Balance
1. Setelah ada purchases dan billings
2. Lihat di halaman Daily Balance
3. Real-time balance akan ter-update

## Data Sample untuk Testing

### 1. Create Raw Materials
```sql
INSERT INTO raw_materials (name, code, unit, min_stock, current_stock) VALUES
('Beras', 'BR001', 'kg', 50, 100),
('Minyak Goreng', 'MG001', 'liter', 20, 30),
('Kecap', 'KC001', 'botol', 10, 15);
```

### 2. Create Menu & Menu Items
Bisa dibuat via API atau langsung di database.

### 3. Create Supplier
Bisa dibuat via UI di halaman Suppliers.

## Checklist Testing

- [ ] Login dengan berbagai role
- [ ] Generate shopping list
- [ ] Create purchase dengan foto nota
- [ ] Generate invoice otomatis
- [ ] Update stok otomatis
- [ ] Input daily cooking record
- [ ] Input break/loss record
- [ ] Lihat evaluasi dengan charts
- [ ] Lihat daily balance real-time
- [ ] Generate billing

## Troubleshooting

### Tidak bisa login
- Pastikan user sudah di-seed: `php artisan db:seed`
- Check email dan password sesuai akun demo
- Check Laravel log untuk error

### Redirect loop
- Clear browser cache
- Check session driver di `.env`
- Pastikan `SESSION_DRIVER=database` atau `file`

### API 401 Unauthorized
- Pastikan sudah login
- Check session cookie
- Try logout dan login lagi

## Next Steps Setelah Testing

1. ✅ Setup authentication
2. ✅ Test semua fitur
3. ⏳ Add sample data
4. ⏳ Test scheduled tasks
5. ⏳ Setup production environment
