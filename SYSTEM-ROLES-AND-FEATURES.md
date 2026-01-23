# 📋 Sistem SPPG - Akses & Fitur Per Role

## 🎯 Overview Sistem

Sistem SPPG (Sistem Pengelolaan Pangan dan Gizi) adalah platform manajemen untuk mengelola operasional dapur, stok, menu, keuangan, dan distribusi makanan untuk penerima manfaat.

---

## 👥 Daftar Role & Akses

### 1. 🔴 **Super Admin** (Platform Level)
**Deskripsi**: Administrator platform yang mengelola semua Mitra dan SPPG

**Dashboard**: `SuperAdminDashboard.vue`

**Akses & Fitur**:
- ✅ **Dashboard Super Admin**
  - Overview semua Mitra dan SPPG
  - Statistik platform (total SPPG, total Mitra, total users)
  - License management (trial, active, suspended, expired)
  - Activity monitoring (30 hari terakhir)
  
- ✅ **Mitra Management**
  - Create, Read, Update, Delete Mitra
  - Assign SPPG ke Mitra
  - Monitor aktivitas Mitra
  
- ✅ **SPPG Management**
  - Create, Read, Update, Delete SPPG
  - Assign Admin SPPG ke SPPG
  - Monitor performa SPPG
  
- ✅ **User Management**
  - Create, Read, Update, Delete semua users
  - Assign role dan SPPG
  - Manage Super Admin accounts

**Routes**:
- `/super-admin` - Super Admin Dashboard
- `/mitra/*` - Mitra Management (CRUD)
- `/sppgs/*` - SPPG Management (CRUD)
- `/users/*` - User Management (CRUD)

**Middleware**: `is_super_admin = true`

---

### 2. 🟢 **Mitra** (Platform Level)
**Deskripsi**: Monitoring & oversight untuk semua SPPG milik Mitra (read-only)

**Dashboard**: `MitraDashboard.vue`

**Akses & Fitur**:
- ✅ **Dashboard Mitra**
  - Overview Statistics (Total SPPG, Total Beneficiaries, Total Users, Activity)
  - License Status (Trial, Suspended, Expired)
  - SPPG List (Read-Only) - lihat semua SPPG milik Mitra
  - Financial Summary (Revenue, Expenses, dengan date range filter)
  - Recent Activity (aktivitas terkini dari semua SPPG)
  
- ✅ **SPPG Management** (Read-Only)
  - Lihat daftar SPPG milik Mitra
  - Lihat detail SPPG (statistik, performa)
  - Monitor aktivitas SPPG
  
- ✅ **User Management untuk SPPG**
  - Lihat semua users di SPPG milik Mitra
  - Create users untuk SPPG (Admin SPPG, Pimpinan, Ahli Gizi, Petugas Dapur, Keuangan)
  - Update/Delete users di SPPG
  - Assign users ke SPPG tertentu
  
- ❌ **Tidak Bisa Akses**:
  - Operasional SPPG (Shopping Lists, Purchases, Invoices, Stocks)
  - Master Data SPPG (Raw Materials, Menus, Beneficiaries)
  - Approval & Financial transactions

**Routes**:
- `/mitra-dashboard` - Mitra Dashboard
- `/mitra/sppgs/*` - SPPG Management (Read-Only)
- `/mitra/sppgs/{sppg}/users/*` - User Management untuk SPPG

**Middleware**: `role:mitra`

**Bottom Navigation**: Hanya "Beranda" (Dashboard)

---

### 3. 🔵 **Admin SPPG** (`admin-sppg`)
**Deskripsi**: Master Controller - Mengelola seluruh sistem, master data, dan konfigurasi di level SPPG

**Dashboard**: `AdminDashboard.vue`

**Akses & Fitur**:
- ✅ **Dashboard Admin SPPG**
  - Overview Statistics (Raw Materials, Suppliers, Menus, Beneficiaries, Users, dll)
  - Quick Actions (Master Data, Operasional, Manajemen, Laporan & Analisis)
  - Recent Activities
  - Alerts & Warnings
  - Financial Summary
  
