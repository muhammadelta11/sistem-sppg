# 💰 Alur Keuangan Sistem SPPG

## 📋 Ringkasan Alur

Sistem SPPG memiliki beberapa alur keuangan yang melibatkan berbagai role. Berikut adalah penjelasan lengkap tentang siapa yang mengajukan dan siapa yang approve.

---

## 🔄 Alur 1: Pembelian (Purchase) → Invoice → Pembayaran

### **1.1. Pembuatan Purchase (Pembelian)**

**Yang Mengajukan:**
- **Mitra** (role: `mitra`) - Input pembelian dengan foto nota
- **Admin SPPG** (role: `admin-sppg`) - Bisa input pembelian
- **Admin** (role: `admin`) - Bisa input pembelian

**Proses:**
1. User input data pembelian:
   - Supplier
   - Tanggal pembelian
   - Items (bahan baku, quantity, harga)
   - Upload foto nota belanja (optional, dengan OCR)
2. Sistem otomatis:
   - Generate `purchase_number`
   - Update stok bahan baku
   - Generate **Invoice otomatis** (status: `draft`)
   - Mark shopping list sebagai purchased

**Status Purchase:** `completed` (langsung, tidak perlu approval)

---

### **1.2. Invoice (Tagihan dari Supplier)**

**Yang Membuat:**
- **Sistem otomatis** - Generate dari Purchase
- Status awal: `draft`

**Status Invoice:**
- `draft` - Baru dibuat, belum dikirim
- `sent` - Sudah dikirim ke supplier (atau dianggap perlu dibayar)
- `paid` - Sudah dibayar
- `overdue` - Jatuh tempo tapi belum dibayar
- `cancelled` - Dibatalkan

**Yang Bisa Verifikasi/Mark as Paid:**
- **Keuangan** (role: `keuangan`) - Verifikasi dan mark invoice sebagai paid
- **Admin SPPG** (role: `admin-sppg`) - Bisa mark as paid
- **Admin** (role: `admin`) - Bisa mark as paid

**Proses Verifikasi Pembayaran:**
1. Keuangan melihat invoice dengan status `sent` atau `overdue`
2. Setelah pembayaran dilakukan, Keuangan update:
   - `paid_amount` - Jumlah yang sudah dibayar
   - `status` - Otomatis jadi `paid` jika `paid_amount >= total_amount`
3. Sistem update `DailyBalance` (pengeluaran)

---

### **1.3. Approval untuk Pembayaran Besar**

**Sistem Approval (Opsional):**
- Jika invoice amount >= threshold (default: 10 juta), bisa request approval
- Approval type: `invoice`

**Yang Request Approval:**
- **Keuangan** - Request approval untuk invoice besar
- **Mitra** - Bisa request approval
- **Admin** - Bisa request approval

**Yang Approve:**
- **Admin SPPG** (role: `admin-sppg`) - Approve pembayaran besar
- **Admin** (role: `admin`) - Approve pembayaran besar
- **Keuangan** - Bisa approve jika diberi permission

**Flow Approval:**
1. Request approval → Status: `pending`
2. Approver review → Status: `approved` atau `rejected`
3. Jika approved, bisa lanjut pembayaran
4. Jika rejected, perlu revisi atau penjelasan

---

## 🔄 Alur 2: Penagihan ke Instansi (Billing)

### **2.1. Pembuatan Billing**

**Yang Mengajukan:**
- **SPPI** (role: `sppi`) - Generate billing untuk instansi
- **Admin SPPG** (role: `admin-sppg`) - Bisa generate billing
- **Admin** (role: `admin`) - Bisa generate billing

**Proses:**
1. Generate billing berdasarkan:
   - Institution (instansi)
   - Periode (start date - end date)
   - Total porsi yang dikirim
   - Tarif per porsi
2. Status awal: `draft`

**Status Billing:**
- `draft` - Baru dibuat, belum dikirim
- `sent` - Sudah dikirim ke instansi
- `paid` - Sudah dibayar instansi
- `overdue` - Jatuh tempo tapi belum dibayar
- `cancelled` - Dibatalkan

