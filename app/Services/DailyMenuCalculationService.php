<?php

namespace App\Services;

use App\Models\DailyMenuDetail;
use App\Models\MitraRecipientRequirement;
use App\Models\Sppg;

class DailyMenuCalculationService
{
    public function getTotalMaterialsByDate(int $sppgId, string $date): array
    {
        $menuDetails = DailyMenuDetail::where('sppg_id', $sppgId)
            ->whereDate('menu_date', $date)
            ->with([
                'mainRecipe.ingredients',
                'mainRecipe.bahanMasak',
                'sideRecipe.ingredients',
                'sideRecipe.bahanMasak',
                'fruitRecipe.ingredients',
                'fruitRecipe.bahanMasak',
                'drinkRecipe.ingredients',
                'drinkRecipe.bahanMasak',
            ])
            ->get();

        $bahanPokok = [];
        $bahanMasak = [];

        foreach ($menuDetails as $menuDetail) {
            $recipientCount = $this->getRecipientCount($sppgId, $menuDetail->recipient_category);
            if ($recipientCount <= 0) {
                continue;
            }

            $ingredients = $this->calculateIngredientsForMenu($menuDetail, $recipientCount);
            $bahanMasakData = $this->calculateBahanMasakForMenu($menuDetail, $recipientCount);
            
            $this->accumulateIngredients($bahanPokok, $ingredients, $menuDetail->recipient_category);
            $this->accumulateIngredients($bahanMasak, $bahanMasakData, $menuDetail->recipient_category);
        }

        return [
            'bahan_pokok' => array_values($bahanPokok),
            'bahan_masak' => array_values($bahanMasak),
        ];
    }

    public function getMenuSummaryByDate(int $sppgId, string $date): array
    {
        $menuDetails = DailyMenuDetail::where('sppg_id', $sppgId)
            ->whereDate('menu_date', $date)
            ->with([
                'mainRecipe.ingredients',
                'sideRecipe.ingredients',
                'fruitRecipe.ingredients',
                'drinkRecipe.ingredients',
                'creator'
            ])
            ->get()
            ->groupBy('recipient_category');

        $summary = [];

        foreach ($menuDetails as $category => $menus) {
            $summary[$category] = [
                'category' => $category,
                'category_label' => DailyMenuDetail::CATEGORIES[$category] ?? $category,
                'menus' => $menus->map(function ($menu) use ($sppgId) {
                    $recipientCount = $this->getRecipientCount($sppgId, $menu->recipient_category);
                    $ingredients = $recipientCount > 0
                        ? $this->calculateIngredientsForMenu($menu, $recipientCount)
                        : [];
                    $bahanMasak = $recipientCount > 0
                        ? $this->calculateBahanMasakForMenu($menu, $recipientCount)
                        : [];

                    return [
                        'id' => $menu->id,
                        'main_menu' => $menu->mainRecipe?->recipe_name,
                        'side_menu' => $menu->sideRecipe?->recipe_name,
                        'fruit_menu' => $menu->fruitRecipe?->recipe_name,
                        'drink_menu' => $menu->drinkRecipe?->recipe_name,
                        'notes' => $menu->notes,
                        'ingredients' => $ingredients,
                        'bahan_masak' => $bahanMasak,
                        'total_materials' => collect($ingredients)->sum('total_quantity') + collect($bahanMasak)->sum('total_quantity'),
                    ];
                }),
            ];
        }

        return $summary;
    }

    private function getRecipientCount(int $sppgId, string $recipientCategory): int
    {
        $sppg = Sppg::find($sppgId);
        if (!$sppg || !$sppg->mitra_id) {
            return 0;
        }

        $requirement = MitraRecipientRequirement::where('mitra_id', $sppg->mitra_id)
            ->where('recipient_category', $recipientCategory)
            ->first();

        return $requirement ? (int) $requirement->total_count : 0;
    }

    private function calculateIngredientsForMenu(DailyMenuDetail $menuDetail, int $recipientCount): array
    {
        $recipes = collect([
            $menuDetail->mainRecipe,
            $menuDetail->sideRecipe,
            $menuDetail->fruitRecipe,
            $menuDetail->drinkRecipe,
        ])->filter();

        $ingredients = [];

        foreach ($recipes as $recipe) {
            foreach ($recipe->ingredients as $ingredient) {
                $totalQuantity = $ingredient->quantity_per_portion * $recipientCount;
                $ingredients[] = [
                    'ingredient_name' => $ingredient->ingredient_name,
                    'unit' => $ingredient->unit,
                    'quantity_per_portion' => $ingredient->quantity_per_portion,
                    'total_quantity' => $totalQuantity,
                    'recipe_name' => $recipe->recipe_name,
                    'category' => $recipe->category,
                ];
            }
        }

        return $ingredients;
    }

    private function calculateBahanMasakForMenu(DailyMenuDetail $menuDetail, int $recipientCount): array
    {
        $recipes = collect([
            $menuDetail->mainRecipe,
            $menuDetail->sideRecipe,
            $menuDetail->fruitRecipe,
            $menuDetail->drinkRecipe,
        ])->filter();

        $bahanMasak = [];

        foreach ($recipes as $recipe) {
            if ($recipe->bahanMasak) {
                foreach ($recipe->bahanMasak as $bahan) {
                    $totalQuantity = $bahan->quantity_per_portion * $recipientCount;
                    $bahanMasak[] = [
                        'ingredient_name' => $bahan->ingredient_name,
                        'unit' => $bahan->unit,
                        'quantity_per_portion' => $bahan->quantity_per_portion,
                        'total_quantity' => $totalQuantity,
                        'recipe_name' => $recipe->recipe_name,
                        'category' => $recipe->category,
                    ];
                }
            }
        }

        return $bahanMasak;
    }

    private function accumulateIngredients(array &$summary, array $ingredients, string $category): void
    {
        foreach ($ingredients as $ingredient) {
            $key = $ingredient['ingredient_name'] . '|' . $ingredient['unit'];

            if (!isset($summary[$key])) {
                $summary[$key] = [
                    'ingredient_name' => $ingredient['ingredient_name'],
                    'unit' => $ingredient['unit'],
                    'total_quantity' => 0,
                    'breakdown' => [],
                ];
            }

            $summary[$key]['total_quantity'] += $ingredient['total_quantity'];

            if (!isset($summary[$key]['breakdown'][$category])) {
                $summary[$key]['breakdown'][$category] = 0;
            }
            $summary[$key]['breakdown'][$category] += $ingredient['total_quantity'];
        }
    }
}

