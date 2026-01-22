<?php

namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoundationStock extends Model
{
    use HasFactory, BelongsToSppg;

    protected $fillable = [
        'sppg_id',
        'raw_material_id',
        'quantity',
        'unit',
        'purchase_date',
        'unit_price',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
    ];

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