- ✅ **Master Data Management**
  - **Raw Materials** (Bahan Baku): CRUD
  - **Suppliers**: CRUD
  - **Menus**: CRUD (Menu Plan harian/mingguan/bulanan)
  - **Menu Items**: CRUD
  - **Institutions**: CRUD
  - **Beneficiaries**: CRUD
  - **Beneficiary Categories**: CRUD
  - **Users**: CRUD (untuk SPPG)
  
- ✅ **Operasional**
  - **Shopping Lists**: Generate & View (otomatis dari menu plan)
  - **Purchases**: CRUD (input pembelian dengan foto nota)
  - **Stocks**: View & Update stok
  - **Invoices**: View & Manage
  - **Daily Cooking Records**: View
  - **Break/Loss Records**: View
  
- ✅ **Keuangan**
  - **Daily Balance**: View & Set Opening Balance
  - **Invoices**: Mark as Paid
  - **Billing**: CRUD (generate billing untuk instansi)
  
- ✅ **Manajemen**
  - **Approvals**: Approve/Reject (invoice, purchase, procurement)
  - **Notifications**: View
  - **Nutrition**: View & Manage (standar gizi)
  
- ✅ **Laporan & Analisis**
  - **Reports**: Cash flow, cost per portion, analisis
  - **Evaluations**: Sisa porsi, efisiensi bahan, break & loss
  - **AI Engine**: Prediksi & rekomendasi
  
- ✅ **System Management**
  - Konfigurasi SPPG
  - System settings

**Routes**:
- `/admin-dashboard` - Admin Dashboard
- `/raw-materials/*` - Bahan Baku (CRUD)
- `/suppliers/*` - Supplier (CRUD)
- `/menus/*` - Menu Plan (CRUD)
- `/menu-items/*` - Menu Items (CRUD)
- `/institutions/*` - Instansi (CRUD)
- `/beneficiaries/*` - Penerima Manfaat (CRUD)
- `/beneficiary-categories/*` - Kategori Penerima (CRUD)
- `/shopping-lists/*` - Daftar Belanja (View & Generate)
- `/purchases/*` - Pembelian (CRUD)
- `/stocks/*` - Stok (View & Update)
- `/invoices/*` - Invoice (View & Manage)
- `/daily-cooking/*` - Record Masak (View)
- `/break-loss/*` - Break/Loss (View)
- `/daily-balance/*` - Neraca (View & Set Opening Balance)
- `/billing/*` - Billing (CRUD)
- `/approvals/*` - Approval (Approve/Reject)
- `/nutrition/*` - Gizi (View & Manage)
- `/reports/*` - Laporan (View)
- `/evaluations/*` - Evaluasi (View)
- `/users/*` - User Management (CRUD)
- `/system-management/*` - System Config

**Middleware**: `role:admin,admin-sppg`

---

### 4. 🟡 **Pimpinan** (`pimpinan`)
**Deskripsi**: Kepala SPPG - Monitoring, approval, evaluasi

**Dashboard**: `PimpinanDashboard.vue`

**Akses & Fitur**:
- ✅ **Dashboard Pimpinan**
  - Executive Summary (Saldo, Pending Approvals, Invoice Overdue, Total Users)
  - Financial Summary (Revenue, Expenses, Net Profit dengan trend vs periode sebelumnya)
  - Performance Metrics (Cost per Portion, Break & Loss, Utilization Rate, Cooking Records)
  - Recent Activities (Pending Approvals, Overdue Invoices, Large Purchases)
  - Alerts & Warnings (Overdue Invoices, High Priority Approvals, Low Stock, Negative Balance)
  
- ✅ **Approval Management**
  - View pending approvals
  - Approve/Reject (invoice, purchase, procurement)
  - High priority approvals (amount > 5M)
  
- ✅ **Financial Monitoring** (Read-Only)
  - View Daily Balance
  - View Invoices (semua status)
  - View Financial Reports
  - View Cash Flow
  
- ✅ **Performance Evaluation** (Read-Only)
  - View Evaluations (sisa porsi, efisiensi bahan, break & loss)
  - View Reports
  - View Performance Metrics
  
- ✅ **Monitoring** (Read-Only)
  - View Stocks
  - View Recent Activities
  - View Alerts

