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
                'description' => 'Input stok, pemakaian bahan, penerimaan barang',
            ],
            [
                'name' => 'Ahli Gizi',
                'slug' => 'ahli-gizi',
                'description' => 'Menentukan standar gizi & validasi menu',
            ],
            [
                'name' => 'Bagian Keuangan',
                'slug' => 'keuangan',
                'description' => 'Verifikasi invoice, pembayaran, laporan keuangan',
            ],
            [
                'name' => 'Pimpinan',
                'slug' => 'pimpinan',
                'description' => 'Monitoring, approval, evaluasi',
            ],
            [
                'name' => 'Supplier',
                'slug' => 'supplier',
                'description' => 'Mengirim invoice & data pengiriman',
            ],
            // Keep old roles for backward compatibility
            [
                'name' => 'Mitra',
                'slug' => 'mitra',
                'description' => 'Mitra SPPG (Legacy)',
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
