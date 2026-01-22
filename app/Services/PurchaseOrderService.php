<?php

namespace App\Services;

use App\Models\PurchaseOrder;
use App\Models\PoItem;
use App\Models\ShoppingList;
use App\Models\Supplier;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Support\Str;

class PurchaseOrderService
{
    public function __construct(
        private NotificationService $notificationService
    ) {}
    /**
     * Generate PO otomatis dari shopping list
     */
    public function generateFromShoppingList(string $type = 'daily', ?Carbon $targetDate = null): PurchaseOrder
    {
        $targetDate = $targetDate ?? Carbon::today()->addDay();
        
        $shoppingLists = ShoppingList::with('rawMaterial')
            ->where('shopping_date', $targetDate)
            ->where('status', 'pending')
            ->get();

        // Group by supplier (untuk sementara, bisa dikembangkan lebih lanjut)
        $supplier = Supplier::where('is_active', true)->first();
        
        $po = PurchaseOrder::create([
            'po_number' => $this->generatePONumber($type),
            'type' => $type,
            'order_date' => Carbon::today(),
            'target_date' => $targetDate,
            'status' => 'draft',
            'supplier_id' => $supplier?->id,
            'created_by' => auth()->id(),
        ]);

        foreach ($shoppingLists as $shoppingItem) {
            PoItem::create([
                'purchase_order_id' => $po->id,
                'raw_material_id' => $shoppingItem->raw_material_id,
                'quantity' => $shoppingItem->required_quantity,
                'unit' => $shoppingItem->unit,
                'estimated_price' => $this->getEstimatedPrice($shoppingItem->raw_material_id),
            ]);
        }

        return $po;
    }

    /**
     * Generate PO number
     */
    private function generatePONumber(string $type): string
    {
        $prefix = $type === 'daily' ? 'PO-D' : 'PO-W';
        $date = Carbon::today()->format('Ymd');
        $random = Str::random(4);
        
        return "{$prefix}-{$date}-{$random}";
    }

    /**
     * Get estimated price dari pembelian terakhir
     */
    private function getEstimatedPrice(int $rawMaterialId): ?float
    {
        $lastPurchase = \App\Models\PurchaseItem::where('raw_material_id', $rawMaterialId)
            ->join('purchases', 'purchase_items.purchase_id', '=', 'purchases.id')
            ->orderBy('purchases.purchase_date', 'desc')
            ->first();

        return $lastPurchase?->unit_price;
    }

    /**
     * Send PO ke supplier, mitra, dan admin
     */
    public function sendPO(PurchaseOrder $po): void
    {
        $po->update(['status' => 'sent']);
        
        // Send notification to relevant roles
        $this->notificationService->create([
            'type' => 'po_sent',
            'title' => 'Purchase Order Dikirim: ' . $po->po_number,
            'message' => "PO {$po->po_number} telah dikirim ke supplier. Target date: {$po->target_date->format('d/m/Y')}",
            'priority' => 'medium',
            'channel' => 'dashboard',
            'metadata' => [
                'po_id' => $po->id,
                'po_number' => $po->po_number,
                'supplier_id' => $po->supplier_id,
            ],
        ]);
    }
}
