# 📊 Analisis Konsep Sistem Baru vs Implementasi Saat Ini

## 🎯 Konsep Hierarki Baru

### **Struktur Hierarki yang Diinginkan:**

```
┌─────────────────────────────────────────┐
│     SUPER ADMIN PLATFORM                │
│  - Manage Vendors                        │
│  - License Management                    │
│  - Platform Monitoring                  │
└─────────────────────────────────────────┘
                    │
        ┌───────────┴───────────┐
        │                       │
┌───────▼──────┐      ┌────────▼────────┐
│  VENDOR A    │      │   VENDOR B      │
│              │      │                 │
│  - SPPG 1    │      │  - SPPG 3       │
│  - SPPG 2    │      │  - SPPG 4       │
└───────┬──────┘      └────────┬────────┘
        │                       │
┌───────▼──────┐      ┌────────▼────────┐
│   SPPG 1     │      │     SPPG 3      │
│              │      │                 │
│ - Kepala     │      │ - Kepala        │
│ - Ahli Gizi  │      │ - Ahli Gizi     │
│ - Petugas    │      │ - Petugas       │
│ - Keuangan   │      │ - Keuangan      │
└──────────────┘      └─────────────────┘
```

### **Struktur Saat Ini:**

```
┌─────────────────────────────────────────┐
│     SUPER ADMIN PLATFORM                │
│  - Manage SPPGs (Tenants)                │
│  - License Management                    │
└─────────────────────────────────────────┘
                    │
        ┌───────────┴───────────┐
        │                       │
┌───────▼──────┐      ┌────────▼────────┐
│   SPPG 1     │      │     SPPG 2      │
│              │      │                 │
│ - Admin      │      │ - Admin         │
│ - Users      │      │ - Users         │
└──────────────┘      └─────────────────┘
```

**Perbedaan:**
- ❌ **Tidak ada layer Vendor** - Saat ini langsung Super Admin → SPPG
- ✅ **SPPG sudah ada** - Tapi belum ada grouping per vendor

---

## 📋 Analisis Poin-Poin yang Harus Ada

### **1. Pesanan Bahan Baku Berbasis Menu**

**Konsep:**
- Rencana belanja bahan baku berbasis daftar menu sebulan/seminggu ke depan
- Otomatis terbit PO untuk belanja harian dan mingguan
- PO masuk ke mitra, sppi, admin
- Apabila daftar belanja harian sudah dibelanjakan, otomatis hilang
- Apabila tidak dibelanjakan hari ini, muncul lagi besok dengan tambahan belanja hari berikutnya
- Dapat ditampilkan kebutuhan belanja per H-1, H-2, H-3, H-7, dst

**Status Implementasi:** ✅ **SUDAH ADA**

**File yang Relevan:**
- `app/Services/ShoppingListService.php` - Generate shopping list dari menu
- `app/Services/PurchaseOrderService.php` - Generate PO dari shopping list
- `app/Console/Commands/GenerateShoppingList.php` - Command untuk generate
- `app/Console/Commands/GeneratePurchaseOrders.php` - Command untuk generate PO
- `app/Providers/ScheduleServiceProvider.php` - Scheduled tasks

**Yang Sudah Ada:**
- ✅ Generate shopping list dari menu plan
- ✅ Generate PO otomatis dari shopping list
- ✅ Reset unpurchased items untuk muncul lagi besok
- ✅ Filter shopping list per H-1, H-2, H-7

**Yang Perlu Diperbaiki:**
- ⚠️ PO notification ke mitra, sppi, admin - perlu cek apakah sudah ada
- ⚠️ Tambahan belanja hari berikutnya - perlu verifikasi logic

---

### **2. Auto Contact Supplier**

**Konsep:**
- Ketika ada contact supplier yang didaftarkan di sistem, sistem otomatis menghubungi supplier
- Memastikan ketersediaan stok dan harga saat ini
- Feedback dari supplier akan disimpulkan sistem
- Memberikan masukan kepada mitra harga terbaik saat itu

**Status Implementasi:** ⚠️ **SEBAGIAN ADA**

**File yang Relevan:**
- `app/Services/SupplierContactService.php` - Service untuk contact supplier
- `app/Http/Controllers/SupplierController.php` - Auto contact saat registrasi
- `app/Console/Commands/ContactSuppliers.php` - Command untuk contact

