<?php

namespace App\Services;

use App\Models\MenuItem;
use App\Models\MenuNutritionAnalysis;
use App\Models\NutritionStandard;
use App\Models\BeneficiaryCategory;
use App\Models\HealthCondition;
use Illuminate\Support\Facades\DB;

class NutritionService
{
    /**
     * Calculate nutrition values untuk menu item
     */
    public function calculateMenuNutrition(MenuItem $menuItem): array
    {
        $nutrition = [
            'calories' => 0,
            'protein' => 0,
            'carbs' => 0,
            'fat' => 0,
            'fiber' => 0,
            'sodium' => 0,
            'sugar' => 0,
        ];

        // Hitung dari raw materials
        foreach ($menuItem->rawMaterials as $rawMaterial) {
            $quantityPerPortion = $rawMaterial->pivot->quantity_per_portion;
            $totalQuantity = $quantityPerPortion * $menuItem->portions;
            
            // Ambil nilai gizi dari database
            $nutritionData = $rawMaterial->nutrition;
            
            if ($nutritionData) {
                // Konversi nilai gizi berdasarkan unit
                $unit = $nutritionData->unit;
                $conversionFactor = $this->getConversionFactor($unit, $rawMaterial->unit, $totalQuantity);
                
                $nutrition['calories'] += $nutritionData->calories * $conversionFactor;
                $nutrition['protein'] += $nutritionData->protein * $conversionFactor;
                $nutrition['carbs'] += $nutritionData->carbs * $conversionFactor;
                $nutrition['fat'] += $nutritionData->fat * $conversionFactor;
                $nutrition['fiber'] += $nutritionData->fiber * $conversionFactor;
                $nutrition['sodium'] += $nutritionData->sodium * $conversionFactor;
                $nutrition['sugar'] += $nutritionData->sugar * $conversionFactor;
            }
        }

        // Round to 2 decimal places
        foreach ($nutrition as $key => $value) {
            $nutrition[$key] = round($value, 2);
        }

        return $nutrition;
    }

    /**
     * Get conversion factor untuk unit conversion
     */
    private function getConversionFactor(string $nutritionUnit, string $materialUnit, float $quantity): float
    {
        // Jika unit sama, langsung return quantity
        if ($nutritionUnit === $materialUnit) {
            return $quantity;
        }

        // Konversi umum: jika nutrition dalam 100g, dan material dalam kg
        if ($nutritionUnit === '100g' && $materialUnit === 'kg') {
            return ($quantity * 1000) / 100; // Convert kg to g, then divide by 100
        }

        // Jika nutrition dalam 100g, dan material dalam g
        if ($nutritionUnit === '100g' && $materialUnit === 'g') {
            return $quantity / 100;
        }

        // Default: assume 1:1 ratio jika tidak bisa dikonversi
        return $quantity;
    }

    /**
     * Analyze menu compliance dengan nutrition standards
     */
    public function analyzeMenuCompliance(MenuItem $menuItem, ?int $beneficiaryCategoryId = null): MenuNutritionAnalysis
    {
        $nutrition = $this->calculateMenuNutrition($menuItem);
        
        $analysis = MenuNutritionAnalysis::updateOrCreate(
            [
                'menu_item_id' => $menuItem->id,
                'beneficiary_category_id' => $beneficiaryCategoryId,
            ],
            [
                'total_calories' => $nutrition['calories'],
                'total_protein' => $nutrition['protein'],
                'total_carbs' => $nutrition['carbs'],
                'total_fat' => $nutrition['fat'],
                'total_fiber' => $nutrition['fiber'],
                'total_sodium' => $nutrition['sodium'],
                'total_sugar' => $nutrition['sugar'],
                'compliance_status' => 'compliant',
                'compliance_details' => [],
                'contraindications' => [],
            ]
        );

        // Check compliance jika ada beneficiary category
        if ($beneficiaryCategoryId) {
            $this->checkCompliance($analysis, $beneficiaryCategoryId);
        }

        // Check contraindications
        $this->checkContraindications($analysis, $menuItem);

        return $analysis->fresh();
    }

    /**
     * Check compliance dengan nutrition standard
     */
    private function checkCompliance(MenuNutritionAnalysis $analysis, int $beneficiaryCategoryId): void
    {
        $standards = NutritionStandard::where('beneficiary_category_id', $beneficiaryCategoryId)
            ->where('meal_type', $analysis->menuItem->meal_type ?? 'lunch')
            ->first();

        if (!$standards) {
            return;
        }

        $details = [];
        $status = 'compliant';

        // Check each nutrient
        if ($standards->calories_min && $analysis->total_calories < $standards->calories_min) {
            $details['calories'] = 'below_minimum';
            $status = 'warning';
        }
        if ($standards->calories_max && $analysis->total_calories > $standards->calories_max) {
            $details['calories'] = 'above_maximum';
            $status = 'non_compliant';
        }

        // Similar checks for other nutrients...
        // (protein, carbs, fat, fiber, sodium, sugar)

        $analysis->update([
            'compliance_status' => $status,
            'compliance_details' => $details,
        ]);
    }

    /**
     * Check contraindications berdasarkan health conditions
     */
    private function checkContraindications(MenuNutritionAnalysis $analysis, MenuItem $menuItem): void
    {
        $contraindications = [];

        // Get all health conditions
        $healthConditions = HealthCondition::where('is_active', true)->get();

        foreach ($healthConditions as $condition) {
            $restrictedFoods = $condition->restricted_foods ?? [];
            
            // Check if menu item contains restricted foods
            foreach ($menuItem->rawMaterials as $rawMaterial) {
                if (in_array(strtolower($rawMaterial->name), array_map('strtolower', $restrictedFoods))) {
                    $contraindications[] = [
                        'health_condition' => $condition->name,
                        'restricted_item' => $rawMaterial->name,
                    ];
                }
            }
        }

        if (!empty($contraindications)) {
            $analysis->update([
                'compliance_status' => 'non_compliant',
                'contraindications' => $contraindications,
            ]);
        }
    }

    /**
     * Validate menu oleh ahli gizi
     */
    public function validateMenu(MenuNutritionAnalysis $analysis, int $userId, ?string $notes = null): void
    {
        $analysis->update([
            'validated_by' => $userId,
            'validated_at' => now(),
            'validation_notes' => $notes,
        ]);
    }

    /**
     * Get nutrition standards untuk category
     */
    public function getStandardsForCategory(int $categoryId, ?string $mealType = null)
    {
        $query = NutritionStandard::with('category')->where('beneficiary_category_id', $categoryId);
        
        if ($mealType) {
            $query->where('meal_type', $mealType);
        }
        
        return $query->orderBy('meal_type')->get();
    }
}
