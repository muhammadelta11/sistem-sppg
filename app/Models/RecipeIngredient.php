<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecipeIngredient extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_recipe_id',
        'ingredient_name',
        'quantity_per_portion',
        'unit',
        'notes',
        'order',
    ];

    protected $casts = [
        'quantity_per_portion' => 'decimal:2',
        'order' => 'integer',
    ];

    public function menuRecipe(): BelongsTo
    {
        return $this->belongsTo(MenuRecipe::class);
    }

    // No raw_material relation; ingredient name is custom input.
}
