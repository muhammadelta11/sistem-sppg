# Setup OCR Service untuk Ekstraksi Invoice Otomatis

## Overview

Sistem SPPG MBG sekarang mendukung ekstraksi data invoice otomatis dari foto nota belanja menggunakan OCR (Optical Character Recognition). Saat ini menggunakan **OCR.space API** sebagai provider default.

## Fitur

- ✅ Ekstraksi nomor invoice otomatis
- ✅ Ekstraksi nama supplier
- ✅ Ekstraksi tanggal invoice dan jatuh tempo
- ✅ Ekstraksi total amount
- ✅ Ekstraksi item-item pembelian (jika terdeteksi)
- ✅ Auto-fill form pembelian dengan data yang diekstrak

## Setup OCR.space API

### 1. Daftar Akun OCR.space

1. Kunjungi: https://ocr.space/ocrapi
2. Klik "Sign Up" untuk membuat akun gratis
3. Setelah login, buka halaman "API Key"
4. Copy API key Anda

### 2. Konfigurasi Environment

Tambahkan ke file `.env`:

```env
# OCR Configuration
OCR_ENABLED=true
OCR_PROVIDER=ocr_space
OCR_SPACE_API_KEY=your_api_key_here
OCR_SPACE_API_URL=https://api.ocr.space/parse/image
```

### 3. Test OCR

Setelah konfigurasi, test dengan upload foto invoice di halaman Purchase. Sistem akan otomatis:
- Mengekstrak data dari foto
- Mengisi form dengan data yang ditemukan
- Menampilkan data yang diekstrak untuk review

## Limitasi OCR.space Free Tier

- **25,000 requests per bulan** (gratis)
- **Max file size: 1 MB** (untuk free tier)
- **Processing time: ~2-5 detik**

Jika perlu lebih banyak, upgrade ke paid plan di https://ocr.space/ocrapi/freekey

## Alternatif Provider

Sistem juga mendukung provider lain (perlu implementasi tambahan):

### Google Cloud Vision API

```env
OCR_ENABLED=true
OCR_PROVIDER=google_vision
GOOGLE_VISION_API_KEY=your_key
GOOGLE_VISION_PROJECT_ID=your_project_id
```

**Keuntungan:**
- Akurasi sangat tinggi
- Support banyak bahasa
- Fast processing

**Kekurangan:**
- Perlu setup Google Cloud account
- Biaya per request (lebih mahal)

### AWS Textract

```env
OCR_ENABLED=true
OCR_PROVIDER=aws_textract
AWS_TEXTRACT_ACCESS_KEY_ID=your_key
AWS_TEXTRACT_SECRET_ACCESS_KEY=your_secret
AWS_TEXTRACT_REGION=us-east-1
```

**Keuntungan:**
- Akurasi tinggi
- Support structured data extraction
- Good for invoices

**Kekurangan:**
- Perlu setup AWS account
- Biaya per request

## Cara Menggunakan

### 1. Upload Foto Nota

Di halaman **Purchases** → **Tambah Pembelian**:
1. Upload foto nota belanja
2. Sistem akan otomatis memproses OCR
3. Data yang diekstrak akan muncul di form (jika berhasil)

### 2. Review Data yang Diekstrak

Setelah OCR selesai:
- Nomor invoice akan otomatis terisi
- Supplier akan otomatis terdeteksi (jika nama cocok)
- Tanggal dan total akan terisi jika terdeteksi

### 3. Manual Correction

Jika data yang diekstrak tidak akurat:
- Edit manual di form
- Data OCR hanya sebagai bantuan, bukan pengganti validasi manual

## Troubleshooting

### OCR tidak berjalan

**Check:**
1. `OCR_ENABLED=true` di `.env`
2. `OCR_PROVIDER=ocr_space` di `.env`
3. `OCR_SPACE_API_KEY` sudah diisi
4. File foto tidak terlalu besar (max 5MB untuk upload, 1MB untuk OCR.space free tier)

### Data tidak akurat

**Solusi:**
- Pastikan foto jelas dan tidak blur
- Pastikan teks terlihat jelas
- Format invoice standar lebih mudah diekstrak
- Gunakan foto dengan resolusi tinggi

### Error "API key invalid"

**Solusi:**
- Pastikan API key benar
- Check apakah API key masih aktif di OCR.space dashboard
- Free tier memiliki limit, check apakah sudah habis

## API Endpoint

### Process OCR

```
POST /api/purchases/process-ocr
Content-Type: multipart/form-data

Parameters:
- photo: file (required, image, max 5MB)
- supplier_id: integer (optional)

Response:
{
  "success": true,
  "message": "OCR processing completed",
  "data": {
    "success": true,
    "data": {
      "invoice_number": "INV-20240122-001",
      "supplier_name": "UD Sayur Segar",
      "date": "2024-01-22",
      "due_date": "2024-02-05",
      "total_amount": 1500000,
      "items": [...],
      "raw_text": "..."
    },
    "supplier_id": 1
  }
}
```

## Catatan Penting

1. **OCR tidak 100% akurat** - Selalu review dan validasi data yang diekstrak
2. **Privacy** - Foto invoice dikirim ke OCR.space API, pastikan sesuai dengan kebijakan privasi Anda
3. **Cost** - Monitor penggunaan API untuk menghindari biaya tak terduga
4. **Fallback** - Jika OCR gagal, user tetap bisa input manual

## Support

Jika ada masalah dengan OCR:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Check OCR.space dashboard untuk usage dan errors
3. Test dengan foto invoice yang jelas terlebih dahulu