**Routes**:
- `/pimpinan-dashboard` - Pimpinan Dashboard
- `/pimpinan-dashboard/statistics` - Statistics
- `/pimpinan-dashboard/financial-summary` - Financial Summary
- `/pimpinan-dashboard/performance-metrics` - Performance Metrics
- `/pimpinan-dashboard/recent-activities` - Recent Activities
- `/pimpinan-dashboard/alerts` - Alerts
- `/approvals/*` - Approval (Approve/Reject)
- `/invoices/*` - Invoice (View)
- `/daily-balance/*` - Neraca (View)
- `/reports/*` - Laporan (View)
- `/evaluations/*` - Evaluasi (View)
- `/stocks/*` - Stok (View)

**Middleware**: `role:pimpinan`

---

### 5. 🟣 **Ahli Gizi** (`ahli-gizi`)
**Deskripsi**: Menentukan standar gizi & validasi menu

**Dashboard**: `NutritionistDashboard.vue`

**Akses & Fitur**:
- ✅ **Dashboard Ahli Gizi**
  - Overview Statistics (Standar Gizi Aktif, Menu Tervalidasi, Menu Pending, Analisis Hari Ini)
  - Pending Validations (menu yang perlu divalidasi dengan status compliance)
  - Recent Activities (Validasi menu, Analisis menu, Menu item baru)
  - Alerts (Urgent Validations, Non-Compliant Menus, Missing Standards)
  
- ✅ **Menu Management**
  - View Menu Plan
  - View Menu Items
  - Analyze menu compliance dengan standar gizi
  - Validate menu (approve/reject berdasarkan standar gizi)
  
- ✅ **Nutrition Standards**
  - View & Manage Nutrition Standards
  - Set standar gizi per kategori penerima manfaat
  - Set standar per meal type (sarapan, makan siang, makan malam)
  
- ✅ **Beneficiary Management** (Read-Only)
  - View Beneficiaries
  - View Beneficiary Categories
  - View Health Conditions
  
- ✅ **Menu Analysis**
  - Analyze menu nutrition compliance
  - View compliance details
  - View contraindications
  - Generate nutrition reports

**Routes**:
- `/nutritionist-dashboard` - Ahli Gizi Dashboard
- `/nutritionist-dashboard/statistics` - Statistics
- `/nutritionist-dashboard/pending-validations` - Pending Validations
- `/nutritionist-dashboard/recent-activities` - Recent Activities
- `/nutritionist-dashboard/alerts` - Alerts
- `/menus/*` - Menu Plan (View)
- `/menu-items/*` - Menu Items (View)
- `/nutrition/*` - Nutrition (View & Manage)
- `/nutrition/standards` - Nutrition Standards (CRUD)
- `/nutrition/analyses` - Menu Analyses (View & Validate)
- `/beneficiaries/*` - Penerima Manfaat (View)
- `/beneficiary-categories/*` - Kategori Penerima (CRUD)

**Middleware**: `role:ahli-gizi`

---

### 6. 🟠 **Petugas Dapur** (`petugas-dapur`)
**Deskripsi**: Operator Dapur - Input stok, pemakaian bahan, penerimaan barang

**Dashboard**: `PetugasDapurDashboard.vue`

**Akses & Fitur**:
- ✅ **Dashboard Petugas Dapur**
  - Today's Cooking (Total Records, Planned Portions, Actual Portions)
  - Stock Status (Total Materials, Low Stock, Out of Stock, Low Stock Items)
  - Break/Loss Summary (Today, This Week, Total Value)
  - Recent Stock Movements (10 pergerakan stok terbaru)
  - Recent Purchases (5 pembelian terbaru untuk receiving)
  - Quick Actions (Kelola Stok, Record Masak, Break/Loss, Penerimaan)
  
- ✅ **Stock Management**
  - View Stocks
  - Update Stock (in/out/adjustment)
  - View Stock Movements
  - View Low Stock Alerts
  - Receive Purchases (update stok dari pembelian)
  
- ✅ **Daily Cooking Records**
  - Create Daily Cooking Records
  - Input planned portions vs actual portions
  - Input remaining portions
  - View cooking history
  
- ✅ **Break/Loss Records**
  - Create Break/Loss Records
  - Input estimated value
  - View break/loss history
  
- ✅ **Purchase Receiving**
  - View Recent Purchases
  - Mark purchases as received
  - Update stock dari purchases

