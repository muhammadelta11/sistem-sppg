# Quick Fix - Migration Duplicate Table

## Solusi Cepat

### Opsi 1: Fresh Migration (Development - Hapus Semua Data)

```bash
php artisan migrate:fresh
php artisan db:seed --class=RoleSeeder
```

**⚠️ WARNING:** Ini akan menghapus semua data di database!

---

### Opsi 2: Mark Migration as Run (Jika Tabel Sudah Benar)

Jika tabel sudah ada dan strukturnya benar, mark migration sebagai sudah dijalankan:

```bash
php artisan tinker
```

Lalu jalankan:
```php
// Mark migrations yang sudah ada
$migrations = [
    '2024_01_01_000027_create_beneficiary_categories_table',
    '2024_01_01_000028_create_health_conditions_table',
    '2024_01_01_000029_create_beneficiaries_table',
];

$batch = DB::table('migrations')->max('batch') ?? 0;
$batch++;

foreach ($migrations as $migration) {
    if (!DB::table('migrations')->where('migration', $migration)->exists()) {
        DB::table('migrations')->insert([
            'migration' => $migration,
            'batch' => $batch
        ]);
    }
}

exit
```

Lalu jalankan:
```bash
php artisan migrate
```

---

### Opsi 3: Drop Tabel Manual (Jika Struktur Salah)

Jika struktur tabel salah, drop manual via phpMyAdmin atau MySQL:

```sql
DROP TABLE IF EXISTS beneficiary_health_conditions;
DROP TABLE IF EXISTS beneficiaries;
DROP TABLE IF EXISTS beneficiary_categories;
DROP TABLE IF EXISTS health_conditions;
```

Lalu:
```bash
php artisan migrate
```

---

## ✅ Migration Sudah Diperbaiki

Saya sudah menambahkan check `Schema::hasTable()` di migration:
- `create_beneficiary_categories_table.php` ✅
- `create_health_conditions_table.php` ✅
- `create_beneficiaries_table.php` ✅

Sekarang migration akan skip jika tabel sudah ada.

---

## Rekomendasi

**Untuk Development:**
```bash
php artisan migrate:fresh
php artisan db:seed --class=RoleSeeder
```

**Untuk Production (ada data penting):**
Gunakan Opsi 2 untuk mark migration as run, lalu lanjutkan migrate.
