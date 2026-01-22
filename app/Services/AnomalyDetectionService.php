<?php

namespace App\Services;

use App\Models\AnomalyAlert;
use App\Models\PurchaseItem;
use App\Models\Invoice;
use App\Models\RawMaterial;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnomalyDetectionService
{
    protected NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Detect price spike
     */
    public function detectPriceSpike(int $purchaseItemId): ?AnomalyAlert
    {
        $purchaseItem = PurchaseItem::with('rawMaterial')->findOrFail($purchaseItemId);
        
        // Get average price from last 30 days
        $avgPrice = PurchaseItem::where('raw_material_id', $purchaseItem->raw_material_id)
            ->where('id', '!=', $purchaseItemId)
            ->whereHas('purchase', function ($q) {
                $q->where('purchase_date', '>=', Carbon::today()->subDays(30));
            })
            ->avg('price');

        if (!$avgPrice) {
            return null;
        }

        // Check if current price is significantly higher (20%+)
        $priceIncrease = (($purchaseItem->price - $avgPrice) / $avgPrice) * 100;

        if ($priceIncrease >= 20) {
            $alert = AnomalyAlert::create([
                'type' => 'price_spike',
                'title' => 'Kenaikan Harga Signifikan: ' . $purchaseItem->rawMaterial->name,
                'description' => "Harga {$purchaseItem->rawMaterial->name} naik {$priceIncrease}% dari rata-rata 30 hari terakhir",
                'severity' => $priceIncrease >= 50 ? 'critical' : ($priceIncrease >= 30 ? 'high' : 'medium'),
                'raw_material_id' => $purchaseItem->raw_material_id,
                'purchase_id' => $purchaseItem->purchase_id,
                'anomaly_data' => [
                    'current_price' => $purchaseItem->price,
                    'average_price' => $avgPrice,
                    'increase_percentage' => $priceIncrease,
                ],
                'comparison_data' => [
                    'period' => '30_days',
                    'average_price' => $avgPrice,
                ],
                'status' => 'active',
            ]);

            $this->notificationService->sendAnomalyAlert($alert->id);

            return $alert;
        }

        return null;
    }

    /**
     * Detect consumption anomaly
     */
    public function detectConsumptionAnomaly(int $rawMaterialId): ?AnomalyAlert
    {
        $rawMaterial = RawMaterial::findOrFail($rawMaterialId);
        
        // Get average daily consumption
        $avgDaily = $this->calculateAverageDailyConsumption($rawMaterialId);
        
        // Get today's consumption
        $todayConsumption = \App\Models\StockMovement::where('raw_material_id', $rawMaterialId)
            ->where('type', 'out')
            ->whereDate('created_at', Carbon::today())
            ->sum('quantity');

        if ($avgDaily <= 0) {
            return null;
        }

        // Check if today's consumption is significantly different (50%+)
        $deviation = abs($todayConsumption - $avgDaily) / $avgDaily * 100;

        if ($deviation >= 50) {
            $alert = AnomalyAlert::create([
                'type' => 'consumption_anomaly',
                'title' => 'Anomali Konsumsi: ' . $rawMaterial->name,
                'description' => "Konsumsi hari ini ({$todayConsumption} {$rawMaterial->unit}) berbeda {$deviation}% dari rata-rata ({$avgDaily} {$rawMaterial->unit}/hari)",
                'severity' => $deviation >= 100 ? 'high' : 'medium',
                'raw_material_id' => $rawMaterialId,
                'anomaly_data' => [
                    'today_consumption' => $todayConsumption,
                    'average_consumption' => $avgDaily,
                    'deviation_percentage' => $deviation,
                ],
                'status' => 'active',
            ]);

            $this->notificationService->sendAnomalyAlert($alert->id);

            return $alert;
        }

        return null;
    }

    /**
     * Detect waste
     */
    public function detectWaste(int $breakLossRecordId): ?AnomalyAlert
    {
        $breakLoss = \App\Models\BreakLossRecord::with('rawMaterial')->findOrFail($breakLossRecordId);
        
        // Get average break/loss for this material
        $avgBreakLoss = \App\Models\BreakLossRecord::where('raw_material_id', $breakLoss->raw_material_id)
            ->where('id', '!=', $breakLossRecordId)
            ->where('date', '>=', Carbon::today()->subDays(30))
            ->avg('quantity');

        if (!$avgBreakLoss || $avgBreakLoss <= 0) {
            return null;
        }

        // Check if current break/loss is significantly higher
        $increase = (($breakLoss->quantity - $avgBreakLoss) / $avgBreakLoss) * 100;

        if ($increase >= 50) {
            $alert = AnomalyAlert::create([
                'type' => 'waste_detected',
                'title' => 'Pemborosan Terdeteksi: ' . $breakLoss->rawMaterial->name,
                'description' => "Break/Loss hari ini ({$breakLoss->quantity} {$breakLoss->rawMaterial->unit}) meningkat {$increase}% dari rata-rata",
                'severity' => $increase >= 100 ? 'high' : 'medium',
                'raw_material_id' => $breakLoss->raw_material_id,
                'anomaly_data' => [
                    'current_quantity' => $breakLoss->quantity,
                    'average_quantity' => $avgBreakLoss,
                    'increase_percentage' => $increase,
                ],
                'status' => 'active',
            ]);

            $this->notificationService->sendAnomalyAlert($alert->id);

            return $alert;
        }

        return null;
    }

    /**
     * Calculate average daily consumption
     */
    private function calculateAverageDailyConsumption(int $rawMaterialId, int $days = 30): float
    {
        $startDate = Carbon::today()->subDays($days);
        
        $totalConsumption = \App\Models\StockMovement::where('raw_material_id', $rawMaterialId)
            ->where('type', 'out')
            ->where('created_at', '>=', $startDate)
            ->sum('quantity');

        return $totalConsumption / $days;
    }

    /**
     * Run all anomaly detection
     */
    public function runAllDetections(): void
    {
        // Detect price spikes from recent purchases
        $recentPurchases = PurchaseItem::whereHas('purchase', function ($q) {
            $q->where('purchase_date', '>=', Carbon::today()->subDays(7));
        })->get();

        foreach ($recentPurchases as $item) {
            $this->detectPriceSpike($item->id);
        }

        // Detect consumption anomalies
        $rawMaterials = RawMaterial::where('is_active', true)->get();
        foreach ($rawMaterials as $rawMaterial) {
            $this->detectConsumptionAnomaly($rawMaterial->id);
        }

        // Detect waste from recent break/loss records
        $recentBreakLoss = \App\Models\BreakLossRecord::where('date', '>=', Carbon::today()->subDays(7))->get();
        foreach ($recentBreakLoss as $breakLoss) {
            $this->detectWaste($breakLoss->id);
        }
    }
}
