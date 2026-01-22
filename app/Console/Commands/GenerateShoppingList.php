<?php

namespace App\Console\Commands;

use App\Services\ShoppingListService;
use Illuminate\Console\Command;

class GenerateShoppingList extends Command
{
    protected $signature = 'sppg:generate-shopping-list {days=7 : Number of days ahead}';
    protected $description = 'Generate shopping list berdasarkan menu plan';

    public function handle(ShoppingListService $service): int
    {
        $days = (int) $this->argument('days');
        
        $this->info("Generating shopping list for {$days} days ahead...");
        
        $service->generateForDaysAhead($days);
        
        $this->info("Shopping list generated successfully!");
        
        return Command::SUCCESS;
    }
}
