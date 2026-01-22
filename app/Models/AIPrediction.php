<?php

namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AIPrediction extends Model
{
    use HasFactory, BelongsToSppg;

    protected $table = 'ai_predictions';

    protected $fillable = [
        'sppg_id',
        'type',
        'raw_material_id',
        'prediction_date',
        'predicted_value',
        'predicted_unit',
        'confidence_score',
        'input_data',
        'model_parameters',
        'status',
        'validated_by',
        'validated_at',
        'validation_notes',
    ];

    protected $casts = [
        'prediction_date' => 'date',
        'predicted_value' => 'decimal:2',
        'confidence_score' => 'decimal:2',
        'input_data' => 'array',
        'model_parameters' => 'array',
        'validated_at' => 'datetime',
    ];

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class);
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }
}
