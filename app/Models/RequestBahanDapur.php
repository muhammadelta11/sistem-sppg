<?php

namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class RequestBahanDapur extends Model
{
    use HasFactory, BelongsToSppg, SoftDeletes;

    protected $table = 'request_bahan_dapur';

    protected $fillable = [
        'sppg_id',
        'tipe_request',
        'stock_bahan_dapur_id',
        'master_bahan_global_id',
        'kegunaan',
        'perkiraan_per_porsi',
        'satuan_per_porsi',
        'catatan',
        'status',
        'created_by',
        'processed_by',
        'processed_at',
    ];

    protected $casts = [
        'perkiraan_per_porsi' => 'decimal:4',
        'processed_at' => 'datetime',
    ];

    public const TIPE_REQUEST = [
        'bahan_lama' => 'Bahan Lama',
        'bahan_baru' => 'Bahan Baru',
    ];

    public const STATUSES = [
        'pending' => 'Pending',
        'diproses' => 'Diproses',
        'diterima' => 'Diterima',
        'ditolak' => 'Ditolak',
    ];

    /**
     * Get stock bahan dapur (for bahan lama)
     */
    public function stockBahanDapur(): BelongsTo
    {
        return $this->belongsTo(StockBahanDapur::class, 'stock_bahan_dapur_id');
    }

    /**
     * Get master bahan global (for bahan baru)
     */
    public function masterBahanGlobal(): BelongsTo
    {
        return $this->belongsTo(MasterBahanGlobal::class, 'master_bahan_global_id');
    }

    /**
     * Get user who created this request
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get user who processed this request
     */
    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
