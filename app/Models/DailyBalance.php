<?php

namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyBalance extends Model
{
    use HasFactory, BelongsToSppg;

    protected $fillable = [
        'sppg_id',
        'balance_date',
        'opening_balance',
        'income',
        'expense',
        'closing_balance',
        'notes',
    ];

    protected $casts = [
        'balance_date' => 'date',
        'opening_balance' => 'decimal:2',
        'income' => 'decimal:2',
        'expense' => 'decimal:2',
        'closing_balance' => 'decimal:2',
    ];
}
