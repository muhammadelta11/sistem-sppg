<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sppg extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'mitra_id',
        'name',
        'code',
        'subdomain',
        'address',
        'phone',
        'email',
        'license_status',
        'license_start_date',
        'license_end_date',
        'max_users',
        'max_institutions',
        'settings',
        'timezone',
        'currency',
        'is_active',
        'last_activity_at',
    ];

    protected $casts = [
        'license_start_date' => 'date',
        'license_end_date' => 'date',
        'settings' => 'array',
        'is_active' => 'boolean',
        'last_activity_at' => 'datetime',
        'max_users' => 'integer',
        'max_institutions' => 'integer',
    ];

    /**
     * Get the mitra that owns this SPPG
     */
    public function mitra(): BelongsTo
    {
        return $this->belongsTo(Mitra::class);
    }

    /**
     * Get all users for this SPPG
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get all institutions for this SPPG
     */
    public function institutions(): HasMany
    {
        return $this->hasMany(Institution::class);
    }

    /**
     * Get all suppliers for this SPPG
     */
    public function suppliers(): HasMany
    {
        return $this->hasMany(Supplier::class);
    }

    /**
     * Get all raw materials for this SPPG
     */
    public function rawMaterials(): HasMany
    {
        return $this->hasMany(RawMaterial::class);
    }

    /**
     * Get all beneficiaries for this SPPG
     */
    public function beneficiaries(): HasMany
    {
        return $this->hasMany(Beneficiary::class);
    }

    /**
     * Get all recipient needs for this SPPG
     */
    public function recipientNeeds(): HasMany
    {
        return $this->hasMany(RecipientNeed::class);
    }

    /**
     * Get all daily menus for this SPPG
     */
    public function dailyMenus(): HasMany
    {
        return $this->hasMany(DailyMenu::class);
    }

    /**
     * Get all daily menu details for this SPPG
     */
    public function dailyMenuDetails(): HasMany
    {
        return $this->hasMany(DailyMenuDetail::class);
    }

    /**
     * Check if license is active
     */
    public function isLicenseActive(): bool
    {
        if ($this->license_status !== 'active') {
            return false;
        }

        if ($this->license_end_date && $this->license_end_date->isPast()) {
            return false;
        }

        return true;
    }

    /**
     * Check if license is expired
     */
    public function isLicenseExpired(): bool
    {
        return $this->license_status === 'expired' || 
               ($this->license_end_date && $this->license_end_date->isPast());
    }

    /**
     * Get active user count
     */
    public function getActiveUserCountAttribute(): int
    {
        return $this->users()->whereNotNull('email_verified_at')->count();
    }

    /**
     * Check if user limit reached
     */
    public function isUserLimitReached(): bool
    {
        return $this->active_user_count >= $this->max_users;
    }
}
