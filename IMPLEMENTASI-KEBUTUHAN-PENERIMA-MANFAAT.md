# 📋 Implementasi Kebutuhan Penerima Manfaat - MITRA

## 🎯 Overview

Fitur **CRUD Kebutuhan Penerima Manfaat** khusus untuk role **MITRA**. MITRA dapat menginput data kebutuhan penerima manfaat per SPPG miliknya.

---

## 📊 Struktur Database

### Tabel: `recipient_needs`

```sql
CREATE TABLE recipient_needs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sppg_id BIGINT UNSIGNED NOT NULL,
    recipient_type ENUM(
        'paud', 'tk', 'sd', 'smp', 'sma', 'smk',
        'pesantren', 'lansia', 'ibu_hamil', 'anak_jalanan'
    ) NOT NULL,
    total_people INT NOT NULL DEFAULT 0 COMMENT 'Jumlah orang',
    meals_per_day INT NOT NULL DEFAULT 1 COMMENT 'Jumlah makan per hari',
    start_date DATE NOT NULL COMMENT 'Periode mulai',
    end_date DATE NULL COMMENT 'Periode selesai (null = tidak terbatas)',
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    notes TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    
    FOREIGN KEY (sppg_id) REFERENCES sppgs(id) ON DELETE CASCADE,
    INDEX idx_sppg_id (sppg_id),
    INDEX idx_recipient_type (recipient_type),
    INDEX idx_is_active (is_active),
    INDEX idx_dates (start_date, end_date)
);
```

**Field:**
- `sppg_id` - Terikat ke SPPG (required)
- `recipient_type` - Jenis penerima manfaat (enum)
- `total_people` - Jumlah orang (integer)
- `meals_per_day` - Jumlah makan per hari (1-5)
- `start_date` - Periode mulai (date)
- `end_date` - Periode selesai (nullable, null = tidak terbatas)
- `is_active` - Status aktif/nonaktif (boolean)
- `notes` - Catatan tambahan (text, nullable)
- `deleted_at` - Soft delete (timestamp, nullable)

---

## 🔗 Relasi MITRA → SPPG → Kebutuhan Penerima Manfaat

```
MITRA (1)
  └── hasMany SPPG (N)
        └── hasMany RecipientNeed (N)
```

**Relasi:**
- **MITRA** `hasMany` **SPPG** (1 MITRA bisa punya banyak SPPG)
- **SPPG** `hasMany` **RecipientNeed** (1 SPPG bisa punya banyak kebutuhan)
- **RecipientNeed** `belongsTo` **SPPG** (setiap kebutuhan terikat ke 1 SPPG)

**Contoh:**
```
MITRA-ABC
├── SPPG Jakarta Selatan
│   ├── RecipientNeed: PAUD (100 orang, 2x makan/hari)
│   ├── RecipientNeed: SD (500 orang, 2x makan/hari)
│   └── RecipientNeed: SMP (300 orang, 2x makan/hari)
└── SPPG Jakarta Utara
    ├── RecipientNeed: TK (50 orang, 1x makan/hari)
    └── RecipientNeed: SD (200 orang, 2x makan/hari)
```

---

## 🔐 Authorization & Access Control

### **MITRA (CRUD):**
- ✅ **Create** - Buat kebutuhan penerima manfaat untuk SPPG miliknya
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

## 📡 API Endpoints

### **1. List Recipient Needs**

**Endpoint:** `GET /api/recipient-needs`

**Query Parameters:**
- `sppg_id` - Filter by SPPG (MITRA: hanya SPPG miliknya)
- `recipient_type` - Filter by type (paud, tk, sd, dll)
- `is_active` - Filter by status (true/false)
- `currently_active` - Filter yang aktif saat ini (dalam periode)

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "sppg_id": 1,
      "sppg": {
        "id": 1,
        "name": "SPPG Jakarta Selatan",
        "code": "JAKSEL"
      },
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

### **2. Get Recipient Need Detail**

