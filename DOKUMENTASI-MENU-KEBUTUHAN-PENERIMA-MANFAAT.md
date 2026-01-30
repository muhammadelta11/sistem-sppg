# 📋 Dokumentasi Menu "Kebutuhan Penerima Manfaat" - MITRA

## 🎯 Overview

Fitur **"Kebutuhan Penerima Manfaat"** telah ditambahkan ke dalam menu **"Manage"** di dashboard MITRA. Menu ini memungkinkan MITRA untuk mengelola data kebutuhan penerima manfaat per SPPG.

---

## 📊 Struktur Menu

### **Dashboard MITRA**

```
Dashboard MITRA
├── Overview (Tab)
├── SPPG List (Tab)
├── Manajemen User (Tab)
└── Manage (Tab) ← BARU
    ├── Manage SPPG (Card → ke tab SPPG List)
    └── Kebutuhan Penerima Manfaat (Card → ke halaman RecipientNeeds)
```

### **Posisi Menu**

Menu "Kebutuhan Penerima Manfaat" berada di:
- **Tab:** Manage
- **Posisi:** Card kedua (setelah "Manage SPPG")
- **Akses:** Hanya untuk role MITRA (CRUD) dan Admin SPPG (Read-only)

---

## 🔄 User Flow

### **1. Akses Menu (MITRA)**

```
Login sebagai MITRA
  ↓
Dashboard MITRA
  ↓
Klik Tab "Manage"
  ↓
Klik Card "Kebutuhan Penerima Manfaat"
  ↓
Halaman RecipientNeeds
```

### **2. Input Data (MITRA)**

```
Halaman RecipientNeeds
  ↓
Pilih SPPG (dropdown)
  ↓
Lihat data kebutuhan (jika ada)
  ↓
Klik "Tambah Kebutuhan"
  ↓
Form Modal:
  - Pilih jenis penerima manfaat
  - Input jumlah orang
  - Input jumlah makan per hari
  - Pilih periode (start & end)
  - Set status aktif/nonaktif
  - Tambah catatan (opsional)
  ↓
Klik "Simpan"
  ↓
Data tersimpan & terikat ke SPPG
```

### **3. Edit Data (MITRA)**

```
Halaman RecipientNeeds
  ↓
Pilih SPPG
  ↓
Lihat list kebutuhan
  ↓
Klik icon "Edit" pada item
  ↓
Form Modal (pre-filled)
  ↓
Ubah data yang diperlukan
  ↓
Klik "Update"
  ↓
Data terupdate
```

### **4. Nonaktifkan Data (MITRA)**

```
Halaman RecipientNeeds
  ↓
Pilih SPPG
  ↓
Lihat list kebutuhan
  ↓
Klik icon "Delete" (soft delete)
  ↓
Konfirmasi
  ↓
Data dinonaktifkan (is_active = false, soft delete)
```

### **5. Lihat Data (Admin SPPG - Read-only)**

```
Login sebagai Admin SPPG
  ↓
Akses halaman RecipientNeeds
  ↓
SPPG otomatis terpilih (SPPG mereka)
  ↓
Lihat data kebutuhan (read-only)
  ↓
Tidak bisa edit/hapus/tambah
```

---

## 📊 Struktur Database

### **Tabel: `recipient_needs`**

```sql
CREATE TABLE recipient_needs (
    id BIGINT UNSIGNED PRIMARY KEY,
    sppg_id BIGINT UNSIGNED NOT NULL,
    recipient_type ENUM('paud', 'tk', 'sd', 'smp', 'sma', 'smk', 'pesantren', 'lansia', 'ibu_hamil', 'anak_jalanan'),
    total_people INT NOT NULL DEFAULT 0,
    meals_per_day INT NOT NULL DEFAULT 1,
    start_date DATE NOT NULL,
    end_date DATE NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    notes TEXT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    
    FOREIGN KEY (sppg_id) REFERENCES sppgs(id) ON DELETE CASCADE
);
```

**Relasi:**
- `recipient_needs.sppg_id` → `sppgs.id`
- `sppgs.mitra_id` → `mitras.id`

---

## 🔌 API Endpoints

### **1. List Recipient Needs**

**Endpoint:** `GET /api/recipient-needs`

