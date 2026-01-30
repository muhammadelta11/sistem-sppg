<?php

namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AjukanBahan extends Model
{
    use HasFactory, BelongsToSppg, SoftDeletes;

    protected $table = 'ajukan_bahan';

    protected $fillable = [
        'sppg_id',
        'menu_date',
        'total_porsi',
        'recipients',
        'bahan_pokok',
        'bahan_masak',
        'catatan',
        'status', // Status untuk Dapur: pending, diproses, masuk
        'admin_status', // Status untuk Admin SPPG: pengajuan, draft belanja, diproses, selesai, dibatalkan
        'created_by',
        'processed_by',
        'processed_at',
    ];

    protected $casts = [
        'menu_date' => 'date',
        'total_porsi' => 'integer',
        'recipients' => 'array',
        'bahan_pokok' => 'array',
        'bahan_masak' => 'array',
        'processed_at' => 'datetime',
    ];

    public const STATUSES = [
        'pengajuan' => 'Pengajuan',
        'pending' => 'Pending',
        'diproses' => 'Diproses',
        'diterima' => 'Diterima',
        'ditolak' => 'Ditolak',
    ];

    /**
     * Get user who created this request (Ahli Gizi)
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get user who processed this request (Admin SPPG)
     */
    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
