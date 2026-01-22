# 📋 Panduan Lengkap Semua Jenis Akun di Sistem SPPG

## 🎯 Overview

Sistem SPPG memiliki **8 jenis role utama** dengan tugas dan akses yang berbeda-beda. Semua akun demo menggunakan password: **`password`**

---

## 👥 Daftar Lengkap Semua Role

### 1. 🔴 **Admin SPPG** (Operator)
**Deskripsi:** Operator - Mengelola operasional harian, master data, dan konfigurasi

**Akun Demo:**
- `admin-sppg1@sppg.test` - Admin SPPG 1
- `admin-sppg2@sppg.test` - Admin SPPG 2
- `admin-sppg3@sppg.test` - Admin SPPG 3

**Tugas & Tanggung Jawab:**
- ✅ **Operasional Harian**: Mengelola seluruh operasional sistem sehari-hari
- ✅ **Master Data**: Mengelola bahan baku, supplier, instansi, penerima manfaat
- ✅ **Setup & Konfigurasi**: Setup menu plan, generate shopping list, konfigurasi sistem
- ✅ **User Management**: Membuat dan mengelola user dalam SPPG mereka
- ✅ **Input Data**: Input pembelian, invoice, stok, dll
- ✅ **Monitoring Operasional**: Monitor semua aktivitas harian

**Akses:**
- ✅ Full access ke semua fitur operasional
- ✅ Bisa create, update, delete data
- ✅ Bisa manage users dalam SPPG mereka
- ✅ Bisa setup dan konfigurasi

**Dashboard:** `/admin-dashboard`

**Menu Navigation:**
- Beranda (Admin Dashboard)
- Master Data
- Operasional
- Manajemen
- Laporan

---

### 2. 🟣 **Pimpinan** (Supervisor)
**Deskripsi:** Supervisor - Monitoring, approval transaksi besar, evaluasi & laporan

**Akun Demo:**
- `pimpinan1@sppg.test` - Pimpinan 1
- `pimpinan2@sppg.test` - Pimpinan 2

**Tugas & Tanggung Jawab:**
- ✅ **Monitoring & Oversight**: Melihat overview seluruh sistem (read-only)
- ✅ **Approval**: Menyetujui/menolak transaksi besar (invoice, pembayaran besar)
- ✅ **Evaluasi**: Review laporan, analisis performa, evaluasi efisiensi
- ✅ **Pengawasan**: Monitor apakah operasional berjalan sesuai SOP
- ✅ **Decision Making**: Membuat keputusan strategis berdasarkan data

**Akses:**
- ✅ Read-only untuk sebagian besar data
- ✅ Approval untuk transaksi besar
- ✅ Full access ke laporan dan evaluasi
- ❌ Tidak bisa create/update/delete data operasional
- ❌ Tidak bisa manage users

**Dashboard:** `/pimpinan-dashboard`

**Menu Navigation:**
- Beranda (Pimpinan Dashboard)
- Approval
- Laporan
- Evaluasi
- Invoice (monitor)

---

### 3. 🟡 **Petugas Dapur**
**Deskripsi:** Input stok, pemakaian bahan, penerimaan barang

**Akun Demo:**
- `petugas-dapur1@sppg.test` - Petugas Dapur 1
- `petugas-dapur2@sppg.test` - Petugas Dapur 2
- `petugas-dapur3@sppg.test` - Petugas Dapur 3
- `petugas-dapur4@sppg.test` - Petugas Dapur 4
- `petugas-dapur5@sppg.test` - Petugas Dapur 5

**Tugas & Tanggung Jawab:**
- ✅ **Input Stok**: Update stok masuk dan keluar
- ✅ **Penerimaan Barang**: Input penerimaan barang dari supplier
- ✅ **Daily Cooking**: Input record masak harian
- ✅ **Break/Loss**: Input break & loss record
- ✅ **Monitor Stok**: Lihat status stok bahan baku

**Akses:**
- ✅ Input stok (masuk/keluar)
- ✅ Input daily cooking records
- ✅ Input break/loss records
- ✅ Input penerimaan barang
- ✅ Monitor stok
- ❌ Tidak bisa manage master data
- ❌ Tidak bisa approve transaksi

**Dashboard:** `/petugas-dapur-dashboard`

**Menu Navigation:**
- Beranda (Petugas Dapur Dashboard)
- Stok
- Masak (Daily Cooking)
- Break/Loss
- Penerimaan (Purchases)

---

### 4. 🟢 **Ahli Gizi**
**Deskripsi:** Menentukan standar gizi & validasi menu

