# 📋 Dokumentasi Manage Kebutuhan - MITRA

## 🎯 Overview

Fitur **"Manage Kebutuhan"** adalah fitur sederhana untuk role MITRA untuk menginput jumlah penerima manfaat per kategori tanpa perlu memilih SPPG dan tanpa periode.

---

## 📊 Struktur Database

### **Tabel: `mitra_recipient_requirements`**

```sql
CREATE TABLE mitra_recipient_requirements (
    id BIGINT UNSIGNED PRIMARY KEY,
    mitra_id BIGINT UNSIGNED NOT NULL,
    recipient_category ENUM(
        'paud', 'sd', 'smp', 'sma', 'smk', 'ma',
        'pesantren', 'lansia', 'ibu_hamil', 'anak_jalanan'
    ),
    total_count INT NOT NULL DEFAULT 0 COMMENT 'Jumlah penerima manfaat',
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    
    FOREIGN KEY (mitra_id) REFERENCES mitras(id) ON DELETE CASCADE,
    UNIQUE KEY unique_mitra_category (mitra_id, recipient_category),
    INDEX idx_mitra_id (mitra_id),
    INDEX idx_recipient_category (recipient_category)
);
```

**Karakteristik:**
- **Unique Constraint:** 1 MITRA hanya punya 1 data per kategori
- **Soft Delete:** Tidak ada hard delete
- **Minimal:** Hanya jumlah, tidak ada periode atau SPPG

---

## 📋 Kategori Penerima Manfaat

| Category | Label |
|----------|-------|
| `paud` | PAUD |
| `sd` | SD |
| `smp` | SMP |
| `sma` | SMA |
| `smk` | SMK |
| `ma` | MA |
| `pesantren` | Pesantren |
| `lansia` | Lansia |
| `ibu_hamil` | Ibu Hamil |
| `anak_jalanan` | Anak Jalanan |

---

## 🔌 API Endpoints

### **1. Get All Requirements**

**Endpoint:** `GET /api/mitra-recipient-requirements`

**Authorization:** MITRA only

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "recipient_category": "sd",
      "category_label": "SD",
      "total_count": 500
    },
    {
      "id": null,
      "recipient_category": "smp",
      "category_label": "SMP",
      "total_count": 0
    }
  ]
}
```

**Note:** Semua kategori selalu dikembalikan, jika belum ada data maka `total_count = 0`

---

### **2. Update Single Requirement**

**Endpoint:** `PUT /api/mitra-recipient-requirements`

**Authorization:** MITRA only

**Request Body:**
```json
{
  "recipient_category": "sd",
  "total_count": 500
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "mitra_id": 1,
    "recipient_category": "sd",
    "total_count": 500
  },
  "message": "Kebutuhan berhasil disimpan"
}
```

**Proses:**
- Jika data belum ada → Create
- Jika data sudah ada → Update
- Menggunakan `updateOrCreate()` dengan unique constraint

---

### **3. Bulk Update (Update All)**

**Endpoint:** `POST /api/mitra-recipient-requirements/bulk-update`

**Authorization:** MITRA only

**Request Body:**
```json
{
  "requirements": [
    {
      "recipient_category": "paud",
      "total_count": 100
    },
    {
      "recipient_category": "sd",
      "total_count": 500
    },
    {
      "recipient_category": "smp",
      "total_count": 300
    }
  ]
}
```

**Response:**
```json
{
  "success": true,
  "message": "Semua kebutuhan berhasil disimpan"
}
```

**Proses:**
- Update atau create semua kategori sekaligus
- Menggunakan transaction untuk konsistensi

---

### **4. Get Summary**

**Endpoint:** `GET /api/mitra-recipient-requirements/summary`

**Authorization:** MITRA only

**Response:**
```json
{
  "success": true,
  "data": {
    "total_count": 1000,
    "categories_count": 5
  }
}
```

---

### **5. Get Categories**

**Endpoint:** `GET /api/mitra-recipient-requirements/categories`

**Response:**
```json
{
  "success": true,
  "data": {
    "paud": "PAUD",
    "sd": "SD",
    "smp": "SMP",
    "sma": "SMA",
    "smk": "SMK",
    "ma": "MA",
    "pesantren": "Pesantren",
    "lansia": "Lansia",
    "ibu_hamil": "Ibu Hamil",
    "anak_jalanan": "Anak Jalanan"
  }
}
```

---

## 🔐 Authorization Rules

### **MITRA:**
- ✅ **Read** - Lihat kebutuhan miliknya
- ✅ **Update** - Update kebutuhan miliknya
- ✅ **Bulk Update** - Update semua kategori sekaligus
- ❌ **Tidak bisa** akses kebutuhan MITRA lain

### **Admin SPPG:**
- ❌ **Tidak bisa** akses (hanya MITRA)

### **Super Admin:**
- ❌ **Tidak bisa** akses (hanya MITRA)

---

## 📊 Struktur Menu

### **Dashboard MITRA → Tab Manage**

```
Dashboard MITRA
└── Tab: Manage
    ├── Card: "Manage Penerima Manfaat"
    └── Card: "Manage Kebutuhan" ← BARU
        └── Halaman: Manage Kebutuhan
            └── Form sederhana dengan input per kategori
