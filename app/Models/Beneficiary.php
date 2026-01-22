<?php

namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Beneficiary extends Model
{
    use HasFactory, BelongsToSppg;

    protected $fillable = [
        'sppg_id',
        'name',
        'code',
        'beneficiary_category_id',
        'birth_date',
        'gender',
        'address',
        'phone',
        'institution_id',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(BeneficiaryCategory::class, 'beneficiary_category_id');
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function healthConditions(): BelongsToMany
    {
        return $this->belongsToMany(HealthCondition::class, 'beneficiary_health_conditions')
            ->withPivot('notes', 'diagnosed_date')
            ->withTimestamps();
    }
}
