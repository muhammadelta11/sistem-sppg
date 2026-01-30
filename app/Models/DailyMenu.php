<?php

namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DailyMenu extends Model
{
    use HasFactory, BelongsToSppg, SoftDeletes;

    protected $fillable = [
        'sppg_id',
        'menu_date',
        'recipient_category',
        'menu_name',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'menu_date' => 'date',
    ];

    /**
     * Recipient categories (same as MitraRecipientRequirement)
     */
    public const CATEGORIES = [
        'paud' => 'PAUD',
        'tk' => 'TK',
        'mi' => 'MI',
        'sd' => 'SD',
        'mts' => 'MTS',
        'smp' => 'SMP',
        'sma' => 'SMA',
        'smk' => 'SMK',
        'ma' => 'MA',
        'lansia' => 'Lansia',
        'ibu_hamil' => 'Ibu Hamil',
        'anak_jalanan' => 'Anak Jalanan',
    ];

    /**
     * Get raw materials for this menu
     */
    public function rawMaterials(): HasMany
    {
        return $this->hasMany(DailyMenuRawMaterial::class);
    }

    /**
     * Get user who created this menu
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get total raw materials quantity for this menu
     */
    public function getTotalRawMaterialsAttribute()
    {
        return $this->rawMaterials()->sum('total_quantity');
    }
}