```

---

## 🎨 UI/UX

### **Halaman Manage Kebutuhan:**

1. **Header:**
   - Judul: "Manage Kebutuhan"
   - Deskripsi: "Input jumlah penerima manfaat per kategori"

2. **Summary Cards:**
   - Total Penerima (jumlah keseluruhan)
   - Kategori Terisi (berapa kategori yang sudah diisi)
   - Status (Ada Data / Belum Ada Data)

3. **Form:**
   - Grid 2 kolom (responsive)
   - Input number untuk setiap kategori
   - Label: Nama kategori (PAUD, SD, SMP, dll)
   - Placeholder: 0
   - Min: 0

4. **Actions:**
   - Button "Reset" - Reset ke nilai sebelumnya
   - Button "Simpan Semua" - Simpan semua kategori sekaligus

---

## 🔄 User Flow

### **1. Input Data**

```
Login sebagai MITRA
  ↓
Dashboard MITRA → Tab "Manage"
  ↓
Klik "Manage Kebutuhan"
  ↓
Halaman Manage Kebutuhan
  ↓
Input jumlah untuk setiap kategori
  ↓
Klik "Simpan Semua"
  ↓
Data tersimpan (updateOrCreate per kategori)
```

### **2. Update Data**

```
Halaman Manage Kebutuhan
  ↓
Ubah nilai di form
  ↓
Klik "Simpan Semua"
  ↓
Data terupdate
```

---

## 📝 Contoh Penggunaan

### **Skenario 1: Input Data Pertama Kali**

1. **MITRA login** → `mitra@sppg.test`
2. **Dashboard MITRA** → Tab "Manage" → "Manage Kebutuhan"
3. **Input jumlah:**
   - PAUD: 100
   - SD: 500
   - SMP: 300
   - SMA: 200
   - SMK: 150
   - MA: 100
   - Pesantren: 50
   - Lansia: 200
   - Ibu Hamil: 50
   - Anak Jalanan: 30
4. **Klik "Simpan Semua"**
5. **Data tersimpan** → Total: 1680 penerima

### **Skenario 2: Update Data**

1. **Buka halaman Manage Kebutuhan**
2. **Ubah SD dari 500 menjadi 600**
3. **Klik "Simpan Semua"**
4. **Data terupdate** → Total: 1780 penerima

---

## 🔒 Security Features

1. **Tenant Isolation:**
   - MITRA hanya bisa akses data miliknya
   - Validasi `mitra_id` di setiap operasi

2. **Soft Delete:**
   - Data tidak dihapus permanen
   - Tetap tersimpan untuk histori & laporan

3. **Unique Constraint:**
   - 1 MITRA hanya punya 1 data per kategori
   - Database level constraint

4. **Data Integrity:**
   - Foreign key constraint ke `mitras`
   - Cascade delete jika MITRA dihapus

---

## ✅ Checklist Implementasi

- [x] Migration `create_mitra_recipient_requirements_table`
- [x] Model `MitraRecipientRequirement` dengan soft delete
- [x] Controller `MitraRecipientRequirementController` dengan authorization
- [x] Routes dengan middleware `role:mitra`
- [x] Halaman Vue `ManageKebutuhan.vue` dengan UI sederhana
- [x] Card "Manage Kebutuhan" di tab Manage
- [x] Summary cards (total, kategori terisi, status)
- [x] Form input per kategori
- [x] Bulk update functionality
- [x] Reset functionality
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
3. Klik "Manage Kebutuhan"

### **3. Input Data**

1. Isi jumlah untuk setiap kategori
2. Klik "Simpan Semua"

---

## 📊 Query Examples

### **Get Total Count:**

```php
use App\Models\MitraRecipientRequirement;

$total = MitraRecipientRequirement::where('mitra_id', $mitraId)
    ->sum('total_count');
```

### **Get Count by Category:**

```php
$countByCategory = MitraRecipientRequirement::where('mitra_id', $mitraId)
    ->pluck('total_count', 'recipient_category')
    ->toArray();
```

---

## 🔗 Perbedaan dengan Fitur Lain

| Aspek | Manage Kebutuhan | Kebutuhan per SPPG | Cakupan Global |
|-------|------------------|-------------------|----------------|
| **Tabel** | `mitra_recipient_requirements` | `recipient_needs` | `mitra_recipient_coverage` |
| **Terikat ke** | `mitra_id` | `sppg_id` | `mitra_id` |
| **Pilih SPPG** | ❌ Tidak | ✅ Ya | ❌ Tidak |
| **Periode** | ❌ Tidak | ✅ Ya | ✅ Ya |
| **Data per kategori** | 1 data | Banyak data | Banyak data |
| **Fokus** | Jumlah sederhana | Detail per SPPG | Cakupan dengan periode |

---

**Status:** ✅ **IMPLEMENTASI LENGKAP**

**Last Updated:** 2026-01-23

