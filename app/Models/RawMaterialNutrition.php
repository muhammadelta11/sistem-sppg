<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RawMaterialNutrition extends Model
{
    use HasFactory;

    protected $table = 'raw_material_nutrition';

    protected $fillable = [
        'raw_material_id',
        'calories',
        'protein',
        'carbs',
        'fat',
        'fiber',
        'sodium',
        'sugar',
        'unit',
        'source',
    ];

    protected $casts = [
        'calories' => 'decimal:2',
        'protein' => 'decimal:2',
        'carbs' => 'decimal:2',
        'fat' => 'decimal:2',
        'fiber' => 'decimal:2',
        'sodium' => 'decimal:2',
        'sugar' => 'decimal:2',
    ];

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class);
    }
}
