<?php

namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RawMaterial extends Model
{
    use HasFactory, BelongsToSppg;

    protected $fillable = [
        'sppg_id',
        'name',
        'code',
        'unit',
        'description',
        'min_stock',
        'current_stock',
    ];

    protected $casts = [
        'min_stock' => 'decimal:2',
        'current_stock' => 'decimal:2',
    ];

    public function menuItems(): BelongsToMany
    {
        return $this->belongsToMany(MenuItem::class, 'menu_item_raw_materials')
            ->withPivot('quantity_per_portion')
            ->withTimestamps();
    }

    public function purchaseOrderItems(): HasMany
    {
        return $this->hasMany(PoItem::class);
    }

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    public function invoiceItems(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function breakLossRecords(): HasMany
    {
        return $this->hasMany(BreakLossRecord::class);
    }

    public function foundationStocks(): HasMany
    {
        return $this->hasMany(FoundationStock::class);
    }

    public function shoppingLists(): HasMany
    {
        return $this->hasMany(ShoppingList::class);
    }

    public function priceQueries(): HasMany
    {
        return $this->hasMany(SupplierPriceQuery::class);
    }

    public function nutrition(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(RawMaterialNutrition::class);
    }
}
