A. JUMLAH AKTOR DALAM SISTEM AI SPPG 
Total Aktor Utama: 8 Aktor 
Maybe ada 2 Human Actor dan System Actor. 
1
️. DAFTAR AKTOR (LENGKAP & RESMI) 
HUMAN ACTOR 
Aktor 
1 Admin SPPG 
Deskripsi 
: Mengelola seluruh sistem, master data, dan konfigurasi 
2 Petugas Dapur / Gudang : Input stok, pemakaian bahan, penerimaan barang 
3 Ahli Gizi / Nutrisionis 
: Menentukan standar gizi & validasi menu 
4 Bagian Keuangan 
: Verifikasi invoice, pembayaran, laporan keuangan 
5 Pimpinan / Kepala SPPG : Monitoring, approval, evaluasi 
6 Supplier 
: Mengirim invoice & data pengiriman 
SYSTEM ACTOR 
Aktor 
7 AI Engine 
Deskripsi 
: Prediksi stok, rekomendasi menu, analisis keuangan 
8 Sistem Eksternal : WhatsApp API, OCR, Bank / Payment Gateway 
==================================================================== 
B. USE CASE DIAGRAM – LEVEL GLOBAL (OVERVIEW) 
Sistem Utama: 
AI-Based SPPG Management System 
2
️. USE CASE UTAMA (LEVEL 1️) 
No Use Case Utama 
UC-01 : Kelola Data Stok 
UC-02 : Monitoring & Reminder Stok 
UC-03 : Kelola Supplier 
UC-04 : Kelola Invoice Supplier 
UC-05 : Pengelompokan Penerima Manfaat 
UC-06 : Penyusunan Menu Berbasis Gizi 
UC-07 : Distribusi & Konsumsi Bahan 
UC-08 : Pencatatan Keuangan 
UC-09 : Penyusunan Neraca & Laporan 
UC-10 : Notifikasi & Alert 
UC-11 : Approval & Pengawasan 
UC-12 : Analisis & Rekomendasi AI 
C. USE CASE DIAGRAM – BREAKDOWN DETAIL (LEVEL 2️) 
UC-01️ Kelola Data Stok 
Aktor: Petugas Dapur, Admin 
• Input stok awal 
• Update stok masuk 
• Update stok keluar 
• Koreksi stok 
• Lihat histori stok 
UC-02️ Monitoring & Reminder Stok 
Aktor: AI Engine, Admin 
• Hitung konsumsi harian 
• Prediksi tanggal habis 
• Tentukan safety stock 
• Kirim reminder otomatis 
<<include>> UC-10 Notifikasi 
UC-03 Kelola Supplier 
Aktor: Admin 
• Tambah supplier 
• Update kontrak harga 
• Set lead time 
• Aktif/nonaktif supplier 
UC-04 Kelola Invoice Supplier 
Aktor: Supplier, Keuangan, AI Engine 
Sub Use Case: 
• Upload invoice 
• OCR invoice 
• Validasi invoice vs PO 
• Tandai status (Unpaid / Due / Paid) 
• Reminder jatuh tempo 
<<include>> UC-10 
<<extend>> UC-11 (Approval) 
UC-05 Pengelompokan Penerima Manfaat 
Aktor: Admin, Ahli Gizi 
• Input data penerima 
• Klasifikasi (anak, balita, lansia, ibu hamil) 
• Set kondisi khusus (DM, HT, dll) 
UC-06 Penyusunan Menu Berbasis Gizi 
Aktor: Ahli Gizi, AI Engine 
Sub Use Case: 
• Hitung kebutuhan gizi 
• Cocokkan menu dengan stok 
• Hindari kontraindikasi 
• Generate menu harian 
<<include>> UC-12 Analisis AI 
UC-07 Distribusi & Konsumsi Bahan 
Aktor: Petugas Dapur 
• Catat produksi makanan 
• Catat pemakaian bahan 
• Update stok otomatis 
UC-08 Pencatatan Keuangan 
Aktor: Keuangan, AI Engine 
• Catat pembelian 
• Catat hutang supplier 
• Catat pembayaran 
• Sinkronisasi kas 
UC-09 Penyusunan Neraca & Laporan 
Aktor: Keuangan, Pimpinan 
• Neraca otomatis 
• Cash flow 
• Biaya per porsi 
• Laporan periodik 
UC-1️0 Notifikasi & Alert 
Aktor: AI Engine, Sistem Eksternal 
• Reminder stok 
• Reminder invoice 
• Alert anomali 
• Kirim WhatsApp / Dashboard 
UC-1️1️ Approval & Pengawasan 
Aktor: Pimpinan 
• Approve invoice 
• Approve pengadaan 
• Monitoring KPI 
UC-1️2️ Analisis & Rekomendasi AI 
Aktor: AI Engine 
• Prediksi kebutuhan bahan 
• Rekomendasi jumlah beli 
• Optimasi menu vs biaya 
• Deteksi pemborosan 
D. RELASI USE CASE (INCLUDE & EXTEND) 
Include (Wajib terjadi) 
• UC-02 → UC-10 
• UC-04 → UC-10 
• UC-06 → UC-12 
• UC-09 → UC-08 
Extend (Kondisional) 
• UC-04 → UC-11 
• UC-12 → UC-11 
E. JUMLAH TOTAL USE CASE 
Level 
Jumlah 
Use Case Utama : 12 
Sub Use Case : ±38 
Total Relasi 
: ±15 
Skala sistem: MENENGAH–BESAR (Enterprise-ready) 