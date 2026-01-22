<?php

namespace App\Services;

use App\Models\RawMaterial;
use App\Models\AIPrediction;
use App\Models\AIRecommendation;
use App\Models\StockMovement;
use App\Models\PurchaseItem;
use App\Models\DailyCookingRecord;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AIEngineService
{
    /**
     * Predict stock depletion date
     */
    public function predictStockDepletion(int $rawMaterialId): ?AIPrediction
    {
        $rawMaterial = RawMaterial::findOrFail($rawMaterialId);
        
        if ($rawMaterial->current_stock <= 0) {
            return null;
        }

        // Calculate average daily consumption
        $avgDailyConsumption = $this->calculateAverageDailyConsumption($rawMaterialId);
        
        if ($avgDailyConsumption <= 0) {
            return null;
        }

        // Predict depletion date
        $daysUntilDepletion = floor($rawMaterial->current_stock / $avgDailyConsumption);
        $predictionDate = Carbon::today()->addDays($daysUntilDepletion);

        // Calculate confidence based on data availability
        $confidence = $this->calculateConfidence($rawMaterialId);

        return AIPrediction::create([
            'type' => 'stock_depletion',
            'raw_material_id' => $rawMaterialId,
            'prediction_date' => $predictionDate,
            'predicted_value' => $daysUntilDepletion,
            'predicted_unit' => 'days',
            'confidence_score' => $confidence,
            'input_data' => [
                'current_stock' => $rawMaterial->current_stock,
                'avg_daily_consumption' => $avgDailyConsumption,
            ],
            'status' => 'active',
        ]);
    }

    /**
     * Calculate average daily consumption
     */
    private function calculateAverageDailyConsumption(int $rawMaterialId, int $days = 30): float
    {
        $startDate = Carbon::today()->subDays($days);
        
        $totalConsumption = StockMovement::where('raw_material_id', $rawMaterialId)
            ->where('type', 'out')
            ->where('created_at', '>=', $startDate)
            ->sum('quantity');

        return $totalConsumption / $days;
    }

    /**
     * Calculate confidence score
     */
    private function calculateConfidence(int $rawMaterialId): float
    {
        // More data = higher confidence
        $dataPoints = StockMovement::where('raw_material_id', $rawMaterialId)
            ->where('created_at', '>=', Carbon::today()->subDays(30))
            ->count();

        // Confidence based on data points (0-100)
        return min(100, ($dataPoints / 30) * 100);
    }

    /**
     * Recommend purchase quantity
     */
    public function recommendPurchaseQuantity(int $rawMaterialId, int $daysAhead = 7): ?AIRecommendation
    {
        $rawMaterial = RawMaterial::findOrFail($rawMaterialId);
        
        // Predict consumption for next N days
        $avgDailyConsumption = $this->calculateAverageDailyConsumption($rawMaterialId);
        $predictedConsumption = $avgDailyConsumption * $daysAhead;
        
        // Consider lead time
        $supplier = $rawMaterial->purchaseItems()
            ->latest()
            ->first()
            ?->purchase
            ?->supplier;
        
        $leadTime = $supplier?->lead_time_days ?? 3;
        $safetyStock = $rawMaterial->min_stock ?? 0;
        
        // Recommended quantity
        $recommendedQuantity = max(
            $predictedConsumption + $safetyStock - $rawMaterial->current_stock,
            0
        );

        if ($recommendedQuantity <= 0) {
            return null;
        }

        // Get best supplier price
        $bestPrice = $this->getBestSupplierPrice($rawMaterialId);

        return AIRecommendation::create([
            'type' => 'purchase_quantity',
            'raw_material_id' => $rawMaterialId,
            'recommendation' => "Disarankan membeli {$recommendedQuantity} {$rawMaterial->unit} untuk {$daysAhead} hari ke depan",
            'recommendation_data' => [
                'quantity' => $recommendedQuantity,
                'unit' => $rawMaterial->unit,
                'days_ahead' => $daysAhead,
                'predicted_consumption' => $predictedConsumption,
                'estimated_cost' => $recommendedQuantity * ($bestPrice ?? 0),
            ],
            'expected_benefit' => $safetyStock * ($bestPrice ?? 0), // Benefit dari safety stock
            'confidence_score' => $this->calculateConfidence($rawMaterialId),
            'status' => 'pending',
        ]);
    }

    /**
     * Get best supplier price
     */
    private function getBestSupplierPrice(int $rawMaterialId): ?float
    {
        return PurchaseItem::where('raw_material_id', $rawMaterialId)
            ->latest()
            ->first()
            ?->price;
    }

    /**
     * Optimize menu cost
     */
    public function optimizeMenuCost(int $menuId): array
    {
        $menu = \App\Models\Menu::with('items.rawMaterials')->findOrFail($menuId);
        $optimizations = [];

        foreach ($menu->items as $menuItem) {
            $currentCost = $this->calculateMenuItemCost($menuItem);
            $alternatives = $this->findCheaperAlternatives($menuItem);

            if (!empty($alternatives)) {
                $optimizations[] = [
                    'menu_item_id' => $menuItem->id,
                    'menu_item_name' => $menuItem->name,
                    'current_cost' => $currentCost,
                    'alternatives' => $alternatives,
                ];
            }
        }

        return $optimizations;
    }

    /**
     * Calculate menu item cost
     */
    private function calculateMenuItemCost(\App\Models\MenuItem $menuItem): float
    {
        $totalCost = 0;

        foreach ($menuItem->rawMaterials as $rawMaterial) {
            $quantity = $rawMaterial->pivot->quantity_per_portion;
            $latestPrice = PurchaseItem::where('raw_material_id', $rawMaterial->id)
                ->latest()
                ->first()
                ?->price ?? 0;
            
            $totalCost += $latestPrice * $quantity;
        }

        return $totalCost;
    }

    /**
     * Find cheaper alternatives
     */
    private function findCheaperAlternatives(\App\Models\MenuItem $menuItem): array
    {
        $alternatives = [];
        
        foreach ($menuItem->rawMaterials as $rawMaterial) {
            // Get current price
            $currentPrice = PurchaseItem::where('raw_material_id', $rawMaterial->id)
                ->latest()
                ->first()
                ?->price ?? 0;
            
            if ($currentPrice <= 0) {
                continue;
            }
            
            // Find similar raw materials (same unit, similar name)
            $similarMaterials = RawMaterial::where('id', '!=', $rawMaterial->id)
                ->where('unit', $rawMaterial->unit)
                ->where('is_active', true)
                ->get();
            
            foreach ($similarMaterials as $similar) {
                $similarPrice = PurchaseItem::where('raw_material_id', $similar->id)
                    ->latest()
                    ->first()
                    ?->price ?? null;
                
                if ($similarPrice && $similarPrice < $currentPrice) {
                    $savings = ($currentPrice - $similarPrice) * $rawMaterial->pivot->quantity_per_portion;
                    $savingsPercent = (($currentPrice - $similarPrice) / $currentPrice) * 100;
                    
                    if ($savingsPercent >= 5) { // Only suggest if savings >= 5%
                        $alternatives[] = [
                            'current_material' => [
                                'id' => $rawMaterial->id,
                                'name' => $rawMaterial->name,
                                'price' => $currentPrice,
                            ],
                            'alternative_material' => [
                                'id' => $similar->id,
                                'name' => $similar->name,
                                'price' => $similarPrice,
                            ],
                            'savings_per_unit' => $currentPrice - $similarPrice,
                            'savings_per_portion' => $savings,
                            'savings_percent' => round($savingsPercent, 2),
                        ];
                    }
                }
            }
        }
        
        // Sort by savings (highest first)
        usort($alternatives, fn($a, $b) => $b['savings_per_portion'] <=> $a['savings_per_portion']);
        
        return $alternatives;
    }

    /**
     * Analyze cost trends
     */
    public function analyzeCostTrends(int $rawMaterialId, int $days = 30): array
    {
        $startDate = Carbon::today()->subDays($days);
        
        $purchases = PurchaseItem::where('raw_material_id', $rawMaterialId)
            ->whereHas('purchase', function ($q) use ($startDate) {
                $q->where('purchase_date', '>=', $startDate);
            })
            ->orderBy('created_at')
            ->get();

        if ($purchases->isEmpty()) {
            return [];
        }

        $prices = $purchases->pluck('price')->toArray();
        $avgPrice = array_sum($prices) / count($prices);
        $trend = $this->calculateTrend($prices);

        return [
            'raw_material_id' => $rawMaterialId,
            'period' => $days,
            'average_price' => $avgPrice,
            'trend' => $trend, // 'increasing', 'decreasing', 'stable'
            'price_changes' => $prices,
        ];
    }

    /**
     * Calculate price trend
     */
    private function calculateTrend(array $prices): string
    {
        if (count($prices) < 2) {
            return 'stable';
        }

        $firstHalf = array_slice($prices, 0, floor(count($prices) / 2));
        $secondHalf = array_slice($prices, floor(count($prices) / 2));

        $firstAvg = array_sum($firstHalf) / count($firstHalf);
        $secondAvg = array_sum($secondHalf) / count($secondHalf);

        $change = (($secondAvg - $firstAvg) / $firstAvg) * 100;

        if ($change > 5) return 'increasing';
        if ($change < -5) return 'decreasing';
        return 'stable';
    }

    /**
     * Generate all predictions and recommendations
     */
    public function generateAllPredictions(): void
    {
        $rawMaterials = RawMaterial::where('is_active', true)->get();

        foreach ($rawMaterials as $rawMaterial) {
            // Predict stock depletion
            $this->predictStockDepletion($rawMaterial->id);
            
            // Recommend purchase quantity
            $this->recommendPurchaseQuantity($rawMaterial->id);
        }
    }
}
