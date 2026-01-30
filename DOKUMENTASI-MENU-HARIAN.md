# 📋 Dokumentasi Menu Harian - Ahli Gizi

## 🎯 Overview

Fitur **Menu Harian** memungkinkan Ahli Gizi untuk menginput menu harian per kategori penerima manfaat. Sistem akan menghitung total bahan baku otomatis berdasarkan jumlah penerima yang valid dari data MITRA.

---

## 📊 Struktur Database

### **1. Tabel: `daily_menus`**

```sql
CREATE TABLE daily_menus (
    id BIGINT UNSIGNED PRIMARY KEY,
    sppg_id BIGINT UNSIGNED NOT NULL,
    menu_date DATE NOT NULL COMMENT 'Tanggal menu',
    recipient_category ENUM(
        'paud', 'sd', 'smp', 'sma', 'smk', 'ma',
        'pesantren', 'lansia', 'ibu_hamil', 'anak_jalanan'
    ) NOT NULL COMMENT 'Kategori penerima manfaat',
    menu_name VARCHAR(255) NOT NULL COMMENT 'Nama menu',
    notes TEXT NULL COMMENT 'Catatan menu',
    created_by BIGINT UNSIGNED NULL COMMENT 'User yang membuat',
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    deleted_at TIMESTAMP NULL,
    
    FOREIGN KEY (sppg_id) REFERENCES sppgs(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_sppg_id (sppg_id),
    INDEX idx_menu_date (menu_date),
    INDEX idx_recipient_category (recipient_category),
    INDEX idx_sppg_date_category (sppg_id, menu_date, recipient_category)
);
```

### **2. Tabel: `daily_menu_raw_materials`**

```sql
CREATE TABLE daily_menu_raw_materials (
    id BIGINT UNSIGNED PRIMARY KEY,
    daily_menu_id BIGINT UNSIGNED NOT NULL,
    raw_material_id BIGINT UNSIGNED NOT NULL,
    quantity_per_portion DECIMAL(10,2) NOT NULL DEFAULT 0 COMMENT 'Jumlah bahan per porsi',
    unit VARCHAR(20) NOT NULL COMMENT 'Satuan (gram, kg, liter, ons, butir, dll)',
    total_quantity DECIMAL(12,2) NOT NULL DEFAULT 0 COMMENT 'Total bahan (calculated: quantity_per_portion * jumlah_penerima)',
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (daily_menu_id) REFERENCES daily_menus(id) ON DELETE CASCADE,
    FOREIGN KEY (raw_material_id) REFERENCES raw_materials(id) ON DELETE CASCADE,
    UNIQUE KEY unique_menu_material (daily_menu_id, raw_material_id),
    INDEX idx_daily_menu_id (daily_menu_id),
    INDEX idx_raw_material_id (raw_material_id)
);
```

---

## 🔄 User Flow CRUD (Ahli Gizi)

### **1. Input Menu Harian**

```
Login sebagai Ahli Gizi
  ↓
Akses Menu Plan → Tab "Menu Harian"
  ↓
Klik "Tambah Menu"
  ↓
Form Modal:
  - Pilih tanggal menu
  - Pilih kategori penerima (hanya yang jumlah > 0)
  - Input nama menu
  - Tambah bahan baku per porsi:
    * Pilih bahan baku
    * Input jumlah per porsi
    * Input satuan (gram, kg, liter, dll)
  - Tambah catatan (opsional)
  ↓
Klik "Simpan"
  ↓
Sistem hitung total bahan baku otomatis:
  total_quantity = quantity_per_portion × jumlah_penerima
  ↓
Data tersimpan
```

### **2. Edit Menu**

```
Tab "Menu Harian"
  ↓
Klik icon "Edit" pada menu
  ↓
Form Modal (pre-filled)
  ↓
Ubah data yang diperlukan
  ↓
Klik "Update"
  ↓
Sistem recalculate total bahan baku
  ↓
Data terupdate
```

### **3. Hapus Menu**

```
Tab "Menu Harian"
  ↓
Klik icon "Delete" pada menu
  ↓
Konfirmasi
  ↓
Menu dihapus (soft delete)
```

