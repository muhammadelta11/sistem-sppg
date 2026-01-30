<?php

namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StockBahanDapur extends Model
{
    use HasFactory, BelongsToSppg, SoftDeletes;

    protected $table = 'stock_bahan_dapur';

    protected $fillable = [
        'sppg_id',
        'master_bahan_global_id',
        'quantity',
        'status',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
    ];

    public const STATUSES = [
        'ada' => 'Ada',
        'hampir_habis' => 'Hampir Habis',
        'habis' => 'Habis',
    ];

    /**
     * Get the master bahan global
     */
    public function masterBahanGlobal(): BelongsTo
    {
        return $this->belongsTo(MasterBahanGlobal::class, 'master_bahan_global_id');
    }

    /**
     * Get the user who created this record
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
