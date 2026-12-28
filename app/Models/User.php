<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use App\Support\Access;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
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
        'is_admin',
        'role_id',
        'is_active',
        'last_login_at',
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
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /** Super admins (is_admin) can do everything, including managing users and roles. */
    public function isSuperAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    /** May this account sign in to the CMS at all? */
    public function canEnterAdmin(): bool
    {
        return $this->is_active && ($this->is_admin || $this->role_id);
    }

    /** Check one permission, e.g. "schemes.edit". "*" means super admin only. */
    public function canAccess(?string $permission): bool
    {
        if ($permission === null || $this->isSuperAdmin()) {
            return true;
        }
        if ($permission === '*' || ! $this->is_active) {
            return false;
        }

        return (bool) $this->role?->allows($permission);
    }

    /** Every permission this user holds (all of them for a super admin). */
    public function permissionList(): array
    {
        return $this->isSuperAdmin() ? Access::all() : ($this->role?->permissions ?? []);
    }

    public function getRoleLabelAttribute(): string
    {
        return $this->isSuperAdmin() ? 'Super admin' : ($this->role?->name ?? 'No role');
    }
}
