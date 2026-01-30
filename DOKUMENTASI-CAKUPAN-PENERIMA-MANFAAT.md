# 📋 Dokumentasi Cakupan Penerima Manfaat - MITRA

## 🎯 Overview

Fitur **"Cakupan Penerima Manfaat"** adalah data global level MITRA yang mewakili total cakupan program milik MITRA secara keseluruhan (tidak terikat ke SPPG tertentu).

---

## 📊 Struktur Menu

### **Dashboard MITRA → Tab Manage**

```
Dashboard MITRA
└── Tab: Manage
    └── Card: "Manage Penerima Manfaat"
        └── Halaman: Manage Penerima Manfaat
            ├── Tab: "Kebutuhan per SPPG" (terikat ke sppg_id)
            └── Tab: "Cakupan Global MITRA" (terikat ke mitra_id) ← BARU
```

---

## 🔄 User Flow

### **1. Akses Menu**

```
Login sebagai MITRA
  ↓
Dashboard MITRA
  ↓
Tab "Manage"
  ↓
Klik "Manage Penerima Manfaat"
  ↓
Halaman Manage Penerima Manfaat
  ↓
Tab "Cakupan Global MITRA"
```

### **2. Input Data Cakupan Global**

```
Tab "Cakupan Global MITRA"
  ↓
Klik "Tambah Cakupan"
  ↓
Form Modal:
  - Pilih jenis penerima manfaat
  - Input jumlah total orang (global MITRA)
  - Input jumlah makan per hari
  - Pilih periode (start & end)
  - Set status aktif/nonaktif
  - Tambah catatan (opsional)
  ↓
Klik "Simpan"
  ↓
Data tersimpan & terikat ke mitra_id (TIDAK perlu pilih SPPG)
```

---

## 📊 Struktur Database

### **Tabel: `mitra_recipient_coverage`**

```sql
CREATE TABLE mitra_recipient_coverage (
    id BIGINT UNSIGNED PRIMARY KEY,
    mitra_id BIGINT UNSIGNED NOT NULL,
    recipient_type ENUM(
        'paud', 'tk', 'sd', 'smp', 'sma', 'smk',
        'pesantren', 'lansia', 'ibu_hamil', 'anak_jalanan'
    ),
    total_people INT NOT NULL DEFAULT 0 COMMENT 'Jumlah total orang',
    meals_per_day INT NOT NULL DEFAULT 1 COMMENT 'Jumlah makan per hari',
    start_date DATE NOT NULL COMMENT 'Periode mulai',
    end_date DATE NULL COMMENT 'Periode selesai (null = tidak terbatas)',
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    notes TEXT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    
    FOREIGN KEY (mitra_id) REFERENCES mitras(id) ON DELETE CASCADE,
    INDEX idx_mitra_id (mitra_id),
    INDEX idx_recipient_type (recipient_type),
    INDEX idx_is_active (is_active),
    INDEX idx_dates (start_date, end_date)
);
```

**Perbedaan dengan `recipient_needs`:**
- `mitra_recipient_coverage` → Terikat ke `mitra_id` (global level)
- `recipient_needs` → Terikat ke `sppg_id` (per SPPG)

---

## 🔌 API Endpoints

### **1. List Coverage (MITRA only)**

**Endpoint:** `GET /api/mitra-recipient-coverage`

**Query Parameters:**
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
      "mitra_id": 1,
      "recipient_type": "sd",
      "total_people": 2000,
      "meals_per_day": 2,
      "start_date": "2026-01-01",
      "end_date": "2026-12-31",
      "is_active": true,
      "notes": "Total siswa SD di semua SPPG",
      "total_portions_per_day": 4000
    }
  ]
}
```

---

### **2. Create Coverage** ✅ **MITRA ONLY**

**Endpoint:** `POST /api/mitra-recipient-coverage`

**Request Body:**
```json
{
  "recipient_type": "sd",
  "total_people": 2000,
  "meals_per_day": 2,
  "start_date": "2026-01-01",
  "end_date": "2026-12-31",
  "is_active": true,
  "notes": "Total siswa SD di semua SPPG"
}
```

**Note:** `mitra_id` otomatis diambil dari user yang login (tidak perlu diinput)

---

### **3. Update Coverage** ✅ **MITRA ONLY**

**Endpoint:** `PUT /api/mitra-recipient-coverage/{id}`

**Request Body:**
```json
{
  "total_people": 2500,
  "meals_per_day": 3
}
```

---

### **4. Delete Coverage** ✅ **MITRA ONLY**

**Endpoint:** `DELETE /api/mitra-recipient-coverage/{id}`

**Proses:**
- Soft delete (set `is_active = false` dan `deleted_at`)
- Data tetap ada untuk histori & laporan

---

### **5. Get Summary**

**Endpoint:** `GET /api/mitra-recipient-coverage/summary`

**Response:**
```json
{
  "success": true,
  "data": {
    "total_portions_per_day": 10000,
    "total_people": 5000,
    "total_records": 5
  }
}
```

---

## 🔐 Authorization Rules

### **MITRA:**
- ✅ **Create** - Buat cakupan global miliknya
- ✅ **Read** - Lihat cakupan global miliknya
- ✅ **Update** - Update cakupan global miliknya
- ✅ **Delete** - Soft delete cakupan global miliknya
- ❌ **Tidak bisa** akses cakupan MITRA lain

### **Admin SPPG:**
- ❌ **Tidak bisa** akses (hanya MITRA)

### **Super Admin:**
- ❌ **Tidak bisa** akses (hanya MITRA)

---

## 📋 Perbedaan: Kebutuhan vs Cakupan

| Aspek | Kebutuhan per SPPG | Cakupan Global MITRA |
|-------|-------------------|---------------------|
| **Tabel** | `recipient_needs` | `mitra_recipient_coverage` |
| **Terikat ke** | `sppg_id` | `mitra_id` |
| **Pilih SPPG** | ✅ Ya (harus pilih SPPG) | ❌ Tidak (global) |
| **Scope** | Per SPPG | Global MITRA |
| **Akses** | MITRA (CRUD), Admin SPPG (Read) | MITRA only (CRUD) |
| **Use Case** | Kebutuhan spesifik per SPPG | Total cakupan keseluruhan |

---

## 🔗 Best Practice: Distribusi ke SPPG

### **Konsep Distribusi (Future Enhancement):**

Data cakupan global MITRA dapat didistribusikan ke banyak SPPG:

```php
// Contoh: Distribusi cakupan global ke SPPG
$globalCoverage = MitraRecipientCoverage::where('mitra_id', $mitraId)
    ->currentlyActive()
    ->get();

