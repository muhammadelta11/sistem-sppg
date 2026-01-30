<?php

namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class RecipientNeed extends Model
{
    use HasFactory, BelongsToSppg, SoftDeletes;

    protected $fillable = [
        'sppg_id',
        'recipient_type',
        'total_people',
        'meals_per_day',
        'start_date',
        'end_date',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'total_people' => 'integer',
        'meals_per_day' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Recipient types constants
     */
    public const RECIPIENT_TYPES = [
        'paud' => 'PAUD',
        'tk' => 'TK',
        'sd' => 'SD',
        'smp' => 'SMP',
        'sma' => 'SMA',
        'smk' => 'SMK',
        'pesantren' => 'Pesantren',
        'lansia' => 'Lansia',
        'ibu_hamil' => 'Ibu Hamil',
        'anak_jalanan' => 'Anak Jalanan',
    ];

    /**
     * Get SPPG that owns this recipient need
     */
    public function sppg(): BelongsTo
    {
        return $this->belongsTo(Sppg::class);
    }

    /**
     * Get total portions per day
     */
    public function getTotalPortionsPerDayAttribute(): int
    {
        return $this->total_people * $this->meals_per_day;
    }

    /**
     * Check if need is currently active (within date range)
     */
    public function isCurrentlyActive(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        $today = now()->startOfDay();
        
        if ($this->start_date->isFuture()) {
            return false;
        }

        if ($this->end_date && $this->end_date->isPast()) {
            return false;
        }

        return true;
    }

    /**
     * Scope: Only active needs
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Currently active (within date range)
     */
    public function scopeCurrentlyActive($query)
    {
        $today = now()->startOfDay();
        return $query->where('is_active', true)
            ->where('start_date', '<=', $today)
            ->where(function ($q) use ($today) {
                $q->whereNull('end_date')
                  ->orWhere('end_date', '>=', $today);
            });
    }

    /**
     * Scope: By recipient type
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('recipient_type', $type);
    }
}