**Routes**:
- `/petugas-dapur-dashboard` - Petugas Dapur Dashboard
- `/petugas-dapur/statistics` - Statistics
- `/stocks/*` - Stok (View & Update)
- `/daily-cooking/*` - Record Masak (CRUD)
- `/break-loss/*` - Break/Loss (CRUD)
- `/purchases/*` - Pembelian (View & Receive)

**Middleware**: `role:petugas-dapur`

---

### 7. 💰 **Bagian Keuangan** (`keuangan`)
**Deskripsi**: Admin Keuangan - Verifikasi invoice, pembayaran, laporan keuangan

**Dashboard**: `KeuanganDashboard.vue`

**Akses & Fitur**:
- ✅ **Dashboard Keuangan**
  - Financial Overview
  - Pending Invoices
  - Payment Status
  - Daily Balance
  
- ✅ **Invoice Management**
  - View all invoices
  - Mark invoice as paid
  - Verify invoice
  - View overdue invoices
  
- ✅ **Payment Management**
  - Process payments
  - View payment history
  - Reconcile payments
  
- ✅ **Financial Reports**
  - View Daily Balance
  - View Cash Flow
  - View Financial Reports
  - Set Opening Balance
  
- ✅ **Billing Management**
  - View Billings
  - Generate Billings untuk instansi
  - Track billing status

**Routes**:
- `/keuangan-dashboard` - Keuangan Dashboard
- `/keuangan/statistics` - Statistics
- `/invoices/*` - Invoice (View & Mark as Paid)
- `/daily-balance/*` - Neraca (View & Set Opening Balance)
- `/billing/*` - Billing (View)
- `/reports/*` - Laporan (View)

**Middleware**: `role:keuangan,admin,admin-sppg`

---

### 8. 🔵 **Supplier/Vendor** (`supplier`)
**Deskripsi**: Vendor/Supplier bahan baku untuk SPPG - Mengirim invoice & data pengiriman

**Dashboard**: `SupplierDashboard.vue`

**Akses & Fitur**:
- ✅ **Dashboard Supplier**
  - Purchase Orders (Total, Pending, Confirmed, Completed)
  - Price Queries (Total, Pending, Responded)
  - Invoices (Total, Sent, Paid, Overdue, Pending Amount, Paid Amount)
  - Recent Purchase Orders (5 PO terbaru)
  - Pending Price Queries (5 queries pending)
  - Recent Invoices (5 invoice terbaru)
  
- ✅ **Purchase Order Management**
  - View Purchase Orders
  - Confirm/Reject PO
  - Update delivery status
  
- ✅ **Price Query Management**
  - View Price Queries
  - Respond to Price Queries
  - Update harga & stok availability
  
- ✅ **Invoice Management**
  - View Invoices
  - Create/Update Invoices
  - Track invoice status

**Routes**:
- `/supplier-dashboard` - Supplier Dashboard
- `/supplier/statistics` - Statistics
- `/purchase-orders/*` - Purchase Orders (View & Confirm/Reject)
- `/supplier-price-queries/*` - Price Queries (View & Respond)
- `/invoices/*` - Invoice (View & Create/Update)

**Middleware**: `role:supplier`

**Catatan**: Role ini akan diubah menjadi "Vendor" dengan konsep baru (pembeli, bukan pedagang)

---

### 9. 🟢 **SPPI** (`sppi`) - Legacy
**Deskripsi**: Staf SPPI (Legacy role)

**Dashboard**: `SPPIDashboard.vue`

**Akses & Fitur**:
- ✅ **Dashboard SPPI**
  - Overview
  - Quick Actions
  
- ✅ **Operasional**
  - View Shopping Lists
  - View Purchases
  - View Stocks
  - View Invoices
  - Create Daily Cooking Records
  - Create Break/Loss Records
  - Generate Billings
  
- ✅ **Evaluasi**
  - View Evaluations
  - View Reports

**Routes**:
- `/sppi-dashboard` - SPPI Dashboard
- `/shopping-lists/*` - Daftar Belanja (View)
- `/purchases/*` - Pembelian (View)
- `/stocks/*` - Stok (View)
- `/invoices/*` - Invoice (View)
- `/daily-cooking/*` - Record Masak (CRUD)
- `/break-loss/*` - Break/Loss (CRUD)
- `/billing/*` - Billing (CRUD)
- `/evaluations/*` - Evaluasi (View)
- `/daily-balance/*` - Neraca (View)

