<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Get all roles
        $roles = [
            'admin-sppg' => Role::where('slug', 'admin-sppg')->first(),
            'admin' => Role::where('slug', 'admin')->first(),
            'petugas-dapur' => Role::where('slug', 'petugas-dapur')->first(),
            'ahli-gizi' => Role::where('slug', 'ahli-gizi')->first(),
            'keuangan' => Role::where('slug', 'keuangan')->first(),
            'pimpinan' => Role::where('slug', 'pimpinan')->first(),
            'supplier' => Role::where('slug', 'supplier')->first(),
            'mitra' => Role::where('slug', 'mitra')->first(),
            'sppi' => Role::where('slug', 'sppi')->first(),
        ];

        // Get SPPGs
        $platformSppg = \App\Models\Sppg::where('code', 'PLATFORM')->first();
        $defaultSppg = \App\Models\Sppg::where('code', 'DEFAULT')->first();

        // Default password for all demo accounts
        $defaultPassword = Hash::make('password');

        // ============================================
        // SUPER ADMIN / ADMINISTRATOR SISTEM
        // ============================================
        $superAdminUsers = [
            ['name' => 'Administrator Sistem', 'email' => 'admin-sistem@sppg.test'],
            ['name' => 'Super Admin 1', 'email' => 'super-admin1@sppg.test'],
            ['name' => 'Super Admin 2', 'email' => 'super-admin2@sppg.test'],
        ];
        foreach ($superAdminUsers as $userData) {
            $userDataArray = [
                'name' => $userData['name'],
                'password' => $defaultPassword,
                'role_id' => $roles['admin']?->id ?? $roles['admin-sppg']?->id,
                'is_super_admin' => true,
            ];
            
            // Assign to platform SPPG
            if ($platformSppg) {
                $userDataArray['sppg_id'] = $platformSppg->id;
            }
            
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userDataArray
            );
            $this->command->info("✅ Created Super Admin: {$userData['email']} [SUPER ADMIN]");
        }

        // ============================================
        // ADMIN SPPG (Master Controller)
        // ============================================
        $adminSppgUsers = [
            ['name' => 'Admin SPPG 1', 'email' => 'admin-sppg1@sppg.test'],
            ['name' => 'Admin SPPG 2', 'email' => 'admin-sppg2@sppg.test'],
            ['name' => 'Admin SPPG 3', 'email' => 'admin-sppg3@sppg.test'],
        ];
        foreach ($adminSppgUsers as $userData) {
            $userDataArray = [
                'name' => $userData['name'],
                'password' => $defaultPassword,
                'role_id' => $roles['admin-sppg']?->id ?? $roles['admin']?->id,
            ];
            
            // Assign to default SPPG
            if ($defaultSppg) {
                $userDataArray['sppg_id'] = $defaultSppg->id;
            }
            
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userDataArray
            );
        }

        // ============================================
        // ADMIN (Legacy - maps to Admin SPPG)
        // ============================================
        $adminUsers = [
            ['name' => 'Administrator', 'email' => 'admin@sppg.test'],
            ['name' => 'Admin 2', 'email' => 'admin2@sppg.test'],
        ];
        foreach ($adminUsers as $userData) {
            $userDataArray = [
                'name' => $userData['name'],
                'password' => $defaultPassword,
                'role_id' => $roles['admin']?->id ?? $roles['admin-sppg']?->id,
            ];
            
            // Assign to default SPPG
            if ($defaultSppg) {
                $userDataArray['sppg_id'] = $defaultSppg->id;
            }
            
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userDataArray
            );
        }

        // ============================================
        // PETUGAS DAPUR (Input stok, pemakaian bahan)
        // ============================================
        $petugasDapurUsers = [
            ['name' => 'Petugas Dapur 1', 'email' => 'petugas-dapur1@sppg.test'],
            ['name' => 'Petugas Dapur 2', 'email' => 'petugas-dapur2@sppg.test'],
            ['name' => 'Petugas Dapur 3', 'email' => 'petugas-dapur3@sppg.test'],
            ['name' => 'Petugas Dapur 4', 'email' => 'petugas-dapur4@sppg.test'],
            ['name' => 'Petugas Dapur 5', 'email' => 'petugas-dapur5@sppg.test'],
        ];
        foreach ($petugasDapurUsers as $userData) {
            if ($roles['petugas-dapur']) {
                $userDataArray = [
                    'name' => $userData['name'],
                    'password' => $defaultPassword,
                    'role_id' => $roles['petugas-dapur']->id,
                ];
                
                // Assign to default SPPG
                if ($defaultSppg) {
                    $userDataArray['sppg_id'] = $defaultSppg->id;
                }
                
                User::updateOrCreate(
                    ['email' => $userData['email']],
                    $userDataArray
                );
            }
        }

        // ============================================
        // AHLI GIZI (Standar gizi & validasi menu)
        // ============================================
        $ahliGiziUsers = [
            ['name' => 'Ahli Gizi 1', 'email' => 'ahli-gizi1@sppg.test'],
            ['name' => 'Ahli Gizi 2', 'email' => 'ahli-gizi2@sppg.test'],
            ['name' => 'Ahli Gizi 3', 'email' => 'ahli-gizi3@sppg.test'],
        ];
        foreach ($ahliGiziUsers as $userData) {
            if ($roles['ahli-gizi']) {
                $userDataArray = [
                    'name' => $userData['name'],
                    'password' => $defaultPassword,
                    'role_id' => $roles['ahli-gizi']->id,
                ];
                
                // Assign to default SPPG
                if ($defaultSppg) {
                    $userDataArray['sppg_id'] = $defaultSppg->id;
                }
                
                User::updateOrCreate(
                    ['email' => $userData['email']],
                    $userDataArray
                );
            }
        }

        // ============================================
        // BAGIAN KEUANGAN (Verifikasi invoice, pembayaran)
        // ============================================
        $keuanganUsers = [
            ['name' => 'Bagian Keuangan 1', 'email' => 'keuangan1@sppg.test'],
            ['name' => 'Bagian Keuangan 2', 'email' => 'keuangan2@sppg.test'],
            ['name' => 'Bagian Keuangan 3', 'email' => 'keuangan3@sppg.test'],
        ];
        foreach ($keuanganUsers as $userData) {
            if ($roles['keuangan']) {
                $userDataArray = [
                    'name' => $userData['name'],
                    'password' => $defaultPassword,
                    'role_id' => $roles['keuangan']->id,
                ];
                
                // Assign to default SPPG
                if ($defaultSppg) {
                    $userDataArray['sppg_id'] = $defaultSppg->id;
                }
                
                User::updateOrCreate(
                    ['email' => $userData['email']],
                    $userDataArray
                );
            }
        }

        // ============================================
        // PIMPINAN (Monitoring, approval, evaluasi)
        // ============================================
        $pimpinanUsers = [
            ['name' => 'Pimpinan 1', 'email' => 'pimpinan1@sppg.test'],
            ['name' => 'Pimpinan 2', 'email' => 'pimpinan2@sppg.test'],
        ];
        foreach ($pimpinanUsers as $userData) {
            if ($roles['pimpinan']) {
                $userDataArray = [
                    'name' => $userData['name'],
                    'password' => $defaultPassword,
                    'role_id' => $roles['pimpinan']->id,
                ];
                
                // Assign to default SPPG
                if ($defaultSppg) {
                    $userDataArray['sppg_id'] = $defaultSppg->id;
                }
                
                User::updateOrCreate(
                    ['email' => $userData['email']],
                    $userDataArray
                );
            }
        }

        // ============================================
        // SUPPLIER (Mengirim invoice & data pengiriman)
        // ============================================
        $supplierUsers = [
            ['name' => 'Supplier 1', 'email' => 'supplier1@sppg.test'],
            ['name' => 'Supplier 2', 'email' => 'supplier2@sppg.test'],
            ['name' => 'Supplier 3', 'email' => 'supplier3@sppg.test'],
        ];
        foreach ($supplierUsers as $userData) {
            if ($roles['supplier']) {
                $userDataArray = [
                    'name' => $userData['name'],
                    'password' => $defaultPassword,
                    'role_id' => $roles['supplier']->id,
                ];
                
                // Assign to default SPPG
                if ($defaultSppg) {
                    $userDataArray['sppg_id'] = $defaultSppg->id;
                }
                
                User::updateOrCreate(
                    ['email' => $userData['email']],
                    $userDataArray
                );
            }
        }

        // ============================================
        // MITRA (Legacy)
        // ============================================
        $mitraUsers = [
            ['name' => 'Mitra SPPG', 'email' => 'mitra@sppg.test'],
            ['name' => 'Mitra 2', 'email' => 'mitra2@sppg.test'],
        ];
        foreach ($mitraUsers as $userData) {
            if ($roles['mitra']) {
                $userDataArray = [
                    'name' => $userData['name'],
                    'password' => $defaultPassword,
                    'role_id' => $roles['mitra']->id,
                ];
                
                // Assign to default SPPG
                if ($defaultSppg) {
                    $userDataArray['sppg_id'] = $defaultSppg->id;
                }
                
                User::updateOrCreate(
                    ['email' => $userData['email']],
                    $userDataArray
                );
            }
        }

        // ============================================
        // SPPI (Legacy)
        // ============================================
        $sppiUsers = [
            ['name' => 'Staf SPPI', 'email' => 'sppi@sppg.test'],
            ['name' => 'Staf SPPI 2', 'email' => 'sppi2@sppg.test'],
        ];
        foreach ($sppiUsers as $userData) {
            if ($roles['sppi']) {
                $userDataArray = [
                    'name' => $userData['name'],
                    'password' => $defaultPassword,
                    'role_id' => $roles['sppi']->id,
                ];
                
                // Assign to default SPPG
                if ($defaultSppg) {
                    $userDataArray['sppg_id'] = $defaultSppg->id;
                }
                
                User::updateOrCreate(
                    ['email' => $userData['email']],
                    $userDataArray
                );
            }
        }

        // Update all other users to assign to default SPPG
        // (This is a fallback for any users that weren't assigned above)
        if ($defaultSppg) {
            User::whereNull('sppg_id')->where('is_super_admin', false)->update(['sppg_id' => $defaultSppg->id]);
        }

        $this->command->info('✅ Demo users created successfully!');
        $this->command->info('📝 All accounts use password: "password"');
        $this->command->info('');
        $this->command->info('📋 Demo Accounts Summary:');
        $this->command->info('   • 🎯 Administrator Sistem (Super Admin): 3 accounts');
        $this->command->info('      - admin-sistem@sppg.test');
        $this->command->info('      - super-admin1@sppg.test');
        $this->command->info('      - super-admin2@sppg.test');
        $this->command->info('   • Admin SPPG: 3 accounts');
        $this->command->info('   • Admin (Legacy): 2 accounts');
        $this->command->info('   • Petugas Dapur: 5 accounts');
        $this->command->info('   • Ahli Gizi: 3 accounts');
        $this->command->info('   • Bagian Keuangan: 3 accounts');
        $this->command->info('   • Pimpinan: 2 accounts');
        $this->command->info('   • Supplier: 3 accounts');
        $this->command->info('   • Mitra (Legacy): 2 accounts');
        $this->command->info('   • SPPI (Legacy): 2 accounts');
        $this->command->info('');
        $this->command->info('🔑 Login format: {role}{number}@sppg.test');
        $this->command->info('   Example: admin-sistem@sppg.test (Super Admin)');
        $this->command->info('            admin-sppg1@sppg.test (Admin SPPG)');
    }
}