**Akun Demo:**
- `ahli-gizi1@sppg.test` - Ahli Gizi 1
- `ahli-gizi2@sppg.test` - Ahli Gizi 2
- `ahli-gizi3@sppg.test` - Ahli Gizi 3

**Tugas & Tanggung Jawab:**
- ✅ **Standar Gizi**: Menentukan standar gizi untuk berbagai kategori penerima manfaat
- ✅ **Validasi Menu**: Validasi menu plan apakah sudah memenuhi standar gizi
- ✅ **Analisis Gizi**: Analisis kandungan gizi dari menu yang direncanakan
- ✅ **Penerima Manfaat**: Kelola data penerima manfaat dan kategorinya
- ✅ **Laporan Gizi**: Generate laporan analisis gizi

**Akses:**
- ✅ Manage nutrition standards
- ✅ Validasi menu plan
- ✅ Analisis gizi
- ✅ Manage beneficiaries
- ✅ Laporan gizi
- ❌ Tidak bisa manage operasional (purchase, invoice, dll)

**Dashboard:** `/nutritionist-dashboard`

**Menu Navigation:**
- Beranda (Nutritionist Dashboard)
- Gizi (Nutrition Standards)
- Penerima (Beneficiaries)
- Menu
- Laporan

---

### 5. 🔵 **Bagian Keuangan**
**Deskripsi:** Verifikasi invoice, pembayaran, laporan keuangan

**Akun Demo:**
- `keuangan1@sppg.test` - Bagian Keuangan 1
- `keuangan2@sppg.test` - Bagian Keuangan 2
- `keuangan3@sppg.test` - Bagian Keuangan 3

**Tugas & Tanggung Jawab:**
- ✅ **Verifikasi Invoice**: Verifikasi invoice dari supplier
- ✅ **Pembayaran**: Mark invoice as paid, proses pembayaran
- ✅ **Neraca Harian**: Monitor daily balance
- ✅ **Laporan Keuangan**: Generate laporan cash flow, laporan keuangan
- ✅ **Approval**: Approve pembayaran besar (jika diperlukan)

**Akses:**
- ✅ Verifikasi dan approve invoice
- ✅ Mark invoice as paid
- ✅ Monitor daily balance
- ✅ Generate laporan keuangan
- ✅ Approve pembayaran besar
- ❌ Tidak bisa manage master data
- ❌ Tidak bisa input purchase

**Dashboard:** `/keuangan-dashboard`

**Menu Navigation:**
- Beranda (Keuangan Dashboard)
- Invoice
- Neraca (Daily Balance)
- Laporan
- Approval

---

### 6. 🟠 **Supplier**
**Deskripsi:** Mengirim invoice & data pengiriman

**Akun Demo:**
- `supplier1@sppg.test` - Supplier 1
- `supplier2@sppg.test` - Supplier 2
- `supplier3@sppg.test` - Supplier 3

**Tugas & Tanggung Jawab:**
- ✅ **Lihat PO**: Melihat Purchase Order yang dikirim ke mereka
- ✅ **Konfirmasi PO**: Confirm atau reject PO
- ✅ **Response Price Query**: Merespons query harga dari SPPG
- ✅ **Update Invoice**: Update status invoice yang sudah dikirim
- ✅ **Monitor Invoice**: Monitor invoice yang sudah dikirim

**Akses:**
- ✅ Lihat PO yang dikirim ke mereka
- ✅ Confirm/reject PO
- ✅ Response price queries
- ✅ Lihat invoice mereka
- ❌ Tidak bisa akses data SPPG lainnya
- ❌ Tidak bisa manage master data SPPG

**Dashboard:** `/supplier-dashboard`

**Menu Navigation:**
- Beranda (Supplier Dashboard)
- PO (Purchase Orders)
- Queries (Price Queries)
- Invoice

---

### 7. ⚪ **Mitra** (Legacy)
**Deskripsi:** Input pembelian, bayar invoice

**Akun Demo:**
- `mitra@sppg.test` - Mitra SPPG
- `mitra2@sppg.test` - Mitra 2

**Tugas & Tanggung Jawab:**
- ✅ **Input Pembelian**: Input pembelian dengan foto nota
- ✅ **Bayar Invoice**: Mark invoice as paid
- ✅ **Monitor Stok**: Lihat status stok
- ✅ **Lihat Evaluasi**: Lihat evaluasi performa

**Akses:**
- ✅ Input purchases
- ✅ Mark invoice as paid
- ✅ Monitor stocks
- ✅ Lihat evaluations
- ❌ Tidak bisa manage master data
- ❌ Tidak bisa manage users

**Dashboard:** `/mitra-dashboard`

**Menu Navigation:**
- Beranda (Mitra Dashboard)
- Belanja (Shopping Lists)
- Pembelian (Purchases)
- Invoice
- Stok
- Evaluasi