**Middleware**: `role:sppi`

---

## 📊 Tabel Ringkasan Akses

| Fitur | Super Admin | Mitra | Admin SPPG | Pimpinan | Ahli Gizi | Petugas Dapur | Keuangan | Supplier | SPPI |
|-------|-------------|-------|------------|----------|-----------|----------------|----------|----------|------|
| **Dashboard** | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |
| **Mitra Management** | ✅ CRUD | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **SPPG Management** | ✅ CRUD | ✅ Read | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **User Management** | ✅ All | ✅ SPPG | ✅ SPPG | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| **Raw Materials** | ❌ | ❌ | ✅ CRUD | ✅ Read | ❌ | ✅ Update | ❌ | ❌ | ✅ Read |
| **Suppliers** | ❌ | ❌ | ✅ CRUD | ✅ Read | ❌ | ❌ | ❌ | ❌ | ✅ Read |
| **Menus** | ❌ | ❌ | ✅ CRUD | ✅ Read | ✅ Read | ❌ | ❌ | ❌ | ✅ Read |
| **Menu Items** | ❌ | ❌ | ✅ CRUD | ✅ Read | ✅ Read | ❌ | ❌ | ❌ | ✅ Read |
| **Institutions** | ❌ | ❌ | ✅ CRUD | ✅ Read | ❌ | ❌ | ❌ | ❌ | ✅ CRUD |
| **Beneficiaries** | ❌ | ❌ | ✅ CRUD | ✅ Read | ✅ Read | ❌ | ❌ | ❌ | ✅ Read |
| **Shopping Lists** | ❌ | ❌ | ✅ Generate | ❌ | ❌ | ❌ | ❌ | ❌ | ✅ Read |
| **Purchases** | ❌ | ❌ | ✅ CRUD | ✅ Read | ❌ | ✅ Receive | ❌ | ❌ | ✅ Read |
| **Stocks** | ❌ | ❌ | ✅ Update | ✅ Read | ❌ | ✅ Update | ❌ | ❌ | ✅ Read |
| **Invoices** | ❌ | ❌ | ✅ Manage | ✅ Read | ❌ | ❌ | ✅ Pay | ✅ Manage | ✅ Read |
| **Daily Cooking** | ❌ | ❌ | ✅ Read | ✅ Read | ❌ | ✅ CRUD | ❌ | ❌ | ✅ CRUD |
| **Break/Loss** | ❌ | ❌ | ✅ Read | ✅ Read | ❌ | ✅ CRUD | ❌ | ❌ | ✅ CRUD |
| **Daily Balance** | ❌ | ❌ | ✅ Set | ✅ Read | ❌ | ❌ | ✅ Set | ❌ | ✅ Read |
| **Billing** | ❌ | ❌ | ✅ CRUD | ✅ Read | ❌ | ❌ | ✅ Read | ❌ | ✅ CRUD |
| **Approvals** | ❌ | ❌ | ✅ Approve | ✅ Approve | ❌ | ❌ | ❌ | ❌ | ❌ |
| **Nutrition** | ❌ | ❌ | ✅ Manage | ❌ | ✅ CRUD | ❌ | ❌ | ❌ | ❌ |
| **Reports** | ❌ | ❌ | ✅ Read | ✅ Read | ✅ Read | ❌ | ✅ Read | ❌ | ✅ Read |
| **Evaluations** | ❌ | ❌ | ✅ Read | ✅ Read | ❌ | ❌ | ❌ | ❌ | ✅ Read |
| **Purchase Orders** | ❌ | ❌ | ✅ CRUD | ✅ Read | ❌ | ❌ | ❌ | ✅ Confirm | ❌ |
| **Price Queries** | ❌ | ❌ | ✅ Create | ❌ | ❌ | ❌ | ❌ | ✅ Respond | ❌ |

---

## 🔐 Middleware & Permissions

### Role-Based Middleware
- `role:admin,admin-sppg` - Admin SPPG
- `role:mitra` - Mitra
- `role:pimpinan` - Pimpinan
- `role:ahli-gizi` - Ahli Gizi
- `role:petugas-dapur` - Petugas Dapur
- `role:keuangan` - Keuangan
- `role:supplier` - Supplier/Vendor
- `role:sppi` - SPPI
- `is_super_admin` - Super Admin

