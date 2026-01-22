<?php

namespace App\Services;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\RawMaterial;
use App\Models\ShoppingList;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ShoppingListService
{
    /**
     * Generate shopping list berdasarkan menu plan
     */
    public function generateFromMenu(Menu $menu, int $daysAhead = 1): void
    {
        $targetDate = Carbon::today()->addDays($daysAhead);
        
        // Ambil menu items untuk tanggal target
        $menuItems = $menu->items()
            ->whereDate('date', $targetDate)
            ->get();

        foreach ($menuItems as $menuItem) {
            // Hitung kebutuhan bahan baku per menu item
            foreach ($menuItem->rawMaterials as $rawMaterial) {
                $requiredQuantity = $rawMaterial->pivot->quantity_per_portion * $menuItem->portions;
                
                // Cek apakah sudah ada di shopping list untuk tanggal yang sama
                $existing = ShoppingList::where('shopping_date', $targetDate)
                    ->where('raw_material_id', $rawMaterial->id)
                    ->where('status', 'pending')
                    ->first();

                if ($existing) {
                    // Tambahkan ke quantity yang sudah ada
                    $existing->required_quantity += $requiredQuantity;
                    $existing->save();
                } else {
                    // Buat baru
                    ShoppingList::create([
                        'shopping_date' => $targetDate,
                        'raw_material_id' => $rawMaterial->id,
                        'required_quantity' => $requiredQuantity,
                        'unit' => $rawMaterial->unit,
                        'status' => 'pending',
                        'days_ahead' => $daysAhead,
                    ]);
                }
            }
        }
    }

    /**
     * Generate shopping list untuk beberapa hari ke depan
     */
    public function generateForDaysAhead(int $daysAhead = 7): void
    {
        $activeMenus = Menu::where('status', 'active')
            ->where('start_date', '<=', Carbon::today()->addDays($daysAhead))
            ->where('end_date', '>=', Carbon::today())
            ->get();

        foreach ($activeMenus as $menu) {
            for ($i = 1; $i <= $daysAhead; $i++) {
                $this->generateFromMenu($menu, $i);
            }
        }
    }

    /**
     * Hapus shopping list yang sudah dibeli
     */
    public function markAsPurchased(int $shoppingListId, int $purchaseId): void
    {
        $shoppingList = ShoppingList::findOrFail($shoppingListId);
        $shoppingList->update([
            'status' => 'purchased',
            'purchase_id' => $purchaseId,
            'purchased_date' => Carbon::today(),
        ]);
    }

    /**
     * Reset shopping list yang belum dibeli untuk muncul lagi besok
     */
    public function resetUnpurchasedItems(): void
    {
        $yesterday = Carbon::yesterday();
        
        $unpurchased = ShoppingList::where('shopping_date', $yesterday)
            ->where('status', 'pending')
            ->get();

        foreach ($unpurchased as $item) {
            // Pindahkan ke hari ini
            $item->update([
                'shopping_date' => Carbon::today(),
                'days_ahead' => 0,
            ]);
        }
    }

    /**
     * Get shopping list untuk tanggal tertentu
     */
    public function getShoppingListForDate(Carbon $date, int $daysAhead = null)
    {
        $query = ShoppingList::with('rawMaterial')
            ->where('shopping_date', $date)
            ->where('status', 'pending');

        if ($daysAhead !== null) {
            $query->where('days_ahead', $daysAhead);
        }

        return $query->get();
    }
}
