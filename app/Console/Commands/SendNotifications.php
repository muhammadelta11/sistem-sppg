<?php

namespace App\Console\Commands;

use App\Services\NotificationService;
use App\Models\RawMaterial;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendNotifications extends Command
{
    protected $signature = 'sppg:send-notifications';
    protected $description = 'Send notifications for stock reminders and invoice due dates';

    protected NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        parent::__construct();
        $this->notificationService = $notificationService;
    }

    public function handle()
    {
        $this->info('Sending notifications...');
        
        // Check low stock
        $rawMaterials = RawMaterial::where('is_active', true)->get();
        foreach ($rawMaterials as $rawMaterial) {
            if ($rawMaterial->current_stock <= $rawMaterial->min_stock) {
                $this->notificationService->sendStockReminder(
                    $rawMaterial->id,
                    $rawMaterial->current_stock,
                    $rawMaterial->min_stock
                );
            }
        }
        
        // Check due invoices
        $dueInvoices = Invoice::where('status', '!=', 'paid')
            ->where('due_date', '<=', Carbon::today()->addDays(3))
            ->get();
        
        foreach ($dueInvoices as $invoice) {
            $this->notificationService->sendInvoiceDueReminder($invoice->id);
        }
        
        $this->info('Notifications sent!');
    }
}
