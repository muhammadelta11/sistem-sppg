# Planning: Refactor Supplier menjadi Vendor

## Konsep Baru

### Vendor (sebelumnya Supplier)
- **Peran**: Pembeli yang membelanjakan kebutuhan SPPG
- **Tugas**:
  1. Membeli berdasarkan menu dari ahli gizi (harian/mingguan/bulanan)
  2. Membeli stok yang mau habis berdasarkan laporan operator dapur
  3. Membeli berdasarkan laporan sisa habis pakai dari operator dapur
- **Tidak terlibat**: Pedagang yang menjual ke SPPG (dihapus dari sistem)

### Kategori Shopping List
1. **Harian** (Fresh): Barang segar yang dibeli setiap hari
2. **Mingguan**: Barang yang dibeli setiap minggu
3. **Bulanan**: Barang yang dibeli setiap bulan

### Laporan Operator Dapur
1. **Laporan Stok Rendah**: Bahan baku yang stoknya sudah di bawah minimum
2. **Laporan Sisa Habis Pakai**: Bahan baku yang habis digunakan di hari itu

## Perubahan yang Diperlukan

### 1. Database & Model
- [ ] Rename table `suppliers` → `vendors`
- [ ] Rename model `Supplier` → `Vendor`
- [ ] Rename `supplier_id` → `vendor_id` di semua tabel terkait
- [ ] Update foreign keys dan relationships
- [ ] Tambah field `category` di `shopping_lists` (harian/mingguan/bulanan)
- [ ] Tambah field `is_fresh` di `raw_materials` (untuk kategori harian)
- [ ] Tambah model `DailyUsageReport` untuk laporan sisa habis pakai

### 2. Controller & Routes
- [ ] Rename `SupplierController` → `VendorController`
- [ ] Rename `SupplierDashboardController` → `VendorDashboardController`
- [ ] Update routes `/suppliers` → `/vendors`
- [ ] Update routes `/supplier` → `/vendor`
- [ ] Update middleware `role:supplier` → `role:vendor`

### 3. Shopping List Enhancement
- [ ] Tambah kategori: harian, mingguan, bulanan
- [ ] Generate shopping list berdasarkan:
  - Menu dari ahli gizi (dengan kategori)
  - Laporan stok rendah dari operator dapur
  - Laporan sisa habis pakai dari operator dapur
- [ ] Filter shopping list berdasarkan kategori di Vendor Dashboard

### 4. Vendor Dashboard
- [ ] Tampilkan shopping list berdasarkan kategori:
  - Harian (Fresh) - untuk hari ini
  - Mingguan - untuk minggu ini
  - Bulanan - untuk bulan ini
- [ ] Tampilkan shopping list berdasarkan sumber:
  - Dari Menu (Ahli Gizi)
  - Dari Laporan Stok Rendah (Operator Dapur)
  - Dari Laporan Sisa Habis Pakai (Operator Dapur)
- [ ] Invoice management untuk pembelian yang dilakukan

### 5. Petugas Dapur Dashboard
- [ ] Tambah fitur "Laporan Sisa Habis Pakai"
- [ ] Form untuk input bahan baku yang habis digunakan hari ini
- [ ] Otomatis generate shopping list untuk bahan yang habis

### 6. Frontend
- [ ] Rename semua referensi "Supplier" → "Vendor"
- [ ] Update `SupplierDashboard.vue` → `VendorDashboard.vue`
- [ ] Update `Suppliers.vue` → `Vendors.vue`
- [ ] Update role "supplier" → "vendor" di router dan navigation

### 7. Seeder & Migration
- [ ] Update seeder untuk menggunakan "vendor" bukan "supplier"
- [ ] Update role seeder: "supplier" → "vendor"
- [ ] Migration untuk rename table dan columns

## Urutan Implementasi

1. **Phase 1**: Database & Model (rename supplier → vendor)
2. **Phase 2**: Shopping List Enhancement (kategori harian/mingguan/bulanan)
3. **Phase 3**: Laporan Sisa Habis Pakai (operator dapur)
4. **Phase 4**: Vendor Dashboard (tampilkan shopping list berdasarkan kategori)
5. **Phase 5**: Frontend Update (rename semua referensi)

## Catatan Penting

- Invoice dari vendor adalah invoice **pembelian** yang dilakukan vendor, bukan invoice dari pedagang
- Vendor tidak perlu fitur "price query" karena tidak ada pedagang di sistem
- Vendor dashboard fokus pada shopping list dan invoice pembelian
