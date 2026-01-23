# 🏗️ Struktur Sistem SPPG - Lengkap

## 📊 Hierarki Sistem

```
┌─────────────────────────────────────────────────────────┐
│              SUPER ADMIN (Platform Level)               │
│  - Mengelola Mitra                                      │
│  - Mengelola SPPG milik Mitra                           │
│  - Full control platform                                │
└─────────────────────────────────────────────────────────┘
                        │
                        ▼
        ┌───────────────────────────────┐
        │      MITRA (Platform Level)    │
        │  - Punya banyak SPPG           │
        │  - Monitoring & oversight      │
        │  - Read-only access            │
        └───────────────────────────────┘
                        │
                        ▼
        ┌───────────────────────────────┐
        │      SPPG (Tenant Level)       │
        │  - 1 Mitra → Banyak SPPG       │
        │  - Operasional harian          │
        └───────────────────────────────┘
                        │
        ┌───────────────┼───────────────┐
        │               │               │
        ▼               ▼               ▼
    ┌────────┐    ┌────────┐    ┌────────┐
    │ Kepala │    │ Ahli   │    │Operator│
    │        │    │ Gizi   │    │ Dapur  │
    └────────┘    └────────┘    └────────┘
        │               │               │
        └───────────────┼───────────────┘
                        │
        ┌───────────────┼───────────────┐
        │               │               │
        ▼               ▼               ▼
    ┌────────┐    ┌────────┐    ┌────────┐
    │ Admin  │    │Vendor/ │    │ ...    │
    │(Keu.)  │    │Supplier│    │        │
    └────────┘    └────────┘    └────────┘
```

---

## 👥 Level & Role

### **LEVEL 1: PLATFORM (Global)**

#### **1. Super Admin**
- **Akses:** Full control platform
- **Tugas:**
  - ✅ Create/Edit/Delete Mitra
  - ✅ Create/Edit/Delete SPPG (assign ke Mitra)
  - ✅ Manage License SPPG
  - ✅ Manage Users (Super Admin saja)
  - ✅ Monitoring platform-wide

#### **2. Mitra**
- **Akses:** Read-only untuk SPPG milik mereka
- **Tugas:**
  - ✅ Monitoring semua SPPG milik mitra
  - ✅ View statistics agregat
  - ✅ View financial summary
  - ✅ View SPPG details (read-only)
  - ❌ Tidak bisa create/edit/delete SPPG
  - ❌ Tidak bisa manage users di SPPG

---

### **LEVEL 2: SPPG (Tenant)**

Setiap SPPG punya aktor internal:

#### **1. Kepala (Pimpinan)**
- **Role:** `pimpinan`
- **Tugas:**
  - ✅ Monitoring operasional
  - ✅ Approval transaksi besar
  - ✅ Evaluasi & laporan
  - ✅ Decision making

#### **2. Ahli Gizi**
- **Role:** `ahli-gizi`
- **Tugas:**
  - ✅ Menentukan standar gizi
  - ✅ Validasi menu
  - ✅ Analisis nutrisi
  - ✅ Manage beneficiaries & categories

#### **3. Operator Dapur (Petugas Dapur)**
- **Role:** `petugas-dapur`
- **Tugas:**
  - ✅ Input stok bahan baku
  - ✅ Input pemakaian bahan
  - ✅ Penerimaan barang
  - ✅ Daily cooking records
  - ✅ Break & loss records

#### **4. Admin (Keuangan)**
- **Role:** `keuangan`
- **Tugas:**
  - ✅ Verifikasi invoice
  - ✅ Pembayaran
  - ✅ Laporan keuangan
  - ✅ Daily balance
  - ✅ Approval pembayaran

#### **5. Vendor/Supplier (Supplier Bahan Baku)**
- **Role:** `supplier`
- **Tugas:**
  - ✅ Mengirim invoice
  - ✅ Data pengiriman
  - ✅ Response price queries
  - ✅ Confirm/reject PO
  - ✅ Update harga & stok

#### **6. Admin SPPG (Master Controller)**
- **Role:** `admin-sppg`
- **Tugas:**
  - ✅ Mengelola seluruh sistem SPPG
  - ✅ Master data (raw materials, suppliers, institutions, beneficiaries)
  - ✅ Konfigurasi SPPG
  - ✅ Manage users di SPPG
  - ✅ Generate shopping lists & PO
  - ✅ Full operational control

---

## 🔑 Perbedaan Konsep

### **Mitra (Platform Level)**
- **Level:** Platform/Global
- **Fungsi:** Memiliki banyak SPPG
- **Akses:** Read-only monitoring
- **Contoh:** Mitra ABC memiliki SPPG Jakarta, SPPG Bandung, SPPG Surabaya

### **Vendor/Supplier (SPPG Level)**
- **Level:** SPPG/Tenant
- **Fungsi:** Mensuplai bahan baku untuk SPPG
- **Akses:** Supplier dashboard (terbatas)
- **Contoh:** Supplier Ayam untuk SPPG Jakarta, Supplier Sayur untuk SPPG Jakarta

---

## 📋 Mapping Role ke Konsep

| Konsep User | Role di Sistem | Level | Dashboard |
|-------------|---------------|-------|-----------|
| Super Admin | `super-admin` (is_super_admin=true) | Platform | `/super-admin` |
| Mitra | `mitra` | Platform | `/mitra-dashboard` |
| Kepala | `pimpinan` | SPPG | `/pimpinan-dashboard` |
| Ahli Gizi | `ahli-gizi` | SPPG | `/nutritionist-dashboard` |
| Operator Dapur | `petugas-dapur` | SPPG | `/petugas-dapur-dashboard` |
| Admin (Keuangan) | `keuangan` | SPPG | `/keuangan-dashboard` |
| Vendor/Supplier | `supplier` | SPPG | `/supplier-dashboard` |
| Admin SPPG | `admin-sppg` | SPPG | `/admin-dashboard` |

---

## ✅ Status Implementasi

### **Platform Level**
- ✅ Super Admin Dashboard - `/super-admin`
- ✅ Mitra Dashboard - `/mitra-dashboard` (read-only)
- ✅ Mitra Management (Super Admin)
- ✅ SPPG Management (Super Admin)

### **SPPG Level**
- ✅ Admin SPPG Dashboard - `/admin-dashboard`
- ✅ Pimpinan Dashboard - `/pimpinan-dashboard`
- ✅ Ahli Gizi Dashboard - `/nutritionist-dashboard`
- ✅ Petugas Dapur Dashboard - `/petugas-dapur-dashboard`
- ✅ Keuangan Dashboard - `/keuangan-dashboard`
- ✅ Supplier Dashboard - `/supplier-dashboard`

---

## 🎯 Kesimpulan

1. **Mitra** = Level platform, memiliki banyak SPPG (sudah diimplementasikan ✅)
2. **Vendor/Supplier** = Level SPPG, supplier bahan baku (sudah ada sebagai "Supplier" ✅)
3. **Tidak ada konflik** - "Mitra" dan "Supplier" adalah konsep berbeda di level berbeda

**Sistem sudah sesuai dengan konsep!** 🎉
