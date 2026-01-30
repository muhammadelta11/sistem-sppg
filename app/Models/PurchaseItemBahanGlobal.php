<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseItemBahanGlobal extends Model
{
    use HasFactory;

    protected $table = 'purchase_items_bahan_global';

    protected $fillable = [
        'purchase_id',
        'master_bahan_global_id',
        'quantity',
        'unit',
        'unit_price',
        'total_price',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function masterBahanGlobal(): BelongsTo
    {
        return $this->belongsTo(MasterBahanGlobal::class, 'master_bahan_global_id');
    }
}
