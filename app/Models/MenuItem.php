<?php

namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuItem extends Model
{
    use HasFactory, BelongsToSppg;

    protected $fillable = [
        'sppg_id',
        'menu_id',
        'date',
        'meal_type',
        'dish_name',
        'portions',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function rawMaterials(): BelongsToMany
    {
        return $this->belongsToMany(RawMaterial::class, 'menu_item_raw_materials')
            ->withPivot('quantity_per_portion')
            ->withTimestamps();
    }

    public function cookingRecords(): HasMany
    {
        return $this->hasMany(DailyCookingRecord::class);
    }

    public function nutritionAnalyses(): HasMany
    {
        return $this->hasMany(MenuNutritionAnalysis::class);
    }
}
