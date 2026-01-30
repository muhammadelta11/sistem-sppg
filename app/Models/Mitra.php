<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mitra extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'contact_person',
        'phone',
        'email',
        'address',
        'status',
        'notes',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    /**
     * Get all SPPGs for this mitra
     */
    public function sppgs(): HasMany
    {
        return $this->hasMany(Sppg::class);
    }

    /**
     * Get all users for this mitra
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get all recipient coverage for this mitra
     */
    public function recipientCoverage(): HasMany
    {
        return $this->hasMany(MitraRecipientCoverage::class);
    }

    /**
     * Get all recipient requirements for this mitra
     */
    public function recipientRequirements(): HasMany
    {
        return $this->hasMany(MitraRecipientRequirement::class);
    }
}