---

### **2.2. Verifikasi Pembayaran dari Instansi**

**Yang Verifikasi:**
- **Keuangan** (role: `keuangan`) - Verifikasi pembayaran dari instansi
- **Admin SPPG** (role: `admin-sppg`) - Bisa verifikasi
- **Admin** (role: `admin`) - Bisa verifikasi

**Proses:**
1. Instansi membayar billing
2. Keuangan update billing:
   - `paid_amount` - Jumlah yang diterima
   - `status` - Otomatis jadi `paid` jika `paid_amount >= total_amount`
3. Sistem update `DailyBalance` (pemasukan)

---

## 🔄 Alur 3: Neraca Keuangan (Daily Balance)

### **3.1. Saldo Awal (Opening Balance)**

**Yang Bisa Set:**
- **Keuangan** (role: `keuangan`) - Set saldo awal manual
- **Admin SPPG** (role: `admin-sppg`) - Bisa set saldo awal
- **Admin** (role: `admin`) - Bisa set saldo awal

**Proses:**
1. Set saldo awal untuk tanggal tertentu
2. Sistem otomatis hitung:
   - `income` - Pemasukan (dari billing paid)
   - `expense` - Pengeluaran (dari invoice paid)
   - `closing_balance` - Saldo akhir hari

---

### **3.2. Perhitungan Otomatis**

**Sistem Otomatis:**
- Hitung `income` dari billing yang status `paid`
- Hitung `expense` dari invoice yang status `paid`
- Update `closing_balance` = `opening_balance` + `income` - `expense`

---

## 📊 Ringkasan Role & Permission

### **Keuangan (role: `keuangan`)**
**Tugas Utama:**
- ✅ Verifikasi invoice dari supplier
- ✅ Mark invoice as paid
- ✅ Verifikasi pembayaran dari instansi (billing)
- ✅ Set saldo awal (opening balance)
- ✅ Monitor neraca keuangan
- ✅ Generate laporan keuangan
- ✅ Request approval untuk pembayaran besar

**Akses:**
- Dashboard Keuangan
- Invoice (view, verify, mark as paid)
- Billing (view, verify payment)
- Daily Balance (view, set opening balance)
- Reports (financial reports)
- Approvals (request, view)

---

### **Admin SPPG (role: `admin-sppg`)**
**Tugas Utama:**
- ✅ Full access ke semua fitur
- ✅ Approve pembayaran besar
- ✅ Set saldo awal
- ✅ Generate billing
- ✅ Input purchase

**Akses:**
- Semua fitur keuangan
- Approve/reject approval requests
- Manage users
- System configuration

---

### **Admin (role: `admin`)**
**Tugas Utama:**
- ✅ Full access (sama seperti Admin SPPG)
- ✅ Approve pembayaran besar
- ✅ Set saldo awal

**Akses:**
- Semua fitur keuangan
- Approve/reject approval requests

---

### **Mitra (role: `mitra`)**
**Tugas Utama:**
- ✅ Input purchase (pembelian)
- ✅ Upload foto nota belanja
- ✅ Request approval untuk pembayaran besar

**Akses:**
- Purchases (create, view)
- Invoices (view only)
- Daily Balance (view only)
- Request approval

**Tidak Bisa:**
- ❌ Mark invoice as paid
- ❌ Set saldo awal
- ❌ Approve approval requests

---

### **SPPI (role: `sppi`)**
**Tugas Utama:**
- ✅ Generate billing untuk instansi
- ✅ Input daily cooking records

**Akses:**
- Billing (create, view)
- Daily Cooking (create, view)
- Invoices (view only)

**Tidak Bisa:**
- ❌ Mark invoice as paid
- ❌ Verifikasi pembayaran billing
- ❌ Set saldo awal

---

## 🔐 Approval Workflow

### **Kapan Approval Diperlukan?**

Berdasarkan `ApprovalService::isApprovalRequired()`:
- Jika amount >= threshold (default: 10 juta), approval diperlukan
- Threshold bisa di-set per type (invoice, purchase, dll)

### **Flow Approval:**