**Query Parameters:**
- `sppg_id` - Filter by SPPG (required untuk MITRA)
- `recipient_type` - Filter by type
- `is_active` - Filter by status
- `currently_active` - Filter yang aktif saat ini

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "sppg_id": 1,
      "recipient_type": "sd",
      "total_people": 500,
      "meals_per_day": 2,
      "start_date": "2026-01-01",
      "end_date": "2026-12-31",
      "is_active": true,
      "notes": "Siswa SD kelas 1-6",
      "total_portions_per_day": 1000
    }
  ]
}
```

---

### **2. Create Recipient Need** ✅ **MITRA ONLY**

**Endpoint:** `POST /api/recipient-needs`

**Request Body:**
```json
{
  "sppg_id": 1,
  "recipient_type": "sd",
  "total_people": 500,
  "meals_per_day": 2,
  "start_date": "2026-01-01",
  "end_date": "2026-12-31",
  "is_active": true,
  "notes": "Siswa SD kelas 1-6"
}
```

**Validasi:**
- `sppg_id` harus exists dan milik MITRA yang login
- `recipient_type` harus dari enum yang valid
- `total_people` >= 1
- `meals_per_day` >= 1 dan <= 5
- `end_date` harus >= `start_date` (jika diisi)

---

### **3. Update Recipient Need** ✅ **MITRA ONLY**

**Endpoint:** `PUT /api/recipient-needs/{id}`

**Request Body:**
```json
{
  "total_people": 600,
  "meals_per_day": 3,
  "is_active": false
}
```

---

### **4. Delete Recipient Need** ✅ **MITRA ONLY**

**Endpoint:** `DELETE /api/recipient-needs/{id}`

**Proses:**
- Soft delete (set `is_active = false` dan `deleted_at`)
- Data tetap ada untuk histori & laporan

---

### **5. Get Summary**

**Endpoint:** `GET /api/recipient-needs/summary`

**Query Parameters:**
- `sppg_id` - Filter by SPPG (optional)

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "sppg_id": 1,
      "sppg": {
        "id": 1,
        "name": "SPPG Jakarta Selatan",
        "code": "JAKSEL"
      },
      "total_portions_per_day": 2000,
      "total_people": 1000,
      "total_records": 3
    }
  ]
}
```

---

### **6. Get Recipient Types**

**Endpoint:** `GET /api/recipient-needs/types`

**Response:**
```json
{
  "success": true,
  "data": {
    "paud": "PAUD",
    "tk": "TK",
    "sd": "SD",
    "smp": "SMP",
    "sma": "SMA",
    "smk": "SMK",
    "pesantren": "Pesantren",
    "lansia": "Lansia",
    "ibu_hamil": "Ibu Hamil",
    "anak_jalanan": "Anak Jalanan"
  }
}
```

---

## 🔐 Authorization Rules

### **MITRA (CRUD):**
- ✅ **Create** - Buat kebutuhan untuk SPPG miliknya
- ✅ **Read** - Lihat semua kebutuhan SPPG miliknya
- ✅ **Update** - Update kebutuhan SPPG miliknya
- ✅ **Delete** - Soft delete kebutuhan SPPG miliknya
- ❌ **Tidak bisa** akses SPPG milik MITRA lain

### **Admin SPPG (Read-only):**
- ✅ **Read** - Lihat kebutuhan SPPG mereka saja
- ❌ **Tidak bisa** Create/Update/Delete

### **Super Admin:**
- ✅ **Read** - Lihat semua kebutuhan semua SPPG
- ❌ **Tidak bisa** Create/Update/Delete (hanya MITRA)

---

## 📋 Jenis Penerima Manfaat

| Type | Nama |
|------|------|
| `paud` | PAUD |
| `tk` | TK |
| `sd` | SD |
| `smp` | SMP |
| `sma` | SMA |
| `smk` | SMK |
| `pesantren` | Pesantren |
| `lansia` | Lansia |
| `ibu_hamil` | Ibu Hamil |
| `anak_jalanan` | Anak Jalanan |

---

## 🔒 Security Features

1. **Tenant Isolation:**
   - MITRA hanya bisa akses SPPG miliknya
   - Admin SPPG hanya bisa akses SPPG mereka
   - Validasi ownership di setiap operasi

2. **Soft Delete:**
   - Data tidak dihapus permanen
   - Tetap tersimpan untuk histori & laporan
   - Set `is_active = false` saat delete

3. **Data Integrity:**
   - Foreign key constraint ke `sppgs`
   - Cascade delete jika SPPG dihapus
   - Validasi enum untuk recipient_type

