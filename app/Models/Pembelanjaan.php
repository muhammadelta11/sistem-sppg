<?php

namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pembelanjaan extends Model
{
    use HasFactory, BelongsToSppg, SoftDeletes;

    protected $table = 'pembelanjaan';

    protected $fillable = [
        'sppg_id',
        'ajukan_bahan_id',
        'menu_date',
        'bahan_pokok_selected',
        'bahan_masak_selected',
        'status',
        'catatan',
        'created_by',
        'processed_by',
        'processed_at',
    ];

    protected $casts = [
        'menu_date' => 'date',
        'bahan_pokok_selected' => 'array',
        'bahan_masak_selected' => 'array',
        'processed_at' => 'datetime',
    ];

    public const STATUSES = [
        'pending' => 'Pending',
        'draft belanja' => 'Draft Belanja',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    /**
     * Get ajukan bahan
     */
    public function ajukanBahan(): BelongsTo
    {
        return $this->belongsTo(AjukanBahan::class, 'ajukan_bahan_id');
    }

    /**
     * Get user who created this (Admin SPPG)
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get user who processed this
     */
    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
