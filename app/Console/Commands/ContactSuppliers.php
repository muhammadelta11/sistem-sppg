<?php

namespace App\Console\Commands;

use App\Services\SupplierContactService;
use App\Models\Supplier;
use Illuminate\Console\Command;

class ContactSuppliers extends Command
{
    protected $signature = 'sppg:contact-suppliers {--supplier-id= : Specific supplier ID}';
    protected $description = 'Contact suppliers untuk cek harga dan stok';

    public function handle(SupplierContactService $service): int
    {
        $supplierId = $this->option('supplier-id');
        
        if ($supplierId) {
            $suppliers = Supplier::where('id', $supplierId)->where('is_active', true)->get();
        } else {
            $suppliers = Supplier::where('is_active', true)->get();
        }
        
        $this->info("Contacting " . $suppliers->count() . " supplier(s)...");
        
        foreach ($suppliers as $supplier) {
            $this->info("Processing supplier: {$supplier->name}");
            
            try {
                $contact = $supplier->contacts()->where('is_primary', true)->first();
                
                if (!$contact) {
                    $this->warn("No primary contact found for {$supplier->name}");
                    continue;
                }
                
                $service->queryPriceAndStock($supplier, $contact);
                $this->info("  ✓ Contacted successfully");
            } catch (\Exception $e) {
                $this->error("  ✗ Error: " . $e->getMessage());
            }
        }
        
        $this->info("Supplier contact process completed!");
        
        return Command::SUCCESS;
    }
}
