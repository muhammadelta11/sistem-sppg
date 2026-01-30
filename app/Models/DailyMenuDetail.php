<?php

namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DailyMenuDetail extends Model
{
    use HasFactory, BelongsToSppg, SoftDeletes;

    protected $fillable = [
        'sppg_id',
        'menu_date',
        'recipient_category',
        'main_recipe_id',
        'side_recipe_id',
        'fruit_recipe_id',
        'drink_recipe_id',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'menu_date' => 'date',
    ];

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

    public function mainRecipe(): BelongsTo
    {
        return $this->belongsTo(MenuRecipe::class, 'main_recipe_id');
    }

    public function sideRecipe(): BelongsTo
    {
        return $this->belongsTo(MenuRecipe::class, 'side_recipe_id');
    }

    public function fruitRecipe(): BelongsTo
    {
        return $this->belongsTo(MenuRecipe::class, 'fruit_recipe_id');
    }

    public function drinkRecipe(): BelongsTo
    {
        return $this->belongsTo(MenuRecipe::class, 'drink_recipe_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