**Endpoint:** `GET /api/recipient-needs/{id}`

**Authorization:**
- MITRA: Hanya SPPG miliknya
- Admin SPPG: Hanya SPPG mereka
- Super Admin: Semua

---

### **3. Create Recipient Need** ✅ **MITRA ONLY**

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

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "sppg_id": 1,
    "recipient_type": "sd",
    "total_people": 500,
    "meals_per_day": 2,
    "total_portions_per_day": 1000,
    "start_date": "2026-01-01",
    "end_date": "2026-12-31",
    "is_active": true
  },
  "message": "Kebutuhan penerima manfaat berhasil dibuat"
}
```

---

### **4. Update Recipient Need** ✅ **MITRA ONLY**

**Endpoint:** `PUT /api/recipient-needs/{id}`

**Request Body:**
```json
{
  "total_people": 600,
  "meals_per_day": 3,
  "is_active": false
}
```

**Validasi:**
- Hanya MITRA yang punya akses
- SPPG harus milik MITRA yang login

---

### **5. Delete Recipient Need** ✅ **MITRA ONLY**

**Endpoint:** `DELETE /api/recipient-needs/{id}`

**Proses:**
- Soft delete (set `is_active = false` dan `deleted_at`)
- Data tetap ada untuk histori & laporan

---

### **6. Get Summary (Total Portions)**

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

### **7. Get Recipient Types**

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

### **Policy Implementation:**

**File:** `app/Http/Controllers/RecipientNeedController.php`

**Method `canAccessRecipientNeed()`:**
```php
private function canAccessRecipientNeed($user, RecipientNeed $recipientNeed): bool
{
    // Super Admin can access all
    if ($user->isSuperAdmin()) {
        return true;
    }

    // MITRA: Check if SPPG belongs to their mitra
    if ($user->isMitra() && $user->mitra_id) {
        return $recipientNeed->sppg->mitra_id === $user->mitra_id;
    }

    // Admin SPPG: Check if SPPG matches
    if ($user->sppg_id) {
        return $recipientNeed->sppg_id === $user->sppg_id;
    }

    return false;
}
```

**Validasi di Controller:**
- **Create:** Validasi `sppg_id` milik MITRA
- **Update:** Validasi ownership sebelum update
- **Delete:** Validasi ownership sebelum delete
- **Read:** Filter berdasarkan ownership

---

## 📊 Query Rekap Total Porsi per SPPG

### **1. Total Portions per Day (Single SPPG)**

```php
use App\Services\RecipientNeedService;

$service = new RecipientNeedService();
$totalPortions = $service->getTotalPortionsPerDay($sppgId, Carbon::today());
// Returns: 2000 (total porsi per hari)
```

### **2. Total Portions by Type**

```php
$portionsByType = $service->getTotalPortionsByType($sppgId, Carbon::today());
// Returns: [
//   'sd' => ['total_portions' => 1000, 'total_people' => 500],
//   'smp' => ['total_portions' => 600, 'total_people' => 300],
// ]
```

### **3. Summary for MITRA (All SPPGs)**

```php
$summary = $service->getSummaryForMitra($mitraId, Carbon::today());
// Returns: Array of summaries per SPPG
```

### **4. Total Portions for Date Range**

```php
$portions = $service->getTotalPortionsForDateRange(
    $sppgId,
    Carbon::parse('2026-01-01'),
    Carbon::parse('2026-01-31')
);
// Returns: ['2026-01-01' => 2000, '2026-01-02' => 2000, ...]
```

### **5. Raw Query Example**

```php
// Total porsi per hari untuk SPPG tertentu (hanya yang aktif saat ini)
$totalPortions = RecipientNeed::where('sppg_id', $sppgId)
    ->currentlyActive()
    ->where('start_date', '<=', Carbon::today())
    ->where(function ($query) {
        $query->whereNull('end_date')
              ->orWhere('end_date', '>=', Carbon::today());
    })
    ->sum(DB::raw('total_people * meals_per_day'));
