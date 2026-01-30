<?php

namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MenuRecipe extends Model
{
    use HasFactory, BelongsToSppg, SoftDeletes;

    protected $fillable = [
        'sppg_id',
        'category',
        'recipe_name',
        'description',
        'cooking_instructions',
        'notes',
        'created_by',
    ];

    public const CATEGORIES = [
        'main' => 'Menu Utama',
        'side' => 'Sayur/Pelengkap',
        'fruit' => 'Buah/Pelengkap',
        'drink' => 'Minuman',
    ];

    public function ingredients(): HasMany
    {
        return $this->hasMany(RecipeIngredient::class)->orderBy('order');
    }

    public function bahanMasak(): HasMany
    {
        return $this->hasMany(RecipeBahanMasak::class, 'menu_recipe_id')->orderBy('order');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
