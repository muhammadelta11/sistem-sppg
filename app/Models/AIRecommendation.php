<?php

namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AIRecommendation extends Model
{
    use HasFactory, BelongsToSppg;

    protected $table = 'ai_recommendations';

    protected $fillable = [
        'sppg_id',
        'type',
        'raw_material_id',
        'menu_id',
        'supplier_id',
        'recommendation',
        'recommendation_data',
        'expected_benefit',
        'confidence_score',
        'status',
        'accepted_by',
        'accepted_at',
        'rejection_reason',
    ];

    protected $casts = [
        'recommendation_data' => 'array',
        'expected_benefit' => 'decimal:2',
        'confidence_score' => 'decimal:2',
        'accepted_at' => 'datetime',
    ];

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class);
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function accepter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'accepted_by');
    }

    public function accept(User $user): void
    {
        $this->update([
            'status' => 'accepted',
            'accepted_by' => $user->id,
            'accepted_at' => now(),
        ]);
    }

    public function reject(string $reason): void
    {
        $this->update([
            'status' => 'rejected',
            'rejection_reason' => $reason,
        ]);
    }
}
