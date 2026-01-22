# 📊 Perbedaan Admin SPPG vs Pimpinan SPPG

## 🎯 Perbedaan Utama

### **Admin SPPG** (Master Controller)
**Tugas & Tanggung Jawab:**
- ✅ **Operasional Harian**: Mengelola seluruh operasional sistem
- ✅ **Master Data**: Mengelola bahan baku, supplier, instansi, penerima manfaat
- ✅ **Setup & Konfigurasi**: Setup menu plan, generate shopping list, konfigurasi sistem
- ✅ **User Management**: Membuat dan mengelola user dalam SPPG mereka
- ✅ **Input Data**: Input pembelian, invoice, stok, dll
- ✅ **Monitoring Operasional**: Monitor semua aktivitas harian

**Akses:**
- Full access ke semua fitur operasional
- Bisa create, update, delete data
- Bisa manage users
- Bisa setup dan konfigurasi

**Dashboard:**
- `/admin-dashboard` - Dashboard operasional dengan quick actions untuk semua fitur

---

### **Pimpinan SPPG** (Decision Maker)
**Tugas & Tanggung Jawab:**
- ✅ **Monitoring & Oversight**: Melihat overview seluruh sistem (read-only)
- ✅ **Approval**: Menyetujui/menolak transaksi besar (invoice, pembayaran besar)
- ✅ **Evaluasi**: Review laporan, analisis performa, evaluasi efisiensi
- ✅ **Pengawasan**: Monitor apakah operasional berjalan sesuai SOP
- ✅ **Decision Making**: Membuat keputusan strategis berdasarkan data

**Akses:**
- Read-only untuk sebagian besar data
- Approval untuk transaksi besar
- Full access ke laporan dan evaluasi
- Tidak bisa create/update/delete data operasional
- Tidak bisa manage users

**Dashboard:**
- `/pimpinan-dashboard` - Dashboard monitoring dengan:
  - Overview statistics
  - Pending approvals
  - Recent activities (read-only)
  - Alerts & warnings
  - Quick access ke laporan & evaluasi

---

## 📋 Perbandingan Detail

| Aspek | Admin SPPG | Pimpinan SPPG |
|-------|------------|---------------|
| **Fokus** | Operasional Harian | Monitoring & Decision Making |
| **Akses Data** | Full (CRUD) | Read-only + Approval |
| **Master Data** | ✅ Create/Update/Delete | ❌ Read-only |
| **User Management** | ✅ Full access | ❌ Tidak bisa |
| **Input Data** | ✅ Bisa input semua | ❌ Tidak bisa |
| **Approval** | ❌ Tidak perlu | ✅ Wajib untuk transaksi besar |
| **Laporan** | ✅ Bisa generate | ✅ Bisa lihat & analisis |
| **Evaluasi** | ✅ Bisa lihat | ✅ Full access |
| **Konfigurasi** | ✅ Bisa setup | ❌ Tidak bisa |

---

## 🔄 Alur Kerja

### **Admin SPPG:**
1. Setup menu plan
2. Generate shopping list
3. Input pembelian
4. Manage stok
5. Manage users
6. Monitor operasional harian

### **Pimpinan SPPG:**
1. Review dashboard overview
2. Approve/reject transaksi besar
3. Review laporan bulanan
4. Evaluasi performa
5. Buat keputusan strategis

---

## 💡 Kesimpulan

**Admin SPPG** = **Operator** (yang menjalankan sistem sehari-hari)
**Pimpinan SPPG** = **Supervisor** (yang mengawasi dan membuat keputusan)

**Analoginya:**
- Admin SPPG = Manager Operasional (yang kerja)
- Pimpinan SPPG = Direktur (yang approve & evaluasi)
