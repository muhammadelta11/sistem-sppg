<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyMenuRawMaterial extends Model
{
    use HasFactory;

    protected $fillable = [
        'daily_menu_id',
        'raw_material_id',
        'quantity_per_portion',
        'unit',
        'total_quantity',
    ];

    protected $casts = [
        'quantity_per_portion' => 'decimal:2',
        'total_quantity' => 'decimal:2',
    ];

    /**
     * Get daily menu
     */
    public function dailyMenu(): BelongsTo
    {
        return $this->belongsTo(DailyMenu::class);
    }

    /**
     * Get raw material
     */
    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class);
    }
}
