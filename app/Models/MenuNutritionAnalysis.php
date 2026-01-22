<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuNutritionAnalysis extends Model
{
    use HasFactory;

    protected $table = 'menu_nutrition_analysis';

    protected $fillable = [
        'menu_item_id',
        'beneficiary_category_id',
        'total_calories',
        'total_protein',
        'total_carbs',
        'total_fat',
        'total_fiber',
        'total_sodium',
        'total_sugar',
        'compliance_status',
        'compliance_details',
        'contraindications',
        'validated_by',
        'validated_at',
        'validation_notes',
    ];

    protected $casts = [
        'total_calories' => 'decimal:2',
        'total_protein' => 'decimal:2',
        'total_carbs' => 'decimal:2',
        'total_fat' => 'decimal:2',
        'total_fiber' => 'decimal:2',
        'total_sodium' => 'decimal:2',
        'total_sugar' => 'decimal:2',
        'compliance_details' => 'array',
        'contraindications' => 'array',
        'validated_at' => 'datetime',
    ];

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BeneficiaryCategory::class, 'beneficiary_category_id');
    }

    public function beneficiaryCategory(): BelongsTo
    {
        return $this->belongsTo(BeneficiaryCategory::class, 'beneficiary_category_id');
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }
}
