<?php

namespace Database\Seeders;

use App\Models\MenuRecipe;
use App\Models\RecipeIngredient;
use App\Models\RecipeBahanMasak;
use App\Models\Sppg;
use App\Models\User;
use Illuminate\Database\Seeder;

class MenuRecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get default SPPG
        $sppg = Sppg::where('code', 'DEFAULT')->first();
        
        if (!$sppg) {
            $this->command->error('❌ Default SPPG not found. Please run SppgSeeder first.');
            return;
        }

        // Get ahli gizi user for created_by
        $ahliGizi = User::where('email', 'ahli-gizi1@sppg.test')
            ->orWhere('email', 'ahli-gizi@sppg.test')
            ->first();

        if (!$ahliGizi) {
            // Create a default ahli gizi user if not exists
            $ahliGizi = User::where('sppg_id', $sppg->id)
                ->whereHas('role', function($q) {
                    $q->where('slug', 'ahli-gizi');
                })
                ->first();
        }

        if (!$ahliGizi) {
            $this->command->error('❌ Ahli Gizi user not found. Please run UserSeeder first.');
            return;
        }

        $this->command->info("🌱 Seeding Menu Recipes for SPPG: {$sppg->name}");

        // ============================================
        // MENU UTAMA (5 resep)
        // ============================================
        $menuUtama = [
            [
                'recipe_name' => 'Nasi Putih, Ayam Goreng, Tempe',
                'description' => 'Menu utama dengan nasi putih, ayam goreng, dan tempe goreng',
                'cooking_instructions' => '1. Masak nasi putih hingga matang. 2. Goreng ayam hingga kecoklatan. 3. Goreng tempe hingga matang.',
                'notes' => 'Menu favorit anak-anak',
                'ingredients' => [
                    ['ingredient_name' => 'Beras', 'quantity_per_portion' => 80, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Ayam', 'quantity_per_portion' => 100, 'unit' => 'gram', 'notes' => 'Dada ayam'],
                    ['ingredient_name' => 'Tempe', 'quantity_per_portion' => 50, 'unit' => 'gram', 'notes' => ''],
                ],
                'bahan_masak' => [
                    ['ingredient_name' => 'Minyak Goreng', 'quantity_per_portion' => 20, 'unit' => 'ml', 'notes' => ''],
                    ['ingredient_name' => 'Garam', 'quantity_per_portion' => 2, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Bawang Putih', 'quantity_per_portion' => 3, 'unit' => 'gram', 'notes' => ''],
                ],
            ],
            [
                'recipe_name' => 'Nasi Putih, Ikan Bakar, Tahu',
                'description' => 'Menu sehat dengan ikan bakar dan tahu goreng',
                'cooking_instructions' => '1. Masak nasi putih. 2. Bakar ikan dengan bumbu. 3. Goreng tahu hingga matang.',
                'notes' => 'Kaya protein dan omega-3',
                'ingredients' => [
                    ['ingredient_name' => 'Beras', 'quantity_per_portion' => 80, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Ikan', 'quantity_per_portion' => 90, 'unit' => 'gram', 'notes' => 'Ikan kembung'],
                    ['ingredient_name' => 'Tahu', 'quantity_per_portion' => 60, 'unit' => 'gram', 'notes' => ''],
                ],
                'bahan_masak' => [
                    ['ingredient_name' => 'Minyak Goreng', 'quantity_per_portion' => 15, 'unit' => 'ml', 'notes' => ''],
                    ['ingredient_name' => 'Garam', 'quantity_per_portion' => 2, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Kunyit', 'quantity_per_portion' => 1, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Jahe', 'quantity_per_portion' => 1, 'unit' => 'gram', 'notes' => ''],
                ],
            ],
            [
                'recipe_name' => 'Nasi Putih, Rendang Daging, Telur',
                'description' => 'Menu khas dengan rendang daging dan telur rebus',
                'cooking_instructions' => '1. Masak nasi putih. 2. Masak rendang hingga empuk. 3. Rebus telur hingga matang.',
                'notes' => 'Menu bergizi tinggi',
                'ingredients' => [
                    ['ingredient_name' => 'Beras', 'quantity_per_portion' => 85, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Daging Sapi', 'quantity_per_portion' => 70, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Telur Ayam', 'quantity_per_portion' => 1, 'unit' => 'butir', 'notes' => ''],
                ],
                'bahan_masak' => [
                    ['ingredient_name' => 'Santan', 'quantity_per_portion' => 50, 'unit' => 'ml', 'notes' => ''],
                    ['ingredient_name' => 'Garam', 'quantity_per_portion' => 2, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Gula Merah', 'quantity_per_portion' => 3, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Bawang Merah', 'quantity_per_portion' => 5, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Bawang Putih', 'quantity_per_portion' => 3, 'unit' => 'gram', 'notes' => ''],
                ],
            ],
            [
                'recipe_name' => 'Nasi Putih, Pepes Ikan, Perkedel',
                'description' => 'Menu tradisional dengan pepes ikan dan perkedel kentang',
                'cooking_instructions' => '1. Masak nasi putih. 2. Kukus pepes ikan. 3. Goreng perkedel.',
                'notes' => 'Menu kaya rempah',
                'ingredients' => [
                    ['ingredient_name' => 'Beras', 'quantity_per_portion' => 80, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Ikan', 'quantity_per_portion' => 90, 'unit' => 'gram', 'notes' => 'Ikan mas'],
                    ['ingredient_name' => 'Kentang', 'quantity_per_portion' => 50, 'unit' => 'gram', 'notes' => ''],
                ],
                'bahan_masak' => [
                    ['ingredient_name' => 'Minyak Goreng', 'quantity_per_portion' => 20, 'unit' => 'ml', 'notes' => ''],
                    ['ingredient_name' => 'Garam', 'quantity_per_portion' => 2, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Daun Salam', 'quantity_per_portion' => 1, 'unit' => 'lembar', 'notes' => ''],
                    ['ingredient_name' => 'Serai', 'quantity_per_portion' => 1, 'unit' => 'batang', 'notes' => ''],
                ],
            ],
            [
                'recipe_name' => 'Nasi Putih, Opor Ayam, Kerupuk',
                'description' => 'Menu lezat dengan opor ayam dan kerupuk',
                'cooking_instructions' => '1. Masak nasi putih. 2. Masak opor ayam dengan santan. 3. Sajikan dengan kerupuk.',
                'notes' => 'Menu favorit',
                'ingredients' => [
                    ['ingredient_name' => 'Beras', 'quantity_per_portion' => 80, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Ayam', 'quantity_per_portion' => 100, 'unit' => 'gram', 'notes' => 'Paha ayam'],
                    ['ingredient_name' => 'Kerupuk', 'quantity_per_portion' => 10, 'unit' => 'gram', 'notes' => ''],
                ],
                'bahan_masak' => [
                    ['ingredient_name' => 'Santan', 'quantity_per_portion' => 60, 'unit' => 'ml', 'notes' => ''],
                    ['ingredient_name' => 'Garam', 'quantity_per_portion' => 2, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Bawang Merah', 'quantity_per_portion' => 5, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Bawang Putih', 'quantity_per_portion' => 3, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Kemiri', 'quantity_per_portion' => 2, 'unit' => 'gram', 'notes' => ''],
                ],
            ],
        ];

        // ============================================
        // BUAH/PELENGKAP (5 resep)
        // ============================================
        $buahPelengkap = [
            [
                'recipe_name' => 'Pisang',
                'description' => 'Buah pisang segar',
                'cooking_instructions' => 'Kupas dan potong pisang, sajikan segar',
                'notes' => 'Sumber kalium',
                'ingredients' => [
                    ['ingredient_name' => 'Pisang', 'quantity_per_portion' => 100, 'unit' => 'gram', 'notes' => 'Pisang ambon'],
                ],
                'bahan_masak' => [],
            ],
            [
                'recipe_name' => 'Apel',
                'description' => 'Buah apel segar',
                'cooking_instructions' => 'Cuci dan potong apel, sajikan segar',
                'notes' => 'Kaya serat',
                'ingredients' => [
                    ['ingredient_name' => 'Apel', 'quantity_per_portion' => 80, 'unit' => 'gram', 'notes' => 'Apel merah'],
                ],
                'bahan_masak' => [],
            ],
            [
                'recipe_name' => 'Jeruk',
                'description' => 'Buah jeruk segar',
                'cooking_instructions' => 'Kupas jeruk dan sajikan segar',
                'notes' => 'Sumber vitamin C',
                'ingredients' => [
                    ['ingredient_name' => 'Jeruk', 'quantity_per_portion' => 100, 'unit' => 'gram', 'notes' => 'Jeruk manis'],
                ],
                'bahan_masak' => [],
            ],
            [
                'recipe_name' => 'Pepaya',
                'description' => 'Buah pepaya segar',
                'cooking_instructions' => 'Kupas dan potong pepaya, sajikan segar',
                'notes' => 'Baik untuk pencernaan',
                'ingredients' => [
                    ['ingredient_name' => 'Pepaya', 'quantity_per_portion' => 100, 'unit' => 'gram', 'notes' => ''],
                ],
                'bahan_masak' => [],
            ],
            [
                'recipe_name' => 'Semangka',
                'description' => 'Buah semangka segar',
                'cooking_instructions' => 'Potong semangka dan sajikan segar',
                'notes' => 'Mengandung banyak air',
                'ingredients' => [
                    ['ingredient_name' => 'Semangka', 'quantity_per_portion' => 120, 'unit' => 'gram', 'notes' => ''],
                ],
                'bahan_masak' => [],
            ],
        ];

        // ============================================
        // SAYUR/PELENGKAP (5 resep)
        // ============================================
        $sayurPelengkap = [
            [
                'recipe_name' => 'Sayur Bayam',
                'description' => 'Sayur bayam bening',
                'cooking_instructions' => '1. Rebus air. 2. Masukkan bayam. 3. Tambahkan bumbu. 4. Masak hingga matang.',
                'notes' => 'Kaya zat besi',
                'ingredients' => [
                    ['ingredient_name' => 'Bayam', 'quantity_per_portion' => 50, 'unit' => 'gram', 'notes' => ''],
                ],
                'bahan_masak' => [
                    ['ingredient_name' => 'Garam', 'quantity_per_portion' => 1, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Bawang Putih', 'quantity_per_portion' => 2, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Air', 'quantity_per_portion' => 100, 'unit' => 'ml', 'notes' => ''],
                ],
            ],
            [
                'recipe_name' => 'Sayur Kangkung',
                'description' => 'Sayur kangkung tumis',
                'cooking_instructions' => '1. Tumis bumbu. 2. Masukkan kangkung. 3. Masak hingga layu.',
                'notes' => 'Sumber vitamin A',
                'ingredients' => [
                    ['ingredient_name' => 'Kangkung', 'quantity_per_portion' => 50, 'unit' => 'gram', 'notes' => ''],
                ],
                'bahan_masak' => [
                    ['ingredient_name' => 'Minyak Goreng', 'quantity_per_portion' => 10, 'unit' => 'ml', 'notes' => ''],
                    ['ingredient_name' => 'Garam', 'quantity_per_portion' => 1, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Bawang Putih', 'quantity_per_portion' => 2, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Cabe Merah', 'quantity_per_portion' => 1, 'unit' => 'gram', 'notes' => ''],
                ],
            ],
            [
                'recipe_name' => 'Sayur Bening Labu Siam',
                'description' => 'Sayur bening labu siam',
                'cooking_instructions' => '1. Rebus air. 2. Masukkan labu siam. 3. Tambahkan bumbu. 4. Masak hingga matang.',
                'notes' => 'Menu segar',
                'ingredients' => [
                    ['ingredient_name' => 'Labu Siam', 'quantity_per_portion' => 60, 'unit' => 'gram', 'notes' => ''],
                ],
                'bahan_masak' => [
                    ['ingredient_name' => 'Garam', 'quantity_per_portion' => 1, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Bawang Putih', 'quantity_per_portion' => 2, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Air', 'quantity_per_portion' => 100, 'unit' => 'ml', 'notes' => ''],
                ],
            ],
            [
                'recipe_name' => 'Sayur Lodeh',
                'description' => 'Sayur lodeh dengan santan',
                'cooking_instructions' => '1. Tumis bumbu. 2. Masukkan sayuran. 3. Tambahkan santan. 4. Masak hingga matang.',
                'notes' => 'Menu berkuah',
                'ingredients' => [
                    ['ingredient_name' => 'Terong', 'quantity_per_portion' => 40, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Kacang Panjang', 'quantity_per_portion' => 30, 'unit' => 'gram', 'notes' => ''],
                ],
                'bahan_masak' => [
                    ['ingredient_name' => 'Santan', 'quantity_per_portion' => 50, 'unit' => 'ml', 'notes' => ''],
                    ['ingredient_name' => 'Garam', 'quantity_per_portion' => 2, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Bawang Merah', 'quantity_per_portion' => 3, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Bawang Putih', 'quantity_per_portion' => 2, 'unit' => 'gram', 'notes' => ''],
                ],
            ],
            [
                'recipe_name' => 'Sayur Asem',
                'description' => 'Sayur asem segar',
                'cooking_instructions' => '1. Rebus air. 2. Masukkan sayuran. 3. Tambahkan asam jawa. 4. Masak hingga matang.',
                'notes' => 'Menu segar dan asam',
                'ingredients' => [
                    ['ingredient_name' => 'Kacang Panjang', 'quantity_per_portion' => 30, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Labu Siam', 'quantity_per_portion' => 40, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Melinjo', 'quantity_per_portion' => 20, 'unit' => 'gram', 'notes' => ''],
                ],
                'bahan_masak' => [
                    ['ingredient_name' => 'Asam Jawa', 'quantity_per_portion' => 2, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Garam', 'quantity_per_portion' => 1, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Gula Merah', 'quantity_per_portion' => 2, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Air', 'quantity_per_portion' => 100, 'unit' => 'ml', 'notes' => ''],
                ],
            ],
        ];

        // ============================================
        // MINUMAN (5 resep)
        // ============================================
        $minuman = [
            [
                'recipe_name' => 'Es Teh Manis',
                'description' => 'Minuman teh manis dingin',
                'cooking_instructions' => '1. Seduh teh. 2. Tambahkan gula. 3. Dinginkan dengan es batu.',
                'notes' => 'Minuman segar',
                'ingredients' => [
                    ['ingredient_name' => 'Teh', 'quantity_per_portion' => 2, 'unit' => 'gram', 'notes' => 'Teh celup'],
                    ['ingredient_name' => 'Gula Pasir', 'quantity_per_portion' => 15, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Es Batu', 'quantity_per_portion' => 50, 'unit' => 'gram', 'notes' => ''],
                ],
                'bahan_masak' => [
                    ['ingredient_name' => 'Air', 'quantity_per_portion' => 200, 'unit' => 'ml', 'notes' => ''],
                ],
            ],
            [
                'recipe_name' => 'Es Jeruk',
                'description' => 'Minuman jeruk segar',
                'cooking_instructions' => '1. Peras jeruk. 2. Tambahkan gula. 3. Tambahkan es batu.',
                'notes' => 'Sumber vitamin C',
                'ingredients' => [
                    ['ingredient_name' => 'Jeruk', 'quantity_per_portion' => 80, 'unit' => 'gram', 'notes' => 'Jeruk peras'],
                    ['ingredient_name' => 'Gula Pasir', 'quantity_per_portion' => 15, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Es Batu', 'quantity_per_portion' => 50, 'unit' => 'gram', 'notes' => ''],
                ],
                'bahan_masak' => [
                    ['ingredient_name' => 'Air', 'quantity_per_portion' => 150, 'unit' => 'ml', 'notes' => ''],
                ],
            ],
            [
                'recipe_name' => 'Susu Putih',
                'description' => 'Minuman susu putih',
                'cooking_instructions' => '1. Tuang susu. 2. Sajikan dingin atau hangat.',
                'notes' => 'Sumber kalsium',
                'ingredients' => [
                    ['ingredient_name' => 'Susu UHT', 'quantity_per_portion' => 200, 'unit' => 'ml', 'notes' => ''],
                ],
                'bahan_masak' => [],
            ],
            [
                'recipe_name' => 'Es Campur',
                'description' => 'Minuman es campur segar',
                'cooking_instructions' => '1. Siapkan bahan. 2. Campur semua bahan. 3. Tambahkan es batu dan sirup.',
                'notes' => 'Minuman manis dan segar',
                'ingredients' => [
                    ['ingredient_name' => 'Nata de Coco', 'quantity_per_portion' => 30, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Kelapa Muda', 'quantity_per_portion' => 40, 'unit' => 'gram', 'notes' => ''],
                    ['ingredient_name' => 'Es Batu', 'quantity_per_portion' => 50, 'unit' => 'gram', 'notes' => ''],
                ],
                'bahan_masak' => [
                    ['ingredient_name' => 'Sirup', 'quantity_per_portion' => 30, 'unit' => 'ml', 'notes' => 'Sirup merah'],
                    ['ingredient_name' => 'Susu Kental Manis', 'quantity_per_portion' => 20, 'unit' => 'ml', 'notes' => ''],
                    ['ingredient_name' => 'Air', 'quantity_per_portion' => 100, 'unit' => 'ml', 'notes' => ''],
                ],
            ],
            [
                'recipe_name' => 'Air Putih',
                'description' => 'Air putih matang',
                'cooking_instructions' => '1. Rebus air hingga matang. 2. Dinginkan. 3. Sajikan.',
                'notes' => 'Minuman sehat',
                'ingredients' => [],
                'bahan_masak' => [
                    ['ingredient_name' => 'Air', 'quantity_per_portion' => 250, 'unit' => 'ml', 'notes' => 'Air matang'],
                ],
            ],
        ];

        // Create recipes
        $categories = [
            'main' => $menuUtama,
            'fruit' => $buahPelengkap,
            'side' => $sayurPelengkap,
            'drink' => $minuman,
        ];

        $totalCreated = 0;

        foreach ($categories as $category => $recipes) {
            foreach ($recipes as $index => $recipeData) {
                $recipe = MenuRecipe::create([
                    'sppg_id' => $sppg->id,
                    'category' => $category,
                    'recipe_name' => $recipeData['recipe_name'],
                    'description' => $recipeData['description'],
                    'cooking_instructions' => $recipeData['cooking_instructions'],
                    'notes' => $recipeData['notes'],
                    'created_by' => $ahliGizi->id,
                ]);

                // Create ingredients (bahan utama)
                foreach ($recipeData['ingredients'] as $order => $ingredient) {
                    RecipeIngredient::create([
                        'menu_recipe_id' => $recipe->id,
                        'ingredient_name' => $ingredient['ingredient_name'],
                        'quantity_per_portion' => $ingredient['quantity_per_portion'],
                        'unit' => $ingredient['unit'],
                        'notes' => $ingredient['notes'] ?? '',
                        'order' => $order + 1,
                    ]);
                }

                // Create bahan masak
                foreach ($recipeData['bahan_masak'] as $order => $bahanMasak) {
                    RecipeBahanMasak::create([
                        'menu_recipe_id' => $recipe->id,
                        'ingredient_name' => $bahanMasak['ingredient_name'],
                        'quantity_per_portion' => $bahanMasak['quantity_per_portion'],
                        'unit' => $bahanMasak['unit'],
                        'notes' => $bahanMasak['notes'] ?? '',
                        'order' => $order + 1,
                    ]);
                }

                $totalCreated++;
                $this->command->info("✅ Created: {$recipeData['recipe_name']} ({$category})");
            }
        }

        $this->command->info("🎉 Successfully created {$totalCreated} menu recipes!");
    }
}
