# 📋 Planning Pengembangan Sistem SPPG

## 🎯 Tujuan
Mengembangkan sistem SPPG yang lengkap, efisien, dan mudah digunakan untuk operasional harian SPPG.

---

## 📊 Status Saat Ini

### ✅ Yang Sudah Ada
1. **Infrastruktur Multi-Tenancy**
   - Mitra → SPPG → User hierarchy
   - Global scope untuk isolasi data
   - Dashboard Mitra (monitoring & manajemen user)

2. **Fitur Operasional Dasar**
   - Shopping Lists
   - Purchases (dengan OCR foto nota)
   - Invoices
   - Stocks
   - Daily Cooking Records
   - Break & Loss Records
   - Evaluations

3. **Master Data**
   - Raw Materials
   - Suppliers
   - Menus & Menu Items
   - Institutions
   - Beneficiaries

4. **Dashboard per Role**
   - Super Admin Dashboard
   - Mitra Dashboard
   - Admin Dashboard
   - Supplier Dashboard
   - dll

---

## 🚀 Planning Pengembangan (Prioritas)

### **PHASE 1: Dashboard & Monitoring SPPG** ⭐ (PRIORITAS TINGGI)

#### 1.1 Admin SPPG Dashboard
**Tujuan:** Dashboard komprehensif untuk Admin SPPG mengelola operasional harian

**Fitur:**
- [ ] **Overview Statistics**
  - Total Raw Materials
  - Total Suppliers
  - Total Menus (aktif/inaktif)
  - Total Purchases (hari ini/minggu ini/bulan ini)
  - Total Invoices (pending/paid/overdue)
  - Total Beneficiaries
  - Total Institutions
  
- [ ] **Quick Actions**
  - Generate Shopping List
  - Create Purchase
  - Create Menu
  - Add Raw Material
  - Add Supplier
  
- [ ] **Recent Activities**
  - Latest Purchases
  - Latest Invoices
  - Latest Daily Cooking Records
  - Latest Menu Updates
  
- [ ] **Alerts & Notifications**
  - Low Stock Warnings
  - Overdue Invoices
  - Pending Approvals
  - Upcoming Menu Deadlines

- [ ] **Financial Summary**
  - Current Balance
  - Revenue (bulan ini)
  - Expenses (bulan ini)
  - Pending Payments
  - Overdue Amount

**File yang perlu dibuat/diperbaiki:**
- `resources/js/pages/AdminDashboard.vue` (perlu enhancement)
- `app/Http/Controllers/AdminDashboardController.php` (baru)

---

#### 1.2 Dashboard per Role Operasional
**Tujuan:** Dashboard khusus untuk setiap role di SPPG

**Dashboard yang perlu dibuat/diperbaiki:**

1. **Petugas Dapur Dashboard**
   - [ ] Daily Cooking Records (input cepat)
   - [ ] Break & Loss Records
   - [ ] Stock Movements (masuk/keluar)
   - [ ] Shopping List (untuk belanja)
   - [ ] Recent Purchases

2. **Ahli Gizi Dashboard**
   - [ ] Menu Management (create/edit menu)
   - [ ] Nutrition Analysis
   - [ ] Menu Validation
   - [ ] Beneficiary Categories
   - [ ] Menu Planning Calendar

3. **Keuangan Dashboard**
   - [ ] Invoice Management
   - [ ] Payment Tracking
   - [ ] Daily Balance
   - [ ] Financial Reports
   - [ ] Billing Management

4. **Pimpinan Dashboard**
   - [ ] Executive Summary
   - [ ] Approval Queue
   - [ ] Performance Metrics
   - [ ] Financial Overview
   - [ ] Reports & Analytics

**File yang perlu dibuat/diperbaiki:**
- `resources/js/pages/PetugasDapurDashboard.vue` (enhancement)
- `resources/js/pages/NutritionistDashboard.vue` (enhancement)
- `resources/js/pages/KeuanganDashboard.vue` (enhancement)
- `resources/js/pages/PimpinanDashboard.vue` (enhancement)

---

### **PHASE 2: Workflow & Approval System** ⭐ (PRIORITAS TINGGI)

#### 2.1 Approval Workflow untuk Transaksi Keuangan
**Tujuan:** Sistem approval untuk invoice, purchase, dan transaksi besar

**Fitur:**
- [ ] **Invoice Approval**
  - Invoice > threshold tertentu perlu approval
  - Multi-level approval (Keuangan → Pimpinan)
  - Approval history & comments
  
- [ ] **Purchase Approval**
  - Purchase > threshold perlu approval
  - Approval sebelum invoice dibuat
  
- [ ] **Billing Approval**
  - Billing ke instansi perlu approval
  - Approval sebelum dikirim ke instansi

**File yang perlu dibuat:**
- `app/Models/Approval.php` (mungkin sudah ada, perlu dicek)
- `app/Http/Controllers/ApprovalController.php` (enhancement)
- `resources/js/pages/Approvals.vue` (enhancement)

---

#### 2.2 Notification System
**Tujuan:** Notifikasi real-time untuk approval, alerts, dll

**Fitur:**
- [ ] In-app notifications
- [ ] Email notifications (opsional)
- [ ] WhatsApp notifications (opsional)
- [ ] Notification preferences per user

**File yang perlu dibuat/diperbaiki:**
- `app/Http/Controllers/NotificationController.php` (enhancement)
- `resources/js/pages/Notifications.vue` (enhancement)
- `resources/js/components/NotificationBell.vue` (baru)

