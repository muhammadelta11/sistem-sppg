<?php

namespace App\Services;

use App\Models\DailyCookingRecord;
use App\Models\RawMaterial;
use App\Models\BreakLossRecord;
use App\Models\PurchaseItem;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class EvaluationService
{
    /**
     * Get remaining portions (kelebihan hasil masak)
     */
    public function getRemainingPortions(?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $startDate = $startDate ?? Carbon::now()->startOfMonth();
        $endDate = $endDate ?? Carbon::now()->endOfMonth();

        $records = DailyCookingRecord::with('menuItem')
            ->whereBetween('cooking_date', [$startDate, $endDate])
            ->where('remaining_portions', '>', 0)
            ->get();

        $result = [];
        foreach ($records as $record) {
            $result[] = [
                'date' => $record->cooking_date->format('Y-m-d'),
                'dish_name' => $record->menuItem->dish_name,
                'planned_portions' => $record->planned_portions,
                'actual_portions' => $record->actual_portions,
                'remaining_portions' => $record->remaining_portions,
                'excess' => $record->actual_portions - $record->planned_portions,
            ];
        }

        return $result;
    }

    /**
     * Calculate efficiency untuk setiap bahan baku
     * Efisiensi = jumlah porsi yang dihasilkan / harga beli
     */
    public function calculateMaterialEfficiency(?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $startDate = $startDate ?? Carbon::now()->startOfMonth();
        $endDate = $endDate ?? Carbon::now()->endOfMonth();

        $rawMaterials = RawMaterial::all();
        $efficiencies = [];

        foreach ($rawMaterials as $rawMaterial) {
            // Get average purchase price dalam periode
            $avgPrice = PurchaseItem::where('raw_material_id', $rawMaterial->id)
                ->join('purchases', 'purchase_items.purchase_id', '=', 'purchases.id')
                ->whereBetween('purchases.purchase_date', [$startDate, $endDate])
                ->avg('purchase_items.unit_price');

            if (!$avgPrice) {
                continue;
            }

            // Calculate total portions yang dihasilkan dari bahan ini
            $totalPortions = DB::table('daily_cooking_records')
                ->join('menu_items', 'daily_cooking_records.menu_item_id', '=', 'menu_items.id')
                ->join('menu_item_raw_materials', 'menu_items.id', '=', 'menu_item_raw_materials.menu_item_id')
                ->where('menu_item_raw_materials.raw_material_id', $rawMaterial->id)
                ->whereBetween('daily_cooking_records.cooking_date', [$startDate, $endDate])
                ->sum(DB::raw('daily_cooking_records.actual_portions'));

            // Calculate total quantity used
            $totalQuantity = DB::table('daily_cooking_records')
                ->join('menu_items', 'daily_cooking_records.menu_item_id', '=', 'menu_items.id')
                ->join('menu_item_raw_materials', 'menu_items.id', '=', 'menu_item_raw_materials.menu_item_id')
                ->where('menu_item_raw_materials.raw_material_id', $rawMaterial->id)
                ->whereBetween('daily_cooking_records.cooking_date', [$startDate, $endDate])
                ->sum(DB::raw('daily_cooking_records.actual_portions * menu_item_raw_materials.quantity_per_portion'));

            // Efficiency = total portions / (avg price * total quantity)
            $totalCost = $avgPrice * $totalQuantity;
            $efficiency = $totalCost > 0 ? $totalPortions / $totalCost : 0;

            $efficiencies[] = [
                'raw_material_id' => $rawMaterial->id,
                'raw_material_name' => $rawMaterial->name,
                'raw_material_code' => $rawMaterial->code,
                'average_price' => $avgPrice,
                'total_quantity_used' => $totalQuantity,
                'total_portions' => $totalPortions,
                'total_cost' => $totalCost,
                'efficiency' => $efficiency, // porsi per rupiah
                'efficiency_ratio' => $totalCost > 0 ? ($totalPortions / $totalCost) * 1000 : 0, // porsi per 1000 rupiah
            ];
        }

        // Sort by efficiency (descending)
        usort($efficiencies, fn($a, $b) => $b['efficiency'] <=> $a['efficiency']);

        return $efficiencies;
    }

    /**
     * Get break & loss data
     */
    public function getBreakLossData(string $period = 'daily', ?Carbon $date = null): array
    {
        $date = $date ?? Carbon::today();

        switch ($period) {
            case 'daily':
                $startDate = $date->copy()->startOfDay();
                $endDate = $date->copy()->endOfDay();
                break;
            case 'weekly':
                $startDate = $date->copy()->startOfWeek();
                $endDate = $date->copy()->endOfWeek();
                break;
            case 'monthly':
                $startDate = $date->copy()->startOfMonth();
                $endDate = $date->copy()->endOfMonth();
                break;
            default:
                $startDate = $date->copy()->startOfDay();
                $endDate = $date->copy()->endOfDay();
        }

        $records = BreakLossRecord::with('rawMaterial')
            ->whereBetween('record_date', [$startDate, $endDate])
            ->get();

        $summary = [
            'period' => $period,
            'date' => $date->format('Y-m-d'),
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'total_break_loss' => 0,
            'total_value' => 0,
            'by_type' => [],
            'by_material' => [],
            'details' => [],
        ];

        foreach ($records as $record) {
            $summary['total_break_loss'] += $record->quantity;
            $summary['total_value'] += $record->estimated_value ?? 0;

            // Group by type
            if (!isset($summary['by_type'][$record->type])) {
                $summary['by_type'][$record->type] = [
                    'quantity' => 0,
                    'value' => 0,
                ];
            }
            $summary['by_type'][$record->type]['quantity'] += $record->quantity;
            $summary['by_type'][$record->type]['value'] += $record->estimated_value ?? 0;

            // Group by material
            $materialName = $record->rawMaterial->name;
            if (!isset($summary['by_material'][$materialName])) {
                $summary['by_material'][$materialName] = [
                    'quantity' => 0,
                    'value' => 0,
                ];
            }
            $summary['by_material'][$materialName]['quantity'] += $record->quantity;
            $summary['by_material'][$materialName]['value'] += $record->estimated_value ?? 0;

            $summary['details'][] = [
                'date' => $record->record_date->format('Y-m-d'),
                'material' => $materialName,
                'type' => $record->type,
                'quantity' => $record->quantity,
                'unit' => $record->unit,
                'value' => $record->estimated_value,
                'reason' => $record->reason,
            ];
        }

        return $summary;
    }
}
