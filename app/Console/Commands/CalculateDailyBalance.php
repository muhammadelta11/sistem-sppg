<?php

namespace App\Console\Commands;

use App\Services\DailyBalanceService;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CalculateDailyBalance extends Command
{
    protected $signature = 'sppg:calculate-daily-balance {date? : Date to calculate (Y-m-d)}';
    protected $description = 'Calculate daily balance untuk tanggal tertentu';

    public function handle(DailyBalanceService $service): int
    {
        $date = $this->argument('date') 
            ? Carbon::parse($this->argument('date'))
            : Carbon::today();
        
        $this->info("Calculating daily balance for {$date->format('Y-m-d')}...");
        
        $balance = $service->calculateDailyBalance($date);
        
        $this->info("Daily balance calculated:");
        $this->line("  Opening Balance: Rp " . number_format($balance->opening_balance, 0, ',', '.'));
        $this->line("  Income: Rp " . number_format($balance->income, 0, ',', '.'));
        $this->line("  Expense: Rp " . number_format($balance->expense, 0, ',', '.'));
        $this->line("  Closing Balance: Rp " . number_format($balance->closing_balance, 0, ',', '.'));
        
        return Command::SUCCESS;
    }
}
