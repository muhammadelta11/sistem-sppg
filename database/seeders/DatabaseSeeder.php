<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            MitraSeeder::class, // Create mitras first
            SppgSeeder::class, // Create default SPPG first
            UserSeeder::class,
            MigrateToMultiTenantSeeder::class, // Migrate existing users
            BeneficiaryCategorySeeder::class,
            HealthConditionSeeder::class,
            SystemConfigSeeder::class,
            SampleDataSeeder::class,
            DummyDataSeeder::class,
            MenuRecipeSeeder::class, // Create menu recipes
        ]);
    }
}