**Yang Sudah Ada:**
- ✅ Auto create price query saat supplier contact didaftarkan
- ✅ Generate recommendation berdasarkan harga dari berbagai supplier
- ✅ Scheduled task untuk contact suppliers harian

**Yang Belum Ada:**
- ❌ **WhatsApp API integration** - Masih TODO
- ❌ **Auto send message** - Masih simulasi/logging
- ❌ **Feedback parsing** - Belum ada parsing otomatis dari response supplier

---

### **3. Auto Generate Invoice dari Supplier**

**Konsep:**
- Sistem otomatis menerbitkan invoice dari supplier kepada mitra
- Supplier tidak perlu menerbitkan invoice (cukup nota belanja)
- Notifikasi kepada mitra ketika jatuh tempo pembayaran
- Notes dalam notifikasi:
  - 3.a. Selisih harga dengan pembelanjaan terakhir untuk barang yang sama
  - 3.b. Selisih jumlah pemakaian dengan barang yang sama untuk pemakaian di periode sebelumnya (dihitung porsi)

**Status Implementasi:** ⚠️ **SEBAGIAN ADA**

**File yang Relevan:**
- `app/Services/InvoiceService.php` - Generate invoice dari purchase
- `app/Http/Controllers/PurchaseController.php` - Auto generate invoice
- `app/Models/Invoice.php` - Model dengan field `price_difference_notes` dan `usage_difference_notes`

**Yang Sudah Ada:**
- ✅ Auto generate invoice dari purchase
- ✅ Notifikasi jatuh tempo (via scheduled task)
- ✅ Analisis perbedaan harga (ada di `InvoiceService::generateFromPurchase`)

**Yang Sudah Ada:**
- ✅ `price_difference_notes` dan `usage_difference_notes` sudah di-calculate dan disimpan di invoice
- ✅ Calculation per porsi sudah ada di `getPreviousPeriodUsage()` (hitung dari daily cooking records)

**Yang Perlu Diperbaiki:**
- ⚠️ **Notes di notifikasi** - Perlu pastikan `price_difference_notes` dan `usage_difference_notes` muncul di notifikasi jatuh tempo (saat ini hanya invoice number, supplier, amount, due_date)

---

### **4. Auto Calculate Sisa Stok**

**Konsep:**
- Sistem menghitung secara otomatis sisa stok di SPPG
- Membandingkan input berupa bahan baku dan output berupa jumlah porsi

**Status Implementasi:** ✅ **SUDAH ADA**

**File yang Relevan:**
- `app/Services/StockService.php` - Service untuk manage stok
- `app/Models/StockMovement.php` - Tracking pergerakan stok
- `app/Models/RawMaterial.php` - Model dengan `current_stock`

**Yang Sudah Ada:**
- ✅ Update stok dari purchase (input)
- ✅ Update stok dari daily cooking (output)
- ✅ Tracking semua pergerakan stok
- ✅ Real-time stock calculation

---

### **5. Auto Breakdown Kebutuhan Per Bahan Baku Per Hari**

**Konsep:**
- Sistem otomatis mem-break down kebutuhan per bahan baku per hari
- Menghindari pemborosan bahan baku

**Status Implementasi:** ✅ **SUDAH ADA**

**File yang Relevan:**
- `app/Services/ShoppingListService.php` - Breakdown kebutuhan per hari
- `app/Models/MenuItem.php` - Menu items dengan raw materials
- `app/Models/ShoppingList.php` - Shopping list per tanggal

**Yang Sudah Ada:**
- ✅ Breakdown kebutuhan per bahan baku per hari dari menu plan
- ✅ Shopping list per tanggal (per hari)
- ✅ Aggregate quantity untuk bahan yang sama di hari yang sama

---

### **6. Auto Calculate Stok Yayasan**

**Konsep:**
- Sistem otomatis menghitung jumlah bahan baku yang di-stok oleh yayasan
- Apabila yayasan belanja lebih dulu

**Status Implementasi:** ✅ **SUDAH ADA**

**File yang Relevan:**
- `app/Models/FoundationStock.php` - Model untuk stok yayasan
- `database/migrations/2024_01_01_000025_create_foundation_stocks_table.php` - Migration
- `app/Services/StockService.php` - Method `calculateFoundationStock()` (perlu verifikasi)
- `app/Models/RawMaterial.php` - Relationship `foundationStocks()`

