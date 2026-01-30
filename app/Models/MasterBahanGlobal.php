<?php

namespace App\Models;

use App\Models\Traits\BelongsToSppg;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterBahanGlobal extends Model
{
    use HasFactory, BelongsToSppg, SoftDeletes;

    protected $table = 'master_bahan_global';

    protected $fillable = [
        'sppg_id',
        'nama_bahan',
        'satuan',
        'batas_hampir_habis',
        'batas_habis',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'batas_hampir_habis' => 'decimal:2',
        'batas_habis' => 'decimal:2',
    ];

    /**
     * Get the user who created this record
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
