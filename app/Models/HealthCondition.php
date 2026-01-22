<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class HealthCondition extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'restricted_foods',
        'recommended_foods',
        'is_active',
    ];

    protected $casts = [
        'restricted_foods' => 'array',
        'recommended_foods' => 'array',
        'is_active' => 'boolean',
    ];

    public function beneficiaries(): BelongsToMany
    {
        return $this->belongsToMany(Beneficiary::class, 'beneficiary_health_conditions')
            ->withPivot('notes', 'diagnosed_date')
            ->withTimestamps();
    }
}
