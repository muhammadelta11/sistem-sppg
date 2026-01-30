<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'sppg_id',
        'supplier_id',
        'mitra_id',
        'is_super_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_super_admin' => 'boolean',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function sppg()
    {
        return $this->belongsTo(Sppg::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }

    /**
     * Check if user is super admin
     */
    public function isSuperAdmin(): bool
    {
        return $this->is_super_admin === true;
    }

    /**
     * Check if user is mitra
     */
    public function isMitra(): bool
    {
        return $this->role?->slug === 'mitra';
    }

    /**
     * Check if user belongs to a specific SPPG
     */
    public function belongsToSppg(?int $sppgId): bool
    {
        if ($this->isSuperAdmin()) {
            return true; // Super admin can access any SPPG
        }

        return $this->sppg_id === $sppgId;
    }

    /**
     * Check if MITRA owns a specific SPPG
     */
    public function ownsSppg(?int $sppgId): bool
    {
        if (!$this->isMitra() || !$this->mitra_id) {
            return false;
        }

        $sppg = Sppg::where('id', $sppgId)
            ->where('mitra_id', $this->mitra_id)
            ->exists();

        return $sppg;
    }

    /**
     * Get all SPPG IDs owned by this MITRA
     */
    public function getOwnedSppgIds(): array
    {
        if (!$this->isMitra() || !$this->mitra_id) {
            return [];
        }

        return Sppg::where('mitra_id', $this->mitra_id)
            ->pluck('id')
            ->toArray();
    }
}
