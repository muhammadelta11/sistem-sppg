<?php

namespace App\Console\Commands;

use App\Services\InvoiceService;
use Illuminate\Console\Command;

class CheckOverdueInvoices extends Command
{
    protected $signature = 'sppg:check-overdue-invoices';
    protected $description = 'Check dan update status invoice yang jatuh tempo';

    public function handle(InvoiceService $service): int
    {
        $this->info("Checking for overdue invoices...");
        
        $service->checkOverdueInvoices();
        
        $this->info("Overdue invoices check completed!");
        
        return Command::SUCCESS;
    }
}