---

### **PHASE 3: Reporting & Analytics** ⭐ (PRIORITAS SEDANG)

#### 3.1 Financial Reports
**Tujuan:** Laporan keuangan komprehensif

**Fitur:**
- [ ] **Cash Flow Report**
  - Harian/Mingguan/Bulanan
  - Revenue vs Expenses
  - Trend analysis
  
- [ ] **Invoice Report**
  - Paid vs Unpaid
  - Overdue analysis
  - Payment timeline
  
- [ ] **Purchase Report**
  - Purchase by supplier
  - Purchase by raw material
  - Cost analysis

**File yang perlu dibuat:**
- `app/Http/Controllers/ReportController.php` (enhancement)
- `resources/js/pages/Reports.vue` (enhancement)

---

#### 3.2 Operational Reports
**Tujuan:** Laporan operasional untuk evaluasi

**Fitur:**
- [ ] **Menu Performance Report**
  - Most cooked menus
  - Menu efficiency
  - Portion analysis
  
- [ ] **Stock Report**
  - Stock movement history
  - Stock turnover
  - Wastage analysis
  
- [ ] **Supplier Performance Report**
  - Supplier reliability
  - Price comparison
  - Delivery performance

---

### **PHASE 4: Enhanced Features** (PRIORITAS RENDAH)

#### 4.1 Menu Planning Enhancement
- [ ] Calendar view untuk menu planning
- [ ] Template menu (mingguan/bulanan)
- [ ] Copy menu dari periode sebelumnya
- [ ] Menu validation (nutrisi, budget)

#### 4.2 Stock Management Enhancement
- [ ] Auto-reorder point
- [ ] Stock prediction (AI-based)
- [ ] Multi-location stock (jika ada gudang terpisah)
- [ ] Stock adjustment dengan approval

#### 4.3 Supplier Management Enhancement
- [ ] Supplier rating system
- [ ] Contract management
- [ ] Price history tracking
- [ ] Supplier performance dashboard

---

## 🎨 UI/UX Improvements

### Prioritas Tinggi
1. **Consistent Design System**
   - Pastikan semua halaman menggunakan komponen yang sama
   - Standardize colors, spacing, typography
   
2. **Mobile Responsiveness**
   - Pastikan semua halaman responsive
   - Touch-friendly untuk mobile

3. **Loading States**
   - Skeleton loaders
   - Progress indicators
   - Optimistic updates

4. **Error Handling**
   - User-friendly error messages
   - Retry mechanisms
   - Offline handling

---

## 🔒 Security & Performance

### Security
- [ ] Rate limiting untuk API
- [ ] Input validation & sanitization
- [ ] CSRF protection (sudah ada, perlu dicek)
- [ ] SQL injection prevention (sudah ada di Eloquent)
- [ ] File upload security (validasi file type, size)

### Performance
- [ ] Database indexing (cek apakah sudah optimal)
- [ ] Query optimization (eager loading, pagination)
- [ ] Caching (Redis/Memcached)
- [ ] Image optimization
- [ ] Lazy loading untuk data besar

---

## 📱 Mobile App (Future)

Jika diperlukan di masa depan:
- [ ] React Native / Flutter app
- [ ] Offline-first architecture
- [ ] Push notifications
- [ ] Camera integration untuk foto nota

---

## 🧪 Testing

### Unit Tests
- [ ] Model tests
- [ ] Service tests
- [ ] Controller tests

### Feature Tests
- [ ] Authentication flow
- [ ] Purchase flow
- [ ] Invoice flow
- [ ] Approval flow

### E2E Tests
- [ ] Critical user journeys
- [ ] Multi-role scenarios

---

## 📚 Documentation

- [ ] API Documentation (Swagger/OpenAPI)
- [ ] User Manual (per role)
- [ ] Developer Guide
- [ ] Deployment Guide
- [ ] Troubleshooting Guide

---

## 🎯 Rekomendasi Prioritas untuk Mulai

### **Mulai dengan:**
1. **Admin SPPG Dashboard** (Phase 1.1)
   - Ini adalah dashboard utama untuk operasional
   - Semua user SPPG akan menggunakan ini
   - Memberikan overview yang jelas

2. **Approval System** (Phase 2.1)
   - Penting untuk kontrol keuangan
   - Mencegah transaksi tidak sah

3. **Enhanced Petugas Dapur Dashboard** (Phase 1.2)
   - User yang paling aktif input data
   - Perlu UX yang mudah dan cepat

### **Kenapa urutan ini?**
- Admin Dashboard = foundation untuk semua operasional
- Approval System = kontrol & compliance
- Petugas Dapur Dashboard = user yang paling sering input data

---

## 📝 Catatan

- Pastikan semua fitur mengikuti prinsip **multi-tenancy** (isolasi data per SPPG)
- Semua dashboard harus **role-based** (hanya menampilkan data yang relevan)
- Prioritaskan **user experience** untuk operasional harian
- **Performance** penting untuk data yang besar
- **Security** harus dipertimbangkan di setiap fitur baru

---

## 🚀 Next Steps

1. Review planning ini dengan tim
2. Tentukan timeline untuk setiap phase
3. Assign tasks ke developer
4. Mulai dengan Phase 1.1 (Admin SPPG Dashboard)
5. Iterate berdasarkan feedback user

---

**Last Updated:** 2024-01-23
**Version:** 1.0
