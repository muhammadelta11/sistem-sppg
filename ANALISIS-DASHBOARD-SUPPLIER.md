# 🔍 Analisis Dashboard Supplier

## ❌ Masalah yang Ditemukan

### 1. **Endpoint Tidak Ada**
Dashboard supplier mencoba load data dari endpoint yang **TIDAK ADA**:

1. ❌ `/api/purchase-orders?supplier_id=...` - **TIDAK ADA**
2. ❌ `/api/supplier-price-queries?status=pending` - **TIDAK ADA**
3. ⚠️ `/api/invoices?supplier_id=...` - Ada tapi tidak filter untuk supplier role

### 2. **Controller Tidak Ada**
- ❌ `PurchaseOrderController` - **TIDAK ADA**
- ❌ `SupplierPriceQueryController` - **TIDAK ADA**
- ❌ `SupplierDashboardController` - **TIDAK ADA** (untuk statistics)

### 3. **Fitur yang Tidak Tersedia**
- ❌ Supplier tidak bisa lihat PO mereka
- ❌ Supplier tidak bisa response price queries
- ❌ Supplier tidak bisa update harga/stok
- ❌ Supplier tidak bisa lihat invoice mereka dengan filter
- ❌ Dashboard statistics tidak ada

### 4. **User Model Tidak Punya supplier_id**
- User model tidak punya relasi ke Supplier
- Supplier user tidak bisa di-identifikasi sebagai supplier tertentu

---

## ✅ Yang Perlu Dibuat

### 1. **PurchaseOrderController**
- `GET /api/purchase-orders` - List PO (filter by supplier_id untuk supplier)
- `GET /api/purchase-orders/{id}` - Detail PO
- `POST /api/purchase-orders/{id}/confirm` - Supplier confirm PO
- `POST /api/purchase-orders/{id}/reject` - Supplier reject PO

### 2. **SupplierPriceQueryController**
- `GET /api/supplier-price-queries` - List price queries untuk supplier
- `GET /api/supplier-price-queries/{id}` - Detail price query
- `POST /api/supplier-price-queries/{id}/respond` - Response price query

### 3. **SupplierDashboardController**
- `GET /api/supplier/statistics` - Dashboard statistics untuk supplier

### 4. **Update InvoiceController**
- Filter invoice by supplier_id untuk supplier role

### 5. **Update User Model**
- Tambahkan `supplier_id` field atau relasi ke Supplier

---

## 📋 Alur Supplier yang Seharusnya

### **1. Supplier Login**
- Supplier login dengan akun mereka
- Sistem identifikasi supplier_id dari user

### **2. Dashboard Supplier**
- Lihat PO yang dikirim ke mereka
- Lihat price queries yang perlu di-response
- Lihat invoice yang sudah dikirim
- Lihat pending payment

### **3. Purchase Orders**
- Lihat PO detail
- Confirm atau reject PO
- Update status PO

### **4. Price Queries**
- Lihat price queries dari sistem
- Response dengan harga dan stok tersedia
- Update harga produk

### **5. Invoices**
- Lihat invoice yang sudah dibuat (dari purchase)
- Track status pembayaran

---

## 🎯 Kesimpulan

**Dashboard supplier PERLU diperbaiki** karena:
1. ❌ Endpoint yang dipanggil tidak ada
2. ❌ Controller tidak ada
3. ❌ Fitur tidak tersedia
4. ❌ User model tidak punya supplier_id

**Perlu dibuat:**
1. PurchaseOrderController
2. SupplierPriceQueryController
3. SupplierDashboardController
4. Update User model dengan supplier_id
5. Update InvoiceController untuk filter supplier
6. Update routes untuk supplier endpoints
