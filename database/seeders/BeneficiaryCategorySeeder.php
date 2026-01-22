<?php

namespace Database\Seeders;

use App\Models\BeneficiaryCategory;
use Illuminate\Database\Seeder;

class BeneficiaryCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Anak',
                'code' => 'ANAK',
                'description' => 'Anak-anak (2-12 tahun)',
                'min_age' => 2,
                'max_age' => 12,
                'is_active' => true,
            ],
            [
                'name' => 'Balita',
                'code' => 'BALITA',
                'description' => 'Balita (0-2 tahun)',
                'min_age' => 0,
                'max_age' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Lansia',
                'code' => 'LANSIA',
                'description' => 'Lansia (60+ tahun)',
                'min_age' => 60,
                'max_age' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Ibu Hamil',
                'code' => 'IBU_HAMIL',
                'description' => 'Ibu hamil',
                'min_age' => null,
                'max_age' => null,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            BeneficiaryCategory::updateOrCreate(
                ['code' => $category['code']],
                $category
            );
        }
    }
}