---

## 🔌 API Endpoints

### **1. Get Available Categories**

**Endpoint:** `GET /api/daily-menus/available-categories`

**Authorization:** Ahli Gizi, Admin SPPG

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "category": "sd",
      "label": "SD",
      "total_count": 500
    },
    {
      "category": "smp",
      "label": "SMP",
      "total_count": 300
    }
  ]
}
```

**Note:** Hanya kategori yang `total_count > 0` yang dikembalikan

---

### **2. List Daily Menus**

**Endpoint:** `GET /api/daily-menus`

**Query Parameters:**
- `date` - Filter by date
- `start_date` & `end_date` - Filter by date range
- `recipient_category` - Filter by category

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "sppg_id": 1,
      "menu_date": "2026-01-23",
      "recipient_category": "sd",
      "menu_name": "Nasi Goreng + Sayur",
      "notes": "Menu untuk siswa SD",
      "created_by": 5,
      "creator": {
        "id": 5,
        "name": "Ahli Gizi 1"
      },
      "raw_materials": [
        {
          "id": 1,
          "raw_material_id": 10,
          "raw_material": {
            "id": 10,
            "name": "Beras",
            "unit": "kg"
          },
          "quantity_per_portion": 0.2,
          "unit": "kg",
          "total_quantity": 100.00
        }
      ],
      "total_raw_materials": 100.00
    }
  ]
}
```

---

### **3. Create Daily Menu** ✅ **Ahli Gizi ONLY**

**Endpoint:** `POST /api/daily-menus`

**Request Body:**
```json
{
  "menu_date": "2026-01-23",
  "recipient_category": "sd",
  "menu_name": "Nasi Goreng + Sayur",
  "notes": "Menu untuk siswa SD",
  "raw_materials": [
    {
      "raw_material_id": 10,
      "quantity_per_portion": 0.2,
      "unit": "kg"
    },
    {
      "raw_material_id": 15,
      "quantity_per_portion": 1,
      "unit": "butir"
    }
  ]
}
```

**Validasi:**
- `recipient_category` harus memiliki `total_count > 0` di data MITRA
- `raw_materials` minimal 1 item
- `quantity_per_portion` >= 0

**Proses:**
1. Validasi kategori memiliki penerima > 0
2. Ambil jumlah penerima dari `mitra_recipient_requirements`
3. Hitung `total_quantity = quantity_per_portion × jumlah_penerima`
4. Simpan menu dan bahan baku

---

### **4. Update Daily Menu** ✅ **Ahli Gizi ONLY**

**Endpoint:** `PUT /api/daily-menus/{id}`

**Request Body:**
```json
{
  "menu_name": "Nasi Goreng Spesial",
  "raw_materials": [
    {
      "raw_material_id": 10,
      "quantity_per_portion": 0.25,
      "unit": "kg"
    }
  ]
}
```

**Proses:**
- Recalculate total bahan baku berdasarkan jumlah penerima terbaru

---

### **5. Delete Daily Menu** ✅ **Ahli Gizi ONLY**

**Endpoint:** `DELETE /api/daily-menus/{id}`

**Proses:**
- Soft delete (set `deleted_at`)

---

### **6. Get Raw Materials Summary**

**Endpoint:** `GET /api/daily-menus/raw-materials-summary`

**Query Parameters:**
- `date` - Filter by date
- `start_date` & `end_date` - Filter by date range
- `recipient_category` - Filter by category

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "raw_material_id": 10,
      "raw_material_name": "Beras",
      "unit": "kg",
      "total_quantity": 500.00,
      "categories": {
        "sd": 300.00,
        "smp": 200.00
      }
    }
  ]
}
```

---

## 📊 Query Perhitungan Total Bahan Baku

### **1. Total Bahan Baku per Kategori (Hari Tertentu)**

```php
use App\Models\DailyMenuRawMaterial;

