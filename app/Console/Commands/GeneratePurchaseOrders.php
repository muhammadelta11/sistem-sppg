<?php

namespace App\Console\Commands;

use App\Services\PurchaseOrderService;
use Illuminate\Console\Command;
use Carbon\Carbon;

class GeneratePurchaseOrders extends Command
{
    protected $signature = 'sppg:generate-purchase-orders {type=daily : Type of PO (daily/weekly)}';
    protected $description = 'Generate Purchase Orders otomatis dari shopping list';

    public function handle(PurchaseOrderService $service): int
    {
        $type = $this->argument('type');
        $targetDate = Carbon::today()->addDay();
        
        $this->info("Generating {$type} purchase order for {$targetDate->format('Y-m-d')}...");
        
        $po = $service->generateFromShoppingList($type, $targetDate);
        
        $this->info("Purchase Order {$po->po_number} generated successfully!");
        
        return Command::SUCCESS;
    }
}