```
1. Request Approval
   ├── Requester: Mitra/Keuangan/Admin
   ├── Type: invoice, purchase, procurement, other
   ├── Amount: Total amount
   └── Status: pending

2. Review Approval
   ├── Approver: Admin SPPG/Admin/Keuangan (jika punya permission)
   ├── Review: Lihat detail, notes, amount
   └── Decision: Approve atau Reject

3. Approval Result
   ├── Approved → Bisa lanjut proses (bayar invoice, dll)
   └── Rejected → Perlu revisi atau penjelasan
```

### **Notification:**
- Requester dapat notifikasi saat approval approved/rejected
- Approver dapat notifikasi saat ada request baru

---

## 📝 Contoh Skenario

### **Skenario 1: Pembelian Normal (< 10 juta)**

1. **Mitra** input purchase → Status: `completed`
2. Sistem generate invoice → Status: `draft`
3. Invoice otomatis jadi `sent` (atau manual oleh Admin)
4. **Keuangan** verifikasi dan mark as paid → Status: `paid`
5. Sistem update `DailyBalance` (expense)

**Tidak perlu approval** karena amount < threshold.

---

### **Skenario 2: Pembelian Besar (>= 10 juta)**

1. **Mitra** input purchase → Status: `completed`
2. Sistem generate invoice → Status: `draft`
3. Invoice amount = 15 juta (>= threshold)
4. **Keuangan** request approval → Approval status: `pending`
5. **Admin SPPG** review dan approve → Approval status: `approved`
6. **Keuangan** mark invoice as paid → Status: `paid`
7. Sistem update `DailyBalance` (expense)

**Perlu approval** karena amount >= threshold.

---

### **Skenario 3: Penagihan ke Instansi**

1. **SPPI** generate billing untuk instansi → Status: `draft`
2. **SPPI** atau **Admin** kirim billing → Status: `sent`
3. Instansi bayar
4. **Keuangan** verifikasi pembayaran → Update `paid_amount` → Status: `paid`
5. Sistem update `DailyBalance` (income)

---

## 🎯 Best Practices

1. **Verifikasi Sebelum Bayar:**
   - Keuangan harus verifikasi invoice sebelum mark as paid
   - Pastikan nota dan invoice match
   - Cek price difference dan usage difference notes

2. **Approval untuk Pembayaran Besar:**
   - Selalu request approval jika amount >= threshold
   - Approver harus review detail sebelum approve
   - Reject jika ada ketidaksesuaian

3. **Saldo Awal:**
   - Set saldo awal setiap awal bulan atau sesuai kebutuhan
   - Pastikan saldo awal akurat

4. **Monitoring:**
   - Monitor invoice overdue secara berkala
   - Monitor billing yang belum dibayar instansi
   - Review laporan keuangan secara rutin

---

## 📌 Catatan Penting

1. **Invoice otomatis dibuat** dari Purchase, tidak perlu input manual
2. **DailyBalance otomatis dihitung** dari invoice paid dan billing paid
3. **Approval system opsional** - hanya untuk amount >= threshold
4. **Role Keuangan** adalah role utama untuk verifikasi dan pembayaran
5. **Admin SPPG** adalah role utama untuk approve pembayaran besar

---

## 🔄 Diagram Alur

```
PURCHASE FLOW:
Mitra/Admin → Input Purchase → Auto Generate Invoice (draft)
                                    ↓
                            Invoice (sent) → Keuangan Verify → Mark as Paid
                                                                    ↓
                                                            Update DailyBalance

BILLING FLOW:
SPPI/Admin → Generate Billing (draft) → Send to Institution (sent)
                                                      ↓
                                            Institution Pay
                                                      ↓
                                            Keuangan Verify → Mark as Paid
                                                                    ↓
                                                            Update DailyBalance

APPROVAL FLOW (if amount >= threshold):
Requester → Request Approval (pending) → Approver Review → Approved/Rejected
                                                                    ↓
                                                            Continue Process
```

---

**Dokumen ini menjelaskan alur keuangan lengkap di sistem SPPG. Untuk pertanyaan lebih lanjut, silakan hubungi tim development.**