$total = DailyMenuRawMaterial::whereHas('dailyMenu', function ($q) use ($sppgId, $date, $category) {
    $q->where('sppg_id', $sppgId)
      ->whereDate('menu_date', $date)
      ->where('recipient_category', $category);
})
->sum('total_quantity');
```

### **2. Total Bahan Baku per Hari**

```php
$total = DailyMenuRawMaterial::whereHas('dailyMenu', function ($q) use ($sppgId, $date) {
    $q->where('sppg_id', $sppgId)
      ->whereDate('menu_date', $date);
})
->sum('total_quantity');
```

### **3. Total Bahan Baku per Minggu**

```php
$startDate = Carbon::now()->startOfWeek();
$endDate = Carbon::now()->endOfWeek();

$total = DailyMenuRawMaterial::whereHas('dailyMenu', function ($q) use ($sppgId, $startDate, $endDate) {
    $q->where('sppg_id', $sppgId)
      ->whereBetween('menu_date', [$startDate, $endDate]);
})
->sum('total_quantity');
```

### **4. Total Bahan Baku per Kategori (Minggu)**

```php
$summary = DailyMenuRawMaterial::whereHas('dailyMenu', function ($q) use ($sppgId, $startDate, $endDate) {
    $q->where('sppg_id', $sppgId)
      ->whereBetween('menu_date', [$startDate, $endDate]);
})
->select([
    'daily_menu_raw_materials.*',
    DB::raw('SUM(total_quantity) as total')
])
->groupBy('raw_material_id', 'daily_menu_id')
->with(['dailyMenu', 'rawMaterial'])
->get()
->groupBy(function ($item) {
    return $item->dailyMenu->recipient_category;
});
```

---

## 📋 Laporan untuk Admin SPPG

### **1. Menu Harian per Kategori**

**Query:**
```php
$menus = DailyMenu::where('sppg_id', $sppgId)
    ->whereDate('menu_date', $date)
    ->with(['rawMaterials.rawMaterial', 'creator'])
    ->get()
    ->groupBy('recipient_category');
```

**Output:**
```
Tanggal: 23 Januari 2026

Kategori: SD (500 penerima)
- Menu: Nasi Goreng + Sayur
  - Beras: 100 kg (0.2 kg × 500)
  - Telur: 500 butir (1 butir × 500)
  - Sayur: 75 kg (0.15 kg × 500)

Kategori: SMP (300 penerima)
- Menu: Nasi Putih + Ayam
  - Beras: 60 kg (0.2 kg × 300)
  - Ayam: 30 kg (0.1 kg × 300)
```

---

### **2. Total Bahan Baku per Kategori**

**Query:**
```php
$summary = DailyMenuRawMaterial::whereHas('dailyMenu', function ($q) use ($sppgId, $date) {
    $q->where('sppg_id', $sppgId)
      ->whereDate('menu_date', $date);
})
->with(['dailyMenu', 'rawMaterial'])
->get()
->groupBy(function ($item) {
    return $item->dailyMenu->recipient_category;
})
->map(function ($items, $category) {
    return [
        'category' => $category,
        'materials' => $items->groupBy('raw_material_id')->map(function ($materials) {
            return [
                'raw_material' => $materials->first()->rawMaterial->name,
                'unit' => $materials->first()->unit,
                'total' => $materials->sum('total_quantity')
            ];
        })->values()
    ];
});
```

**Output:**
```
Kategori: SD
- Beras: 100 kg
- Telur: 500 butir
- Sayur: 75 kg

