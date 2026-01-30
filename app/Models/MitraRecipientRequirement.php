<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MitraRecipientRequirement extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'mitra_id',
        'recipient_category',
        'total_count',
    ];

    protected $casts = [
        'total_count' => 'integer',
    ];

    /**
     * Recipient categories constants
     */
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

    /**
     * Get Mitra that owns this requirement
     */
    public function mitra(): BelongsTo
    {
        return $this->belongsTo(Mitra::class);
    }
}
