<?php

namespace App\Services;

use App\Models\RawMaterial;
use App\Models\StockMovement;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\MenuItem;
use App\Models\DailyCookingRecord;
use App\Models\FoundationStock;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Update stock ketika ada purchase
     */
    public function updateStockFromPurchase(Purchase $purchase): void
    {
        foreach ($purchase->items as $item) {
            $this->addStock($item->raw_material_id, $item->quantity, $item->unit, 'purchase', $purchase);
        }
    }

    /**
     * Update stock ketika ada penggunaan (dari cooking)
     */
    public function updateStockFromUsage(MenuItem $menuItem, int $actualPortions): void
    {
        foreach ($menuItem->rawMaterials as $rawMaterial) {
            $quantityUsed = $rawMaterial->pivot->quantity_per_portion * $actualPortions;
            $this->reduceStock($rawMaterial->id, $quantityUsed, $rawMaterial->unit, 'usage', $menuItem);
        }
    }

    /**
     * Add stock
     */
    public function addStock(int $rawMaterialId, float $quantity, string $unit, string $source, $reference = null): StockMovement
    {
        $rawMaterial = RawMaterial::findOrFail($rawMaterialId);
        
        // Update current stock
        $rawMaterial->current_stock += $quantity;
        $rawMaterial->save();

        // Create stock movement
        $movement = StockMovement::create([
            'raw_material_id' => $rawMaterialId,
            'type' => 'in',
            'quantity' => $quantity,
            'unit' => $unit,
            'source' => $source,
            'reference_id' => $reference?->id,
            'reference_type' => $reference ? get_class($reference) : null,
            'created_by' => auth()->id(),
        ]);

        return $movement;
    }

    /**
     * Reduce stock
     */
    public function reduceStock(int $rawMaterialId, float $quantity, string $unit, string $source, $reference = null): StockMovement
    {
        $rawMaterial = RawMaterial::findOrFail($rawMaterialId);
        
        // Update current stock
        $rawMaterial->current_stock = max(0, $rawMaterial->current_stock - $quantity);
        $rawMaterial->save();

        // Create stock movement
        $movement = StockMovement::create([
            'raw_material_id' => $rawMaterialId,
            'type' => 'out',
            'quantity' => $quantity,
            'unit' => $unit,
            'source' => $source,
            'reference_id' => $reference?->id,
            'reference_type' => $reference ? get_class($reference) : null,
            'created_by' => auth()->id(),
        ]);

        return $movement;
    }

    /**
     * Calculate remaining stock berdasarkan input dan output
     */
    public function calculateRemainingStock(int $rawMaterialId, ?\Carbon\Carbon $startDate = null, ?\Carbon\Carbon $endDate = null): array
    {
        try {
            $startDate = $startDate ?? \Carbon\Carbon::now()->startOfMonth();
            $endDate = $endDate ?? \Carbon\Carbon::now()->endOfMonth();

            $rawMaterial = RawMaterial::find($rawMaterialId);
            if (!$rawMaterial) {
                return [
                    'raw_material' => 'Unknown',
                    'total_input' => 0,
                    'total_output' => 0,
                    'remaining' => 0,
                    'current_stock' => 0,
                    'period' => [
                        'start' => $startDate->format('Y-m-d'),
                        'end' => $endDate->format('Y-m-d'),
                    ],
                ];
            }

            // Total input (purchases) - handle null sum
            $totalInput = StockMovement::where('raw_material_id', $rawMaterialId)
                ->where('type', 'in')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('quantity') ?? 0;

            // Total output (usage, break, loss) - handle null sum
            $totalOutput = StockMovement::where('raw_material_id', $rawMaterialId)
                ->where('type', 'out')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('quantity') ?? 0;

            $remaining = (float)$totalInput - (float)$totalOutput;

            return [
                'raw_material' => $rawMaterial->name ?? 'Unknown',
                'total_input' => (float)$totalInput,
                'total_output' => (float)$totalOutput,
                'remaining' => $remaining,
                'current_stock' => (float)($rawMaterial->current_stock ?? 0),
                'period' => [
                    'start' => $startDate->format('Y-m-d'),
                    'end' => $endDate->format('Y-m-d'),
                ],
            ];
        } catch (\Exception $e) {
            \Log::error('calculateRemainingStock error: ' . $e->getMessage());
            return [
                'raw_material' => 'Error',
                'total_input' => 0,
                'total_output' => 0,
                'remaining' => 0,
                'current_stock' => 0,
                'period' => [
                    'start' => $startDate?->format('Y-m-d') ?? date('Y-m-d'),
                    'end' => $endDate?->format('Y-m-d') ?? date('Y-m-d'),
                ],
            ];
        }
    }

    /**
     * Calculate foundation stock (stok yang dibeli yayasan)
     */
    public function calculateFoundationStock(int $rawMaterialId): array
    {
        try {
            $foundationStocks = FoundationStock::where('raw_material_id', $rawMaterialId)->get();
            
            $totalQuantity = $foundationStocks->sum('quantity') ?? 0;
            $totalValue = $foundationStocks->sum(function($stock) {
                return ((float)($stock->quantity ?? 0)) * ((float)($stock->unit_price ?? 0));
            }) ?? 0;
            
            return [
                'total_quantity' => (float)$totalQuantity,
                'total_value' => (float)$totalValue,
                'count' => $foundationStocks->count(),
            ];
        } catch (\Exception $e) {
            \Log::error('calculateFoundationStock error: ' . $e->getMessage());
            return [
                'total_quantity' => 0,
                'total_value' => 0,
                'count' => 0,
            ];
        }
    }

    /**
     * Add foundation stock
     */
    public function addFoundationStock(int $rawMaterialId, float $quantity, string $unit, float $unitPrice = null): FoundationStock
    {
        $foundationStock = FoundationStock::create([
            'raw_material_id' => $rawMaterialId,
            'quantity' => $quantity,
            'unit' => $unit,
            'purchase_date' => \Carbon\Carbon::today(),
            'unit_price' => $unitPrice,
            'created_by' => auth()->id(),
        ]);

        // Update current stock juga
        $this->addStock($rawMaterialId, $quantity, $unit, 'foundation_purchase', $foundationStock);

        return $foundationStock;
    }
}
