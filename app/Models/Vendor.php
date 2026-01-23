<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vendor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'address',
        'phone',
        'email',
        'notes',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    /**
     * Get all SPPGs for this vendor
     */
    public function sppgs(): HasMany
    {
        return $this->hasMany(Sppg::class);
    }

    /**
     * Get all users for this vendor
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get active SPPGs count
     */
    public function getActiveSppgsCountAttribute(): int
    {
        return $this->sppgs()->where('is_active', true)->count();
    }

    /**
     * Get total SPPGs count
     */
    public function getTotalSppgsCountAttribute(): int
    {
        return $this->sppgs()->count();
    }

    /**
     * Check if vendor is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