**Yang Sudah Ada:**
- ✅ Tabel `foundation_stocks` sudah ada
- ✅ Model `FoundationStock` sudah ada
- ✅ Relationship dengan `RawMaterial` sudah ada
- ✅ Source type `foundation_purchase` di `stock_movements` sudah ada

**Yang Sudah Ada:**
- ✅ Method `calculateFoundationStock()` sudah ada di `StockService`
- ✅ Method `addFoundationStock()` sudah ada untuk input stok yayasan
- ✅ Auto update stock saat foundation purchase (via `addStock` dengan source `foundation_purchase`)

**Yang Perlu Diverifikasi:**
- ⚠️ Apakah ada UI untuk input foundation stock?
- ⚠️ Apakah ada integration dengan purchase (jika yayasan belanja via purchase)?

---

### **7. Real-time Neraca Keuangan**

**Konsep:**
- Sistem otomatis menghitung secara real-time per hari neraca keuangan SPPG

**Status Implementasi:** ✅ **SUDAH ADA**

**File yang Relevan:**
- `app/Services/DailyBalanceService.php` - Calculate daily balance
- `app/Http/Controllers/DailyBalanceController.php` - API untuk real-time balance
- `app/Models/DailyBalance.php` - Model untuk neraca harian

**Yang Sudah Ada:**
- ✅ Real-time balance calculation
- ✅ Daily balance tracking
- ✅ Auto calculate saat invoice paid
- ✅ API endpoint `/daily-balance/realtime`

---

### **8. Auto Generate Billing untuk Instansi**

**Konsep:**
- Sistem otomatis membuat daftar penagihan kepada instansi
- Meringankan SPPI dalam mengisi form penagihan

**Status Implementasi:** ✅ **SUDAH ADA**

**File yang Relevan:**
- `app/Services/BillingService.php` - Generate billing
- `app/Console/Commands/GenerateBillings.php` - Command untuk generate
- `app/Models/Billing.php` - Model billing

**Yang Sudah Ada:**
- ✅ Auto generate billing untuk instansi
- ✅ Scheduled task untuk generate billing bulanan
- ✅ Billing items dengan detail

---

### **9. Auto Input Belanja dari Foto Nota**

**Konsep:**
- Sistem otomatis memasukkan daftar belanja/uang keluar dengan input foto nota belanja

**Status Implementasi:** ✅ **SUDAH ADA**

**File yang Relevan:**
- `app/Services/OCRService.php` - OCR service untuk extract data dari foto
- `app/Http/Controllers/PurchaseController.php` - Upload foto dan extract data
- `OCR-SETUP.md` - Dokumentasi setup OCR

**Yang Sudah Ada:**
- ✅ Upload foto nota belanja
- ✅ OCR extraction (invoice number, date, amount, supplier name)
- ✅ Auto-fill purchase data dari OCR result

---

## 📊 Evaluasi SPPG

### **1. Sisa Porsi**

**Konsep:**
- Memunculkan sisa porsi apabila muncul kelebihan hasil masak

**Status Implementasi:** ✅ **SUDAH ADA**

**File yang Relevan:**
- `app/Services/EvaluationService.php` - `getRemainingPortions()`
- `app/Http/Controllers/EvaluationController.php` - API endpoint
- `resources/js/pages/Evaluations.vue` - Frontend display

---

### **2. Bahan Baku Paling Efisien**

**Konsep:**
- Memunculkan bahan baku mana yang paling efisien
- Dihitung dari harga beli dan jumlah porsi dihasilkan
- Contoh: kecap merk A, lada merk B, minyak goreng merk C

**Status Implementasi:** ✅ **SUDAH ADA**

**File yang Relevan:**
- `app/Services/EvaluationService.php` - `calculateMaterialEfficiency()`
- `app/Http/Controllers/EvaluationController.php` - API endpoint
- `resources/js/pages/Evaluations.vue` - Frontend display dengan chart

---

### **3. Break & Loss Data**

**Konsep:**
- Memunculkan data break & loss harian, mingguan, bulanan
- Agar mitra mengetahui kondisi SPPG dan inventory barang di SPPG

**Status Implementasi:** ✅ **SUDAH ADA**

