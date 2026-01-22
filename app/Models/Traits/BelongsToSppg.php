<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait BelongsToSppg
{
    /**
     * Boot the trait
     */
    protected static function bootBelongsToSppg()
    {
        // Auto-add sppg_id saat create
        static::creating(function ($model) {
            if (!$model->sppg_id && !$model->isSuperAdminContext()) {
                $model->sppg_id = static::getCurrentSppgId();
            }
        });

        // Auto-scope queries
        static::addGlobalScope('sppg', function (Builder $builder) {
            // Super admin bisa lihat semua (no scope)
            if (static::isSuperAdminContext()) {
                return; // No scope for super admin
            }

            // Regular users: scope ke SPPG mereka
            $sppgId = static::getCurrentSppgId();
            if ($sppgId) {
                $builder->where('sppg_id', $sppgId);
            }
        });
    }

    /**
     * Get current SPPG ID from session or user
     */
    protected static function getCurrentSppgId(): ?int
    {
        // Check session first (for super admin switching tenants)
        if (session()->has('current_sppg_id')) {
            return session('current_sppg_id');
        }

        // Get from authenticated user
        if (Auth::check() && Auth::user()->sppg_id) {
            return Auth::user()->sppg_id;
        }

        return null;
    }

    /**
     * Check if current context is super admin
     */
    protected static function isSuperAdminContext(): bool
    {
        return Auth::check() && Auth::user()->isSuperAdmin();
    }

    /**
     * Relationship to SPPG
     */
    public function sppg()
    {
        return $this->belongsTo(Sppg::class);
    }

    /**
     * Scope to specific SPPG (for super admin)
     */
    public function scopeForSppg(Builder $query, int $sppgId): Builder
    {
        return $query->where('sppg_id', $sppgId);
    }

    /**
     * Scope to current SPPG
     */
    public function scopeCurrentSppg(Builder $query): Builder
    {
        $sppgId = static::getCurrentSppgId();
        if ($sppgId) {
            return $query->where('sppg_id', $sppgId);
        }
        return $query;
    }
}
