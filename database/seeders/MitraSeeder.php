<?php

namespace Database\Seeders;

use App\Models\Mitra;
use Illuminate\Database\Seeder;

class MitraSeeder extends Seeder
{
    public function run(): void
    {
        $mitras = [
            [
                'name' => 'Mitra ABC',
                'code' => 'MITRA-ABC',
                'email' => 'mitra-abc@example.com',
                'phone' => '081234567890',
                'address' => 'Jl. Contoh No. 123, Jakarta',
                'status' => 'active',
            ],
            [
                'name' => 'Mitra XYZ',
                'code' => 'MITRA-XYZ',
                'email' => 'mitra-xyz@example.com',
                'phone' => '081234567891',
                'address' => 'Jl. Contoh No. 456, Bandung',
                'status' => 'active',
            ],
        ];

        foreach ($mitras as $mitraData) {
            Mitra::updateOrCreate(
                ['code' => $mitraData['code']],
                $mitraData
            );
            $this->command->info("✅ Created Mitra: {$mitraData['name']} ({$mitraData['code']})");
        }
    }
}
