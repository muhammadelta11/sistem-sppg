<?php

namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BahanMasukDapur extends Model
{
    use HasFactory, BelongsToSppg;

    protected $table = 'bahan_masuk_dapur';

    protected $fillable = [
        'sppg_id',
        'pembelanjaan_id',
        'ajukan_bahan_id',
        'menu_date',
        'admin_status',
        'dapur_status',
        'total_porsi',
        'recipients',
        'bahan_pokok_selected',
        'bahan_masak_selected',
        'confirmed_at',
        'confirmed_by',
    ];

    protected $casts = [
        'menu_date' => 'date',
        'recipients' => 'array',
        'bahan_pokok_selected' => 'array',
        'bahan_masak_selected' => 'array',
        'confirmed_at' => 'datetime',
    ];

    public function pembelanjaan(): BelongsTo
    {
        return $this->belongsTo(Pembelanjaan::class);
    }

    public function ajukanBahan(): BelongsTo
    {
        return $this->belongsTo(AjukanBahan::class);
    }

    public function confirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}
