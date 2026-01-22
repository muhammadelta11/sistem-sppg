<?php

namespace Database\Seeders;

use App\Models\HealthCondition;
use Illuminate\Database\Seeder;

class HealthConditionSeeder extends Seeder
{
    public function run(): void
    {
        $conditions = [
            [
                'name' => 'Diabetes Melitus',
                'code' => 'DM',
                'description' => 'Diabetes Melitus - perlu kontrol gula',
                'restricted_foods' => ['gula', 'gula pasir', 'madu', 'sirup', 'kue manis'],
                'recommended_foods' => ['sayuran hijau', 'buah rendah gula'],
                'is_active' => true,
            ],
            [
                'name' => 'Hipertensi',
                'code' => 'HT',
                'description' => 'Hipertensi - perlu kontrol garam',
                'restricted_foods' => ['garam', 'MSG', 'makanan kaleng', 'kerupuk'],
                'recommended_foods' => ['sayuran', 'buah'],
                'is_active' => true,
            ],
            [
                'name' => 'Asam Urat',
                'code' => 'ASAM_URAT',
                'description' => 'Asam Urat - hindari purin tinggi',
                'restricted_foods' => ['jeroan', 'seafood', 'daging merah', 'kacang'],
                'recommended_foods' => ['sayuran', 'buah', 'air putih'],
                'is_active' => true,
            ],
        ];

        foreach ($conditions as $condition) {
            HealthCondition::updateOrCreate(
                ['code' => $condition['code']],
                $condition
            );
        }
    }
}
