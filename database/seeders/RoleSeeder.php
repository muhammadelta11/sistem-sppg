<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Admin SPPG',
                'slug' => 'admin-sppg',
                'description' => 'Master Controller - Mengelola seluruh sistem, master data, dan konfigurasi',
            ],
            [
                'name' => 'Petugas Dapur',
                'slug' => 'petugas-dapur',
                'description' => 'Operator Dapur - Input stok, pemakaian bahan, penerimaan barang',
            ],
            [
                'name' => 'Ahli Gizi',
                'slug' => 'ahli-gizi',
                'description' => 'Menentukan standar gizi & validasi menu',
            ],
            [
                'name' => 'Bagian Keuangan',
                'slug' => 'keuangan',
                'description' => 'Admin Keuangan - Verifikasi invoice, pembayaran, laporan keuangan',
            ],
            [
                'name' => 'Pimpinan',
                'slug' => 'pimpinan',
                'description' => 'Kepala SPPG - Monitoring, approval, evaluasi',
            ],
            [
                'name' => 'Supplier',
                'slug' => 'supplier',
                'description' => 'Vendor/Supplier bahan baku untuk SPPG - Mengirim invoice & data pengiriman',
            ],
            // Note: Role 'mitra' sudah ada di bawah (legacy), jadi kita update description-nya
            // Keep old roles for backward compatibility
            [
                'name' => 'Mitra',
                'slug' => 'mitra',
                'description' => 'Monitoring & oversight untuk semua SPPG milik mitra (read-only) - Platform Level',
            ],
            [
                'name' => 'SPPI',
                'slug' => 'sppi',
                'description' => 'Staf SPPI (Legacy)',
            ],
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Administrator sistem (Legacy - maps to Admin SPPG)',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['slug' => $role['slug']],
                $role
            );
        }
    }
}