---

### 8. ⚪ **SPPI** (Legacy)
**Deskripsi:** Staf SPPI

**Akun Demo:**
- `sppi@sppg.test` - Staf SPPI
- `sppi2@sppg.test` - Staf SPPI 2

**Tugas & Tanggung Jawab:**
- ✅ **Generate Billing**: Generate billing untuk instansi
- ✅ **Input Daily Cooking**: Input daily cooking records
- ✅ **Input Break/Loss**: Input break/loss records
- ✅ **Monitor Invoice**: Monitor invoice status

**Akses:**
- ✅ Generate billings
- ✅ Input daily cooking records
- ✅ Input break/loss records
- ✅ Monitor invoices
- ❌ Tidak bisa manage master data
- ❌ Tidak bisa manage users

**Dashboard:** `/sppi-dashboard`

**Menu Navigation:**
- Beranda (SPPI Dashboard)
- Cooking (Daily Cooking)
- Pembelian (Purchases)
- Invoice
- Evaluasi

---

### 9. 🔴 **Admin** (Legacy)
**Deskripsi:** Administrator sistem (Legacy - maps to Admin SPPG)

**Akun Demo:**
- `admin@sppg.test` - Administrator
- `admin2@sppg.test` - Admin 2

**Catatan:** Role ini adalah legacy dan akan di-map ke Admin SPPG. Fungsionalitas sama dengan Admin SPPG.

---

## 📊 Ringkasan Perbandingan Role

| Role | Fokus | Akses Data | User Management | Approval | Dashboard |
|------|-------|------------|-----------------|----------|-----------|
| **Admin SPPG** | Operasional | Full (CRUD) | ✅ Bisa | ❌ Tidak perlu | `/admin-dashboard` |
| **Pimpinan** | Monitoring | Read-only + Approval | ❌ Tidak bisa | ✅ Wajib | `/pimpinan-dashboard` |
| **Petugas Dapur** | Input Stok | Input stok & cooking | ❌ Tidak bisa | ❌ Tidak bisa | `/petugas-dapur-dashboard` |
| **Ahli Gizi** | Validasi Gizi | Manage gizi & menu | ❌ Tidak bisa | ❌ Tidak bisa | `/nutritionist-dashboard` |
| **Keuangan** | Keuangan | Verifikasi & bayar | ❌ Tidak bisa | ✅ Untuk pembayaran | `/keuangan-dashboard` |
| **Supplier** | External | PO & Invoice mereka | ❌ Tidak bisa | ✅ Confirm PO | `/supplier-dashboard` |
| **Mitra** | Input Pembelian | Input purchase | ❌ Tidak bisa | ❌ Tidak bisa | `/mitra-dashboard` |
| **SPPI** | Generate Billing | Generate billing | ❌ Tidak bisa | ❌ Tidak bisa | `/sppi-dashboard` |

---

## 🔐 Password Semua Akun

**Semua akun demo menggunakan password:** `password`

---

## 🎯 Alur Kerja Berdasarkan Role

### **Admin SPPG (Harian):**
1. Setup menu plan
2. Generate shopping list
3. Monitor pembelian
4. Manage users
5. Review laporan

### **Pimpinan (Mingguan/Bulanan):**
1. Review dashboard overview
2. Approve transaksi besar
3. Review laporan bulanan
4. Evaluasi performa
5. Buat keputusan strategis

### **Petugas Dapur (Harian):**
1. Input penerimaan barang
2. Update stok keluar (pemakaian)
3. Input daily cooking records
4. Input break/loss jika ada

### **Ahli Gizi (Mingguan):**
1. Review dan validasi menu plan
2. Analisis kandungan gizi
3. Update standar gizi jika perlu
4. Review laporan gizi

### **Keuangan (Harian):**
1. Verifikasi invoice
2. Mark invoice as paid
3. Monitor daily balance
4. Generate laporan keuangan

### **Supplier (On-demand):**
1. Lihat PO baru
2. Confirm/reject PO
3. Response price queries
4. Update invoice status

---

## 📝 Catatan Penting

1. **Legacy Roles**: Mitra dan SPPI adalah role legacy yang mungkin akan di-deprecate di masa depan
2. **Admin vs Admin SPPG**: Admin (legacy) akan di-map ke Admin SPPG
3. **Super Admin**: Tidak ada di halaman login karena hanya untuk platform management (bukan operasional SPPG)
4. **Password**: Semua akun demo menggunakan password `password` untuk kemudahan testing

---

**Total: 25 akun demo tersedia untuk testing semua fungsionalitas sistem!** 🎉