```

---

## 🔗 Integrasi dengan Menu Plan & Shopping List

### **Best Practices:**

#### **1. Gunakan Data untuk Menu Plan**

```php
// Di MenuPlanService atau ShoppingListService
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

#### **4. Historical Data untuk Laporan**

```php
// Gunakan data historis untuk analisis
$needs = RecipientNeed::where('sppg_id', $sppgId)
    ->whereBetween('start_date', [$startDate, $endDate])
    ->get();

// Analisis trend kebutuhan
```

---

## 📝 Contoh Penggunaan

### **Skenario 1: MITRA Input Kebutuhan SPPG**

1. **MITRA login** → `mitra@sppg.test`
2. **Pilih SPPG** → SPPG Jakarta Selatan (milik MITRA)
3. **Input kebutuhan:**
   - Type: SD
   - Jumlah orang: 500
   - Makan per hari: 2
   - Periode: 2026-01-01 sampai 2026-12-31
4. **Simpan** → Total porsi: 1000 porsi/hari

### **Skenario 2: Admin SPPG Lihat Kebutuhan**

1. **Admin SPPG login** → `admin-sppg1@sppg.test` (SPPG Jakarta Selatan)
2. **Lihat kebutuhan** → Hanya lihat kebutuhan SPPG Jakarta Selatan
3. **Tidak bisa** edit/hapus (read-only)

### **Skenario 3: Generate Menu Plan**

1. **Admin SPPG** generate menu plan
2. **System** ambil total porsi dari `RecipientNeedService`
3. **System** generate shopping list berdasarkan total porsi
4. **System** hitung kebutuhan bahan baku

---

## ✅ Checklist Implementasi

- [x] Migration `create_recipient_needs_table`
- [x] Model `RecipientNeed` dengan soft delete
- [x] Controller `RecipientNeedController` dengan authorization
- [x] Routes dengan middleware `role:mitra` untuk CRUD
- [x] Service `RecipientNeedService` untuk query rekap
- [x] Relationship di model `Sppg`
- [x] Helper methods di model `User` untuk check ownership
- [x] Validasi MITRA ownership SPPG
- [x] Soft delete (tidak hard delete)

---

## 🚀 Cara Menggunakan

### **1. Run Migration**

```bash
php artisan migrate
```

### **2. Test API**

```bash
# Login sebagai MITRA
POST /api/auth/login
{
  "email": "mitra@sppg.test",
  "password": "password"
}

# Create recipient need
POST /api/recipient-needs
{
  "sppg_id": 1,
  "recipient_type": "sd",
  "total_people": 500,
  "meals_per_day": 2,
  "start_date": "2026-01-01",
  "end_date": "2026-12-31"
}

# Get summary
GET /api/recipient-needs/summary?sppg_id=1
```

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

## 📊 Contoh Query Rekap

### **Total Porsi per Hari (Aktif Saat Ini)**

```php
$totalPortions = RecipientNeed::where('sppg_id', $sppgId)
    ->currentlyActive()
    ->sum(DB::raw('total_people * meals_per_day'));
```

### **Total Porsi per Type**

```php
$portionsByType = RecipientNeed::where('sppg_id', $sppgId)
    ->currentlyActive()
    ->select('recipient_type', DB::raw('SUM(total_people * meals_per_day) as total'))
    ->groupBy('recipient_type')
    ->get();
```

### **Total Porsi untuk Periode**

```php
$portions = RecipientNeed::where('sppg_id', $sppgId)
    ->where('is_active', true)
    ->where('start_date', '<=', $endDate)
    ->where(function ($q) use ($startDate) {
        $q->whereNull('end_date')
          ->orWhere('end_date', '>=', $startDate);
    })
    ->sum(DB::raw('total_people * meals_per_day'));
```

---

**Status:** ✅ **IMPLEMENTASI LENGKAP**

**Last Updated:** 2026-01-23