Kategori: SMP
- Beras: 60 kg
- Ayam: 30 kg
```

---

### **3. Total Bahan Baku Keseluruhan**

**Query:**
```php
$total = DailyMenuRawMaterial::whereHas('dailyMenu', function ($q) use ($sppgId, $date) {
    $q->where('sppg_id', $sppgId)
      ->whereDate('menu_date', $date);
})
->select('raw_material_id', 'unit', DB::raw('SUM(total_quantity) as total'))
->groupBy('raw_material_id', 'unit')
->with('rawMaterial')
->get();
```

**Output:**
```
Total Bahan Baku - 23 Januari 2026:
- Beras: 160 kg (SD: 100 kg + SMP: 60 kg)
- Telur: 500 butir (SD: 500 butir)
- Sayur: 75 kg (SD: 75 kg)
- Ayam: 30 kg (SMP: 30 kg)
```

---

## 🔐 Authorization Rules

### **Ahli Gizi:**
- ✅ **Create** - Buat menu harian untuk kategori yang valid
- ✅ **Read** - Lihat semua menu harian SPPG mereka
- ✅ **Update** - Update menu harian mereka
- ✅ **Delete** - Hapus menu harian mereka
- ❌ **Tidak bisa** input menu untuk kategori yang jumlah penerimanya = 0

### **Admin SPPG:**
- ✅ **Read** - Lihat semua menu harian SPPG mereka
- ✅ **Read Summary** - Lihat total bahan baku harian/mingguan
- ❌ **Tidak bisa** Create/Update/Delete

### **MITRA:**
- ❌ **Tidak bisa** akses (hanya input jumlah penerima)

---

## 📋 Validasi Kategori

**Rule:**
- Menu hanya bisa diinput untuk kategori yang `total_count > 0` di `mitra_recipient_requirements`
- Jika kategori tidak memiliki penerima, kategori tidak muncul di dropdown
- Validasi dilakukan di backend sebelum menyimpan

**Contoh:**
```
MITRA input:
- SD: 500 penerima ✅
- SMP: 300 penerima ✅
- SMA: 0 penerima ❌

Ahli Gizi bisa input menu untuk:
- SD ✅
- SMP ✅
- SMA ❌ (tidak muncul di dropdown)
```

---

## 🔢 Perhitungan Otomatis

### **Formula:**

```
total_quantity = quantity_per_portion × jumlah_penerima
```

**Contoh:**
```
Menu: Nasi Goreng untuk SD
Kategori: SD
Jumlah Penerima: 500 orang
Bahan Baku:
- Beras: 0.2 kg/porsi
  → Total: 0.2 × 500 = 100 kg
- Telur: 1 butir/porsi
  → Total: 1 × 500 = 500 butir
- Sayur: 0.15 kg/porsi
  → Total: 0.15 × 500 = 75 kg
```

---

## 📊 Satuan Bahan Baku

**Fleksibel:**
- `gram`, `kg` (berat)
- `liter`, `ml` (volume)
- `ons`, `kuintal` (berat tradisional)
- `butir`, `buah`, `ikat` (satuan)
- Custom satuan lainnya

**Contoh:**
- Nasi: `200 gram` per porsi
- Minyak: `0.05 liter` per porsi
- Telur: `1 butir` per porsi
- Sayur: `150 gram` per porsi

---

## ✅ Checklist Implementasi

- [x] Migration `create_daily_menus_table`
- [x] Migration `create_daily_menu_raw_materials_table`
- [x] Model `DailyMenu` dengan relationships
- [x] Model `DailyMenuRawMaterial` dengan relationships
- [x] Controller `DailyMenuController` dengan validasi
- [x] Validasi kategori hanya yang jumlah > 0
- [x] Perhitungan total bahan baku otomatis
- [x] Routes dengan middleware `role:ahli-gizi` untuk CRUD
- [x] Halaman Vue `DailyMenus.vue` untuk Ahli Gizi
- [x] Tab "Menu Harian" di halaman Menus.vue
- [x] Summary cards (total menu, total bahan baku)
- [x] Form input menu dengan bahan baku
- [x] Preview total bahan baku sebelum simpan
- [x] Relationship di model Sppg

---

## 🚀 Cara Menggunakan

### **1. Run Migration**

```bash
php artisan migrate
```

### **2. Input Jumlah Penerima (MITRA)**

1. Login sebagai MITRA
2. Tab "Manage Kebutuhan"
3. Input jumlah per kategori
4. Simpan

### **3. Input Menu Harian (Ahli Gizi)**

1. Login sebagai Ahli Gizi
2. Menu Plan → Tab "Menu Harian"
3. Klik "Tambah Menu"
4. Pilih tanggal & kategori
5. Input menu & bahan baku
6. Simpan

### **4. Lihat Laporan (Admin SPPG)**

1. Login sebagai Admin SPPG
2. Menu Plan → Tab "Menu Harian"
3. Lihat menu & total bahan baku

---

**Status:** ✅ **IMPLEMENTASI LENGKAP**

**Last Updated:** 2026-01-23

