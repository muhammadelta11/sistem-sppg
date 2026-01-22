<?php

namespace App\Console\Commands;

use App\Services\ShoppingListService;
use Illuminate\Console\Command;

class ResetUnpurchasedShoppingList extends Command
{
    protected $signature = 'sppg:reset-unpurchased-shopping-list';
    protected $description = 'Reset shopping list yang belum dibeli untuk muncul lagi besok';

    public function handle(ShoppingListService $service): int
    {
        $this->info("Resetting unpurchased shopping list items...");
        
        $service->resetUnpurchasedItems();
        
        $this->info("Unpurchased items reset successfully!");
        
        return Command::SUCCESS;
    }
}