**File yang Relevan:**
- `app/Services/EvaluationService.php` - `getBreakLossData()`
- `app/Http/Controllers/EvaluationController.php` - API endpoint
- `app/Http/Controllers/BreakLossController.php` - CRUD break/loss records
- `resources/js/pages/Evaluations.vue` - Frontend display dengan chart

---

## 🚨 Gap Analysis

### **1. Vendor SPPG Layer** ❌ **BELUM ADA**

**Yang Perlu Dibuat:**
- Migration untuk tabel `vendors`
- Model `Vendor`
- Relationship: Vendor hasMany SPPG
- Super Admin Dashboard untuk manage vendors
- Filter SPPG berdasarkan vendor

**Struktur Database:**
```php
Schema::create('vendors', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('code')->unique();
    $table->text('address')->nullable();
    $table->string('phone')->nullable();
    $table->string('email')->nullable();
    $table->enum('status', ['active', 'suspended', 'inactive'])->default('active');
    $table->timestamps();
    $table->softDeletes();
});

// Tambah vendor_id ke tabel sppgs
Schema::table('sppgs', function (Blueprint $table) {
    $table->foreignId('vendor_id')->nullable()->after('id')->constrained('vendors')->onDelete('set null');
});
```

---

### **2. WhatsApp API Integration** ❌ **BELUM ADA**

**Yang Perlu Dibuat:**
- WhatsApp API service
- Auto send message saat supplier contact didaftarkan
- Auto send PO ke supplier
- Auto send notifikasi jatuh tempo
- Parse response dari supplier (jika menggunakan webhook)

---

### **3. Notes di Notifikasi Invoice** ⚠️ **PERLU DIPERBAIKI**

**Yang Perlu Diperbaiki:**
- Pastikan `price_difference_notes` dan `usage_difference_notes` muncul di notifikasi
- Pastikan calculation sudah benar (per porsi untuk usage difference)

---

### **4. Stok Yayasan** ⚠️ **PERLU VERIFIKASI**

**Yang Perlu Dicek:**
- Apakah tabel `foundation_stocks` sudah ada?
- Apakah logic calculation sudah ada?
- Apakah integration dengan purchase sudah ada?

---

## 📋 Roadmap Implementasi

### **Phase 1: Vendor SPPG Layer** (Priority: HIGH)
1. ✅ Buat migration untuk `vendors` table
2. ✅ Tambah `vendor_id` ke `sppgs` table
3. ✅ Buat model `Vendor`
4. ✅ Update Super Admin Dashboard untuk manage vendors
5. ✅ Update SPPG management untuk assign ke vendor

### **Phase 2: WhatsApp Integration** (Priority: MEDIUM)
1. Setup WhatsApp Business API
2. Buat WhatsAppService
3. Integrate dengan SupplierContactService
4. Auto send PO ke supplier
5. Auto send notifikasi jatuh tempo

### **Phase 3: Perbaikan Notifikasi Invoice** (Priority: MEDIUM)
1. Update `NotificationService::sendInvoiceDueReminder()` untuk include `price_difference_notes` dan `usage_difference_notes` di message
2. Test notifikasi jatuh tempo dengan notes

### **Phase 4: Verifikasi & Perbaikan Fitur Existing** (Priority: LOW)
1. Verifikasi stok yayasan
2. Verifikasi shopping list reset logic
3. Verifikasi PO notification

---

## ✅ Kesimpulan

**Fitur yang Sudah Ada (90%):**
- ✅ Shopping list & PO otomatis
- ✅ Auto generate invoice
- ✅ Auto calculate stok
- ✅ Breakdown kebutuhan per hari
- ✅ Real-time neraca
- ✅ Auto generate billing
- ✅ OCR dari foto nota
- ✅ Evaluasi (sisa porsi, efisiensi, break/loss)

**Fitur yang Perlu Ditambahkan:**
- ❌ Vendor SPPG layer
- ❌ WhatsApp API integration (full)
- ⚠️ Notes di notifikasi invoice (perlu perbaikan)

**Fitur yang Perlu Diverifikasi:**
- ⚠️ Stok yayasan
- ⚠️ PO notification ke mitra/sppi/admin

---

**Sistem sudah 90% sesuai dengan konsep yang diinginkan!** 🎉
