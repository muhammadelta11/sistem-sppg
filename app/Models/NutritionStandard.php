<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NutritionStandard extends Model
{
    use HasFactory;

    protected $fillable = [
        'beneficiary_category_id',
        'meal_type',
        'calories_min',
        'calories_max',
        'protein_min',
        'protein_max',
        'carbs_min',
        'carbs_max',
        'fat_min',
        'fat_max',
        'fiber_min',
        'fiber_max',
        'sodium_max',
        'sugar_max',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'calories_min' => 'decimal:2',
        'calories_max' => 'decimal:2',
        'protein_min' => 'decimal:2',
        'protein_max' => 'decimal:2',
        'carbs_min' => 'decimal:2',
        'carbs_max' => 'decimal:2',
        'fat_min' => 'decimal:2',
        'fat_max' => 'decimal:2',
        'fiber_min' => 'decimal:2',
        'fiber_max' => 'decimal:2',
        'sodium_max' => 'decimal:2',
        'sugar_max' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(BeneficiaryCategory::class, 'beneficiary_category_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