---

## 🔗 Integrasi dengan Menu Plan & Shopping List

### **Best Practices:**

#### **1. Gunakan Data untuk Menu Plan**

```php
use App\Services\RecipientNeedService;

$service = new RecipientNeedService();
$totalPortions = $service->getTotalPortionsPerDay($sppgId, $targetDate);

// Gunakan untuk generate shopping list
$shoppingListService->generateFromMenu($menu, $totalPortions);
```

#### **2. Validasi Sebelum Generate Menu**

```php
// Pastikan ada kebutuhan penerima manfaat aktif
$hasActiveNeeds = RecipientNeed::where('sppg_id', $sppgId)
    ->currentlyActive()
    ->exists();

if (!$hasActiveNeeds) {
    throw new \Exception('Tidak ada kebutuhan penerima manfaat aktif untuk SPPG ini');
}
```

#### **3. Gunakan untuk Validasi Portions**

```php
// Saat input daily cooking, validasi dengan kebutuhan
$totalNeeded = $service->getTotalPortionsPerDay($sppgId, $cookingDate);
$actualPortions = $dailyCooking->actual_portions;

if ($actualPortions > $totalNeeded * 1.1) {
    // Warning: Produksi melebihi kebutuhan (lebih dari 10%)
}
```

---

## 📝 Contoh Penggunaan

### **Skenario 1: MITRA Input Kebutuhan SPPG**

1. **MITRA login** → `mitra@sppg.test`
2. **Dashboard MITRA** → Tab "Manage"
3. **Klik "Kebutuhan Penerima Manfaat"**
4. **Pilih SPPG** → SPPG Jakarta Selatan
5. **Klik "Tambah Kebutuhan"**
6. **Input:**
   - Type: SD
   - Jumlah orang: 500
   - Makan per hari: 2
   - Periode: 2026-01-01 sampai 2026-12-31
7. **Simpan** → Total porsi: 1000 porsi/hari

### **Skenario 2: Admin SPPG Lihat Kebutuhan**

1. **Admin SPPG login** → `admin-sppg1@sppg.test` (SPPG Jakarta Selatan)
2. **Akses halaman RecipientNeeds**
3. **SPPG otomatis terpilih** → SPPG Jakarta Selatan
4. **Lihat kebutuhan** → Read-only, tidak bisa edit/hapus

### **Skenario 3: Generate Menu Plan**

1. **Admin SPPG** generate menu plan
2. **System** ambil total porsi dari `RecipientNeedService`
3. **System** generate shopping list berdasarkan total porsi
4. **System** hitung kebutuhan bahan baku

---

## ✅ Checklist Implementasi

- [x] Halaman Vue `RecipientNeeds.vue`
- [x] Route `/recipient-needs`
- [x] Tab "Manage" di MitraDashboard
- [x] Card "Kebutuhan Penerima Manfaat" di tab Manage
- [x] API endpoints (CRUD)
- [x] Authorization (MITRA: CRUD, Admin: Read-only)
- [x] SPPG selector untuk MITRA
- [x] Summary card (total porsi, total orang, total record)
- [x] Filters (jenis, status, search)
- [x] Form modal (create/edit)
- [x] Soft delete (nonaktifkan)
- [x] Integration dengan backend

---

## 🚀 Cara Menggunakan

### **1. Run Migration (jika belum)**

```bash
php artisan migrate
```

### **2. Akses Menu**

1. Login sebagai MITRA
2. Dashboard MITRA → Tab "Manage"
3. Klik "Kebutuhan Penerima Manfaat"

### **3. Input Data**

1. Pilih SPPG
2. Klik "Tambah Kebutuhan"
3. Isi form
4. Simpan

---

## 📊 Query Rekap Total Porsi

### **Contoh Query:**

```php
use App\Services\RecipientNeedService;

$service = new RecipientNeedService();

// Total porsi per hari untuk SPPG tertentu
$totalPortions = $service->getTotalPortionsPerDay($sppgId, Carbon::today());

// Total porsi per jenis
$portionsByType = $service->getTotalPortionsByType($sppgId, Carbon::today());

// Summary untuk semua SPPG MITRA
$summary = $service->getSummaryForMitra($mitraId, Carbon::today());
```

---

**Status:** ✅ **IMPLEMENTASI LENGKAP**

**Last Updated:** 2026-01-23

