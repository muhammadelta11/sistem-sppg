<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillingItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'billing_id',
        'service_date',
        'description',
        'portions',
        'price_per_portion',
        'total_price',
    ];

    protected $casts = [
        'service_date' => 'date',
        'price_per_portion' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function billing(): BelongsTo
    {
        return $this->belongsTo(Billing::class);
    }
}
