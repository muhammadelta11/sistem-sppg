<?php

namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Institution extends Model
{
    use HasFactory, BelongsToSppg;

    protected $fillable = [
        'sppg_id',
        'name',
        'code',
        'address',
        'contact_person',
        'phone',
        'email',
        'payment_term_days',
        'price_per_portion',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price_per_portion' => 'decimal:2',
    ];

    public function billings(): HasMany
    {
        return $this->hasMany(Billing::class);
    }
}