// Distribusi ke setiap SPPG
foreach ($sppgs as $sppg) {
    foreach ($globalCoverage as $coverage) {
        // Hitung distribusi per SPPG (bisa berdasarkan proporsi, dll)
        $distributed = calculateDistribution($coverage, $sppg);
        
        // Create atau update recipient_needs per SPPG
        RecipientNeed::updateOrCreate([
            'sppg_id' => $sppg->id,
            'recipient_type' => $coverage->recipient_type,
        ], [
            'total_people' => $distributed['total_people'],
            'meals_per_day' => $coverage->meals_per_day,
            'start_date' => $coverage->start_date,
            'end_date' => $coverage->end_date,
        ]);
    }
}
```

### **Strategi Distribusi:**

1. **Equal Distribution:**
   - Total cakupan dibagi rata ke semua SPPG
   - `per_sppg = total_people / total_sppgs`

2. **Proportional Distribution:**
   - Distribusi berdasarkan proporsi (misal: kapasitas SPPG, jumlah user, dll)
   - `per_sppg = total_people * (sppg_capacity / total_capacity)`

3. **Manual Distribution:**
   - MITRA input manual per SPPG
   - Validasi: `sum(per_sppg) <= total_coverage`

---

## 📊 Contoh Penggunaan

### **Skenario 1: MITRA Input Cakupan Global**

1. **MITRA login** → `mitra@sppg.test`
2. **Dashboard MITRA** → Tab "Manage" → "Manage Penerima Manfaat"
3. **Tab "Cakupan Global MITRA"**
4. **Klik "Tambah Cakupan"**
5. **Input:**
   - Type: SD
   - Jumlah orang: 2000 (total semua SPPG)
   - Makan per hari: 2
   - Periode: 2026-01-01 sampai 2026-12-31
6. **Simpan** → Total porsi: 4000 porsi/hari (global)

### **Skenario 2: Distribusi ke SPPG (Future)**

1. **MITRA** set cakupan global: 2000 orang SD
2. **System** distribusi ke 4 SPPG:
   - SPPG 1: 500 orang
   - SPPG 2: 500 orang
   - SPPG 3: 500 orang
   - SPPG 4: 500 orang
3. **System** generate `recipient_needs` per SPPG

---

## ✅ Checklist Implementasi

- [x] Migration `create_mitra_recipient_coverage_table`
- [x] Model `MitraRecipientCoverage` dengan soft delete
- [x] Controller `MitraRecipientCoverageController` dengan authorization
- [x] Routes dengan middleware `role:mitra`
- [x] Tab "Cakupan Global MITRA" di halaman RecipientNeeds
- [x] Form modal untuk create/edit coverage
- [x] Summary card untuk total cakupan
- [x] Filters (jenis, status)
- [x] Soft delete (nonaktifkan)
- [x] Relationship di model Mitra

---

## 🚀 Cara Menggunakan

### **1. Run Migration**

```bash
php artisan migrate
```

### **2. Akses Menu**

1. Login sebagai MITRA
2. Dashboard MITRA → Tab "Manage"
3. Klik "Manage Penerima Manfaat"
4. Tab "Cakupan Global MITRA"

### **3. Input Data**

1. Klik "Tambah Cakupan"
2. Isi form (tidak perlu pilih SPPG)
3. Simpan

---

## 📊 Query Rekap

### **Total Cakupan Global MITRA:**

```php
use App\Models\MitraRecipientCoverage;

$totalCoverage = MitraRecipientCoverage::where('mitra_id', $mitraId)
    ->currentlyActive()
    ->sum(DB::raw('total_people * meals_per_day'));
```

### **Total Cakupan per Jenis:**

```php
$coverageByType = MitraRecipientCoverage::where('mitra_id', $mitraId)
    ->currentlyActive()
    ->select('recipient_type', DB::raw('SUM(total_people * meals_per_day) as total'))
    ->groupBy('recipient_type')
    ->get();
```

---

**Status:** ✅ **IMPLEMENTASI LENGKAP**

**Last Updated:** 2026-01-23

