<?php

namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PenggunaanBahan extends Model
{
    use HasFactory, BelongsToSppg, SoftDeletes;

    protected $table = 'penggunaan_bahan';

    protected $fillable = [
        'sppg_id',
        'tanggal_penggunaan',
        'menu_yang_dibuat',
        'bahan_yang_digunakan',
        'catatan',
        'created_by',
    ];

    protected $casts = [
        'tanggal_penggunaan' => 'date',
        'menu_yang_dibuat' => 'array',
        'bahan_yang_digunakan' => 'array',
    ];

    /**
     * Get the user who created this record
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the bahan global used (via pivot table)
     */
    public function bahanGlobal(): BelongsToMany
    {
        return $this->belongsToMany(
            StockBahanDapur::class,
            'penggunaan_bahan_bahan_global',
            'penggunaan_bahan_id',
            'stock_bahan_dapur_id'
        )->withTimestamps();
    }
}
