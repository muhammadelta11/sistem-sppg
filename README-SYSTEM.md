# Sistem SPPG Management

Sistem manajemen untuk SPPG (Sistem Pengelolaan Pangan dan Gizi) yang terotomasi untuk menjaga cashflow, meminimalisir loss, dan memudahkan koordinasi.

## Fitur Utama

### 1. Otomasi Pesanan Bahan Baku
- Generate shopping list otomatis berdasarkan menu plan (harian/mingguan/bulanan)
- Generate Purchase Order (PO) otomatis dari shopping list
- Shopping list yang belum dibeli akan muncul lagi besok dengan tambahan kebutuhan hari berikutnya
- Dapat melihat kebutuhan belanja per H-1, H-7, dst

### 2. Otomasi Kontak Supplier
- Ketika supplier contact didaftarkan, sistem otomatis menghubungi supplier
- Cek ketersediaan stok dan harga saat ini
- Sistem memberikan rekomendasi harga terbaik berdasarkan feedback supplier

### 3. Invoice Otomatis
- Generate invoice otomatis dari purchase
- Notifikasi jatuh tempo pembayaran
- Analisis selisih harga dengan pembelian terakhir
- Analisis selisih jumlah pemakaian dengan periode sebelumnya (dihitung per porsi)

### 4. Perhitungan Stok Otomatis
- Hitung sisa stok dengan membandingkan input (bahan baku) dan output (jumlah porsi)
- Tracking semua pergerakan stok (in/out/adjustment)

### 5. Breakdown Kebutuhan Bahan Baku
- Breakdown kebutuhan per bahan baku per hari
- Menghindari pemborosan bahan baku

### 6. Stok Yayasan
- Hitung bahan baku yang di-stok oleh yayasan (jika yayasan belanja lebih dulu)

### 7. Neraca Keuangan Real-time
- Hitung neraca keuangan SPPG per hari secara real-time
- Tracking pemasukan dan pengeluaran

### 8. Daftar Penagihan Instansi
- Generate billing otomatis untuk instansi
- Memudahkan SPPI dalam mengisi form penagihan

### 9. Input Nota Belanja dengan Foto
- Upload foto nota belanja saat input purchase
- Otomatis generate invoice dari purchase

### 10. Evaluasi SPPG
- Menampilkan sisa porsi (kelebihan hasil masak)
- Menampilkan efisiensi bahan baku (dihitung dari harga beli dan jumlah porsi dihasilkan)
- Menampilkan data break & loss harian, mingguan, bulanan

## Struktur Database

### Tabel Utama
- `roles` - Role pengguna (mitra, sppi, admin, supplier)
- `users` - Pengguna sistem
- `suppliers` - Data supplier
- `supplier_contacts` - Kontak supplier
- `raw_materials` - Bahan baku
- `menus` - Rencana menu (harian/mingguan/bulanan)
- `menu_items` - Item menu per hari
- `menu_item_raw_materials` - Resep (bahan baku per menu item)
- `purchase_orders` - Purchase Order
- `po_items` - Item PO
- `purchases` - Pembelian
- `purchase_items` - Item pembelian
- `invoices` - Invoice dari supplier
- `invoice_items` - Item invoice
- `stock_movements` - Pergerakan stok
- `daily_cooking_records` - Record masak harian
- `break_loss_records` - Record break & loss
- `daily_balances` - Neraca harian
- `institutions` - Instansi
- `billings` - Penagihan ke instansi
- `billing_items` - Item penagihan
- `shopping_lists` - Daftar belanja
- `foundation_stocks` - Stok yayasan
- `supplier_price_queries` - Query harga ke supplier

## API Endpoints

### Shopping Lists
- `GET /api/shopping-lists` - Get shopping list
- `POST /api/shopping-lists/generate` - Generate shopping list

### Purchases
- `GET /api/purchases` - List purchases
- `POST /api/purchases` - Create purchase (dengan upload foto nota)
- `GET /api/purchases/{id}` - Get purchase detail

### Daily Cooking
- `GET /api/daily-cooking` - List cooking records
- `POST /api/daily-cooking` - Create cooking record

### Evaluations
- `GET /api/evaluations/remaining-portions` - Get remaining portions
- `GET /api/evaluations/material-efficiency` - Get material efficiency
- `GET /api/evaluations/break-loss` - Get break & loss data

### Daily Balance
- `GET /api/daily-balance/realtime` - Get real-time balance
- `GET /api/daily-balance` - Get balance for specific date

### Suppliers
- `GET /api/suppliers` - List suppliers
- `POST /api/suppliers` - Create supplier (otomatis kontak supplier)
- `GET /api/suppliers/{id}` - Get supplier detail

### Invoices
- `GET /api/invoices` - List invoices
- `GET /api/invoices/{id}` - Get invoice detail
- `POST /api/invoices/{id}/pay` - Mark invoice as paid

### Stocks
- `GET /api/stocks` - List raw materials with stock
- `GET /api/stocks/{id}` - Get stock detail
- `POST /api/stocks/foundation` - Add foundation stock

### Break Loss
- `GET /api/break-loss` - List break/loss records
- `POST /api/break-loss` - Create break/loss record

## Scheduled Commands

Sistem memiliki scheduled tasks yang berjalan otomatis:

1. **Generate Shopping List** - Setiap hari jam 06:00
   - Generate shopping list untuk 7 hari ke depan

2. **Reset Unpurchased Shopping List** - Setiap hari jam 07:00
   - Reset item yang belum dibeli untuk muncul lagi besok

3. **Generate Purchase Orders** - Setiap hari jam 08:00
   - Generate PO harian dari shopping list

4. **Contact Suppliers** - Setiap hari jam 09:00
   - Kontak supplier untuk cek harga dan stok

5. **Check Overdue Invoices** - Setiap hari jam 10:00
   - Cek dan update status invoice yang jatuh tempo

6. **Calculate Daily Balance** - Setiap hari jam 23:00
   - Hitung neraca harian

7. **Generate Billings** - Setiap akhir bulan (tanggal 28)
   - Generate billing untuk semua instansi

## Manual Commands

Anda juga bisa menjalankan commands secara manual:

```bash
# Generate shopping list
php artisan sppg:generate-shopping-list {days}

# Reset unpurchased shopping list
php artisan sppg:reset-unpurchased-shopping-list

# Generate purchase orders
php artisan sppg:generate-purchase-orders {type}

# Contact suppliers
php artisan sppg:contact-suppliers

# Check overdue invoices
php artisan sppg:check-overdue-invoices

# Calculate daily balance
php artisan sppg:calculate-daily-balance {date}

# Generate billings
php artisan sppg:generate-billings {start-date} {end-date}
```

## Setup

1. Install dependencies:
```bash
composer install
```

2. Setup environment:
```bash
cp .env.example .env
php artisan key:generate
```

3. Run migrations:
```bash
php artisan migrate
```

4. Setup queue worker (untuk scheduled tasks):
```bash
php artisan queue:work
```

5. Setup scheduler (tambahkan ke crontab):
```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

## Catatan Penting

- Sistem menggunakan Laravel Queue untuk scheduled tasks
- Pastikan queue worker berjalan untuk menjalankan scheduled tasks
- Foto nota belanja disimpan di `storage/app/public/purchase-notes`
- Pastikan storage link sudah dibuat: `php artisan storage:link`

## Pengembangan Selanjutnya

- Integrasi WhatsApp API untuk kontak supplier otomatis
- Dashboard untuk visualisasi data
- Export laporan ke Excel/PDF
- Notifikasi real-time menggunakan Laravel Broadcasting
- Mobile app untuk input data di lapangan
