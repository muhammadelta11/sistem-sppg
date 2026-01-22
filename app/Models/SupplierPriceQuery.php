<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierPriceQuery extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'supplier_contact_id',
        'raw_material_id',
        'status',
        'quoted_price',
        'quoted_stock',
        'response_notes',
        'contacted_at',
        'responded_at',
        'recommendation',
    ];

    protected $casts = [
        'quoted_price' => 'decimal:2',
        'quoted_stock' => 'decimal:2',
        'contacted_at' => 'datetime',
        'responded_at' => 'datetime',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function supplierContact(): BelongsTo
    {
        return $this->belongsTo(SupplierContact::class);
    }

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class);
    }
}
