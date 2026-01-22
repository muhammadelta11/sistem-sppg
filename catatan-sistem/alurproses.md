A. PRINSIP ALUR CONTINUITAS ANTAR ROLE/AKTOR 
Setiap aktor: 
• Tidak berdiri sendiri 
• Selalu memicu / dipicu aktor lain 
• Berujung pada AI Engine sebagai pusat keputusan 
Prosesnya adalah : Trigger → Proses → Output → Aktor Berikutnya 
B. ALUR BERKESINAMBUNGAN PER AKTOR 
1
️. ADMIN SPPG (MASTER CONTROLLER) 
Alur Utama 
Trigger: Sistem pertama kali berjalan / data baru 
Alur: 
1. Input master data: 
o Jenis bahan 
o Satuan 
o Supplier 
o Akun keuangan 
2. Set parameter sistem: 
o Safety stock 
o Lead time supplier 
o Standar approval 
3. Aktivasi user & role 
Output: 
• Sistem siap operasional 
• Data valid untuk AI 
Dilanjutkan oleh: 
Petugas Dapur, Ahli Gizi, Keuangan, AI Engine 
2
️. PETUGAS DAPUR / GUDANG 
Alur Harian Operasional 
Trigger: Bahan masuk / Produksi makanan 
Alur: 
1. Terima bahan dari supplier 
2. Input stok masuk 
3. Produksi makanan harian 
4. Catat pemakaian bahan 
5. Update stok otomatis 
Output: 
• Stok real-time 
• Data konsumsi aktual 
Masuk ke: 
AI Engine (prediksi stok) 
Keuangan (nilai persediaan) 
3
️. AHLI GIZI / NUTRISIONIS 
Alur Perencanaan Menu 
Trigger: Data penerima manfaat & stok tersedia 
Alur: 
1. Input standar gizi per kategori 
2. Tetapkan larangan & preferensi 
3. Review menu AI 
4. Validasi / koreksi menu 
Output: 
• Menu final tervalidasi 
• Standar gizi tersimpan 
Masuk ke: 
Petugas Dapur (produksi) 
AI Engine (learning pola menu) 
4
️. BAGIAN KEUANGAN 
Alur Keuangan & Invoice 
Trigger: Invoice masuk / transaksi terjadi 
Alur: 
1. Terima invoice supplier 
2. Upload / verifikasi OCR 
3. Cocokkan dengan PO & stok masuk 
4. Tandai status hutang 
5. Proses pembayaran 
Output: 
• Hutang supplier update 
• Kas terpotong 
• Biaya tercatat 
Masuk ke: 
AI Engine (analisis biaya) 
Pimpinan (laporan) 
5
️. PIMPINAN / KEPALA SPPG 
Alur Pengawasan & Keputusan 
Trigger: Alert / laporan periodik 
Alur: 
1. Monitor dashboard: 
o Stok 
o Biaya 
o Neraca 
2. Terima alert: 
o Biaya naik 
o Stok kritis 
3. Approval: 
o Invoice besar 
o Pengadaan 
Output: 
• Keputusan strategis 
• Persetujuan sistem 
Masuk ke: 
Keuangan / Admin / AI Engine 
6
️. SUPPLIER 
Alur Eksternal 
Trigger: Purchase Order 
Alur: 
1. Terima PO 
2. Kirim bahan 
3. Kirim invoice 
Output: 
• Barang diterima 
• Invoice tercatat 
Masuk ke: 
Petugas Dapur 
Keuangan 
AI Engine (evaluasi supplier) 
7
️. AI ENGINE (INTI SISTEM) 
Alur Otomatis & Berulang 
Trigger: Perubahan data apa pun 
Alur: 
1. Ambil data: 
o Stok 
o Konsumsi 
o Invoice 
o Menu 
2. Analisis: 
o Prediksi stok habis 
o Optimasi menu 
o Analisis biaya 
3. Generate: 
o Rekomendasi beli 
o Reminder 
o Alert anomali 
Output: 
• Keputusan berbasis data 
• Notifikasi otomatis 
Masuk ke: 
Semua aktor manusia 
8
️. SISTEM EKSTERNAL (WHATSAPP / BANK / OCR) 
Alur Pendukung 
Trigger: Perintah sistem 
Alur: 
1. Kirim notifikasi 
2. Proses pembayaran 
3. Ekstrak data invoice 
Output: 
• Pesan terkirim 
• Status transaksi update 
Kembali ke: 
AI Engine & Dashboard 