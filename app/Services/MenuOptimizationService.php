<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\RawMaterial;
use App\Services\NutritionService;
use Illuminate\Support\Facades\DB;

class MenuOptimizationService
{
    protected NutritionService $nutritionService;

    public function __construct(NutritionService $nutritionService)
    {
        $this->nutritionService = $nutritionService;
    }

    /**
     * Optimize menu berdasarkan stok dan biaya
     */
    public function optimizeMenu(Menu $menu, array $constraints = []): array
    {
        $optimizations = [];

        foreach ($menu->items as $menuItem) {
            $optimization = $this->optimizeMenuItem($menuItem, $constraints);
            if ($optimization) {
                $optimizations[] = $optimization;
            }
        }

        return $optimizations;
    }

    /**
     * Optimize single menu item
     */
    private function optimizeMenuItem(MenuItem $menuItem, array $constraints): ?array
    {
        $suggestions = [];

        // Check stock availability
        foreach ($menuItem->rawMaterials as $rawMaterial) {
            $required = $rawMaterial->pivot->quantity_per_portion * $menuItem->portions;
            
            if ($rawMaterial->current_stock < $required) {
                $suggestions[] = [
                    'type' => 'stock_insufficient',
                    'raw_material' => $rawMaterial->name,
                    'required' => $required,
                    'available' => $rawMaterial->current_stock,
                    'shortage' => $required - $rawMaterial->current_stock,
                ];
            }
        }

        // Check cost optimization
        $cost = $this->calculateMenuItemCost($menuItem);
        $avgCost = $this->getAverageCostPerPortion();
        
        if ($cost > $avgCost * 1.2) {
            $suggestions[] = [
                'type' => 'cost_high',
                'current_cost' => $cost,
                'average_cost' => $avgCost,
                'suggestion' => 'Consider cheaper alternatives',
            ];
        }

        return !empty($suggestions) ? [
            'menu_item_id' => $menuItem->id,
            'menu_item_name' => $menuItem->name,
            'suggestions' => $suggestions,
        ] : null;
    }

    /**
     * Calculate cost per portion untuk menu item
     */
    private function calculateMenuItemCost(MenuItem $menuItem): float
    {
        $totalCost = 0;

        foreach ($menuItem->rawMaterials as $rawMaterial) {
            $quantity = $rawMaterial->pivot->quantity_per_portion;
            
            // Get latest purchase price
            $latestPrice = $rawMaterial->purchaseItems()
                ->latest()
                ->first()
                ?->price ?? 0;
            
            $totalCost += $latestPrice * $quantity;
        }

        return $totalCost / $menuItem->portions;
    }

    /**
     * Get average cost per portion
     */
    private function getAverageCostPerPortion(): float
    {
        // Calculate from recent daily cooking records
        // This is a simplified version
        return 5000; // placeholder
    }

    /**
     * Generate menu recommendations berdasarkan beneficiaries
     */
    public function generateMenuRecommendations(int $beneficiaryCategoryId, string $mealType): array
    {
        // Get nutrition requirements
        $standard = \App\Models\NutritionStandard::where('beneficiary_category_id', $beneficiaryCategoryId)
            ->where('meal_type', $mealType)
            ->first();

        if (!$standard) {
            return [];
        }

        // Find menu items that comply with standards
        $compliantMenus = MenuNutritionAnalysis::where('beneficiary_category_id', $beneficiaryCategoryId)
            ->where('compliance_status', 'compliant')
            ->with('menuItem')
            ->get();

        return $compliantMenus->map(function ($analysis) {
            return [
                'menu_item' => $analysis->menuItem,
                'nutrition' => [
                    'calories' => $analysis->total_calories,
                    'protein' => $analysis->total_protein,
                ],
            ];
        })->toArray();
    }
}
