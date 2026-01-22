<?php

namespace App\Console\Commands;

use App\Services\BillingService;
use Illuminate\Console\Command;
use Carbon\Carbon;

class GenerateBillings extends Command
{
    protected $signature = 'sppg:generate-billings {start-date?} {end-date?}';
    protected $description = 'Generate billing untuk semua instansi';

    public function handle(BillingService $service): int
    {
        $startDate = $this->argument('start-date') 
            ? Carbon::parse($this->argument('start-date'))
            : Carbon::now()->startOfMonth();
        
        $endDate = $this->argument('end-date')
            ? Carbon::parse($this->argument('end-date'))
            : Carbon::now()->endOfMonth();
        
        $this->info("Generating billings from {$startDate->format('Y-m-d')} to {$endDate->format('Y-m-d')}...");
        
        $billings = $service->generateBillingsForAllInstitutions($startDate, $endDate);
        
        $this->info("Generated " . count($billings) . " billing(s) successfully!");
        
        foreach ($billings as $billing) {
            $this->line("  - {$billing->billing_number}: Rp " . number_format($billing->total_amount, 0, ',', '.'));
        }
        
        return Command::SUCCESS;
    }
}