### SPPG Scoping
- Semua data di-scope dengan `sppg_id` (kecuali Super Admin dan Mitra)
- Global Scope `BelongsToSppg` otomatis filter data berdasarkan `sppg_id` user

---

## 📱 Navigation & UI

### Bottom Navigation (MainLayout)

#### Super Admin
- **Beranda** - Super Admin Dashboard
- **SPPG Management** - Manage SPPGs

#### Mitra
- **Beranda** - Mitra Dashboard (hanya ini)

#### Admin SPPG
- **Beranda** - Admin Dashboard
- **Master Data** - Raw Materials
- **Operasional** - Menus
- **Manajemen** - Approvals
- **Laporan** - Reports

#### Pimpinan
- **Beranda** - Pimpinan Dashboard
- **Approval** - Approvals
- **Laporan** - Reports
- **Evaluasi** - Evaluations
- **Invoice** - Invoices

#### Ahli Gizi
- **Beranda** - Nutritionist Dashboard
- (Navigation via Quick Actions di Dashboard)

#### Petugas Dapur
- **Beranda** - Petugas Dapur Dashboard
- **Stok** - Stocks
- **Masak** - Daily Cooking
- **Break/Loss** - Break/Loss
- **Penerimaan** - Purchases (Receiving)

#### Keuangan
- **Beranda** - Keuangan Dashboard
- **Invoice** - Invoices
- **Neraca** - Daily Balance
- **Laporan** - Reports
- **Approval** - Approvals

#### Supplier/Vendor
- **Beranda** - Supplier Dashboard
- **PO** - Purchase Orders
- **Queries** - Price Queries
- **Invoice** - Invoices

#### SPPI
- **Beranda** - SPPI Dashboard
- **Cooking** - Daily Cooking
- **Pembelian** - Purchases
- **Invoice** - Invoices
- **Evaluasi** - Evaluations

### Dashboard Redirect
- Super Admin → `/super-admin`
- Mitra → `/mitra-dashboard`
- Admin SPPG → `/admin-dashboard`
- Pimpinan → `/pimpinan-dashboard`
- Ahli Gizi → `/nutritionist-dashboard`
- Petugas Dapur → `/petugas-dapur-dashboard`
- Keuangan → `/keuangan-dashboard`
- Supplier → `/supplier-dashboard`
- SPPI → `/sppi-dashboard`

---

## 🎯 Workflow Per Role

### Admin SPPG
1. Setup Master Data (Raw Materials, Suppliers, Menus, Institutions, Beneficiaries)
2. Generate Shopping List dari Menu Plan
3. Monitor Purchases & Invoices
4. Approve financial transactions
5. Generate Reports & Evaluations

### Pimpinan
1. Monitor Dashboard (Financial, Performance, Alerts)
2. Approve pending approvals (high priority)
3. Review Financial Reports
4. Evaluate Performance Metrics

### Ahli Gizi
1. Set Nutrition Standards
2. Analyze Menu Compliance
3. Validate Menus
4. Review Beneficiary Categories

### Petugas Dapur
1. Receive Purchases (update stock)
2. Input Daily Cooking Records
3. Input Break/Loss Records
4. Monitor Stock Status
5. Report Low Stock

### Keuangan
1. Verify Invoices
2. Mark Invoices as Paid
3. Process Payments
4. Generate Financial Reports
5. Set Opening Balance

### Supplier/Vendor
1. View Purchase Orders
2. Confirm/Reject PO
3. Respond to Price Queries
4. Create/Update Invoices

---

## 📝 Catatan Penting

1. **Multi-Tenancy**: Setiap SPPG memiliki data terpisah (scoped by `sppg_id`)
2. **Mitra Level**: Mitra dapat monitor semua SPPG miliknya (read-only)
3. **Super Admin**: Dapat akses semua data tanpa scope
4. **Approval Flow**: Pimpinan dan Admin SPPG dapat approve transactions
5. **Vendor Refactor**: Role "Supplier" akan diubah menjadi "Vendor" dengan konsep baru (pembeli, bukan pedagang)

---

*Dokumen ini akan di-update sesuai perkembangan sistem*
