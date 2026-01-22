<?php

namespace App\Services;

use App\Models\Purchase;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\PurchaseItem;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    public function __construct(
        private NotificationService $notificationService
    ) {}
    /**
     * Generate invoice otomatis dari purchase
     */
    public function generateFromPurchase(Purchase $purchase, int $paymentTermDays = 30): Invoice
    {
        // Load items with rawMaterial if not loaded
        if (!$purchase->relationLoaded('items')) {
            $purchase->load('items.rawMaterial');
        }

        $invoice = Invoice::create([
            'invoice_number' => $this->generateInvoiceNumber(),
            'supplier_id' => $purchase->supplier_id,
            'purchase_id' => $purchase->id,
            'invoice_date' => Carbon::today(),
            'due_date' => Carbon::today()->addDays($paymentTermDays),
            'total_amount' => $purchase->total_amount ?? 0,
            'status' => 'sent', // Auto-set sebagai 'sent' karena sudah perlu dibayar
            'created_by' => auth()->id(),
        ]);

        // Analisis perbedaan harga dan pemakaian
        $priceDifferences = [];
        $usageDifferences = [];

        foreach ($purchase->items as $purchaseItem) {
            // Cari pembelian sebelumnya untuk bahan yang sama
            $previousPurchase = $this->getPreviousPurchase($purchaseItem->raw_material_id, $purchase->purchase_date);
            
            $previousPrice = $previousPurchase?->unit_price ?? null;
            $priceDiff = $previousPrice ? ($purchaseItem->unit_price - $previousPrice) : null;

            // Hitung pemakaian periode sebelumnya
            $previousUsage = $this->getPreviousPeriodUsage($purchaseItem->raw_material_id, $purchase->purchase_date);
            $usageDiff = $previousUsage ? ($purchaseItem->quantity - $previousUsage) : null;

            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'raw_material_id' => $purchaseItem->raw_material_id,
                'quantity' => $purchaseItem->quantity,
                'unit' => $purchaseItem->unit,
                'unit_price' => $purchaseItem->unit_price,
                'total_price' => $purchaseItem->total_price,
                'previous_price' => $previousPrice,
                'price_difference' => $priceDiff,
                'previous_usage' => $previousUsage,
                'usage_difference' => $usageDiff,
            ]);

            // Load rawMaterial relationship if not loaded
            if (!$purchaseItem->relationLoaded('rawMaterial')) {
                $purchaseItem->load('rawMaterial');
            }

            if ($priceDiff !== null && $purchaseItem->rawMaterial) {
                $priceDifferences[] = "{$purchaseItem->rawMaterial->name}: " . 
                    ($priceDiff > 0 ? '+' : '') . number_format($priceDiff, 0, ',', '.') . 
                    " ({$purchaseItem->rawMaterial->unit})";
            }

            if ($usageDiff !== null && $purchaseItem->rawMaterial) {
                $usageDifferences[] = "{$purchaseItem->rawMaterial->name}: " . 
                    ($usageDiff > 0 ? '+' : '') . number_format($usageDiff, 2, ',', '.') . 
                    " ({$purchaseItem->rawMaterial->unit})";
            }
        }

        // Update notes
        $invoice->update([
            'price_difference_notes' => !empty($priceDifferences) ? implode("\n", $priceDifferences) : null,
            'usage_difference_notes' => !empty($usageDifferences) ? implode("\n", $usageDifferences) : null,
        ]);

        // Auto-request approval jika amount >= threshold
        try {
            $approvalService = app(\App\Services\ApprovalService::class);
            if ($approvalService->isApprovalRequired('invoice', (float) $invoice->total_amount)) {
                $approvalService->requestApproval(
                    Invoice::class,
                    $invoice->id,
                    'invoice',
                    auth()->user() ?? \App\Models\User::first(),
                    (float) $invoice->total_amount,
                    'Invoice otomatis memerlukan approval karena amount >= threshold'
                );
            }
        } catch (\Exception $e) {
            // Log error tapi jangan gagalkan invoice creation
            \Log::warning('Failed to request approval for invoice: ' . $e->getMessage());
        }

        return $invoice;
    }

    /**
     * Get previous purchase untuk raw material yang sama
     */
    private function getPreviousPurchase(int $rawMaterialId, Carbon $beforeDate): ?PurchaseItem
    {
        try {
            return PurchaseItem::where('raw_material_id', $rawMaterialId)
                ->join('purchases', 'purchase_items.purchase_id', '=', 'purchases.id')
                ->where('purchases.purchase_date', '<', $beforeDate)
                ->orderBy('purchases.purchase_date', 'desc')
                ->select('purchase_items.*')
                ->first();
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get previous period usage (dihitung dari porsi yang dibuat)
     */
    private function getPreviousPeriodUsage(int $rawMaterialId, Carbon $beforeDate): ?float
    {
        try {
            // Hitung dari daily cooking records periode sebelumnya (misalnya 30 hari sebelumnya)
            $periodStart = $beforeDate->copy()->subDays(30);
            
            $usage = DB::table('daily_cooking_records')
                ->join('menu_items', 'daily_cooking_records.menu_item_id', '=', 'menu_items.id')
                ->join('menu_item_raw_materials', 'menu_items.id', '=', 'menu_item_raw_materials.menu_item_id')
                ->where('menu_item_raw_materials.raw_material_id', $rawMaterialId)
                ->whereBetween('daily_cooking_records.cooking_date', [$periodStart, $beforeDate])
                ->sum(DB::raw('COALESCE(daily_cooking_records.actual_portions, 0) * COALESCE(menu_item_raw_materials.quantity_per_portion, 0)'));

            return $usage ? (float) $usage : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Generate invoice number
     */
    private function generateInvoiceNumber(): string
    {
        $date = Carbon::today()->format('Ymd');
        $random = Str::random(4);
        return "INV-{$date}-{$random}";
    }

    /**
     * Check dan update status invoice yang jatuh tempo
     */
    public function checkOverdueInvoices(): void
    {
        $overdueInvoices = Invoice::where('status', '!=', 'paid')
            ->where('due_date', '<', Carbon::today())
            ->get();

        foreach ($overdueInvoices as $invoice) {
            $invoice->update(['status' => 'overdue']);
            $this->notificationService->sendInvoiceDueReminder($invoice->id);
        }
    }

    /**
     * Send payment reminder notification
     */
    public function sendPaymentReminder(Invoice $invoice): void
    {
        $this->notificationService->sendInvoiceDueReminder($invoice->id);
    }
}
