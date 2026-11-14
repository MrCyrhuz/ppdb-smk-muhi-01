<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /* ---------------- Role ---------------- */

    public const ROLE_ADMIN   = 'admin';
    public const ROLE_PANITIA = 'panitia';
    public const ROLE_PESERTA = 'peserta';

    public const ROLES = [
        self::ROLE_ADMIN   => 'Administrator',
        self::ROLE_PANITIA => 'Panitia PPDB',
        self::ROLE_PESERTA => 'Peserta',
    ];

    /** Role yang boleh membuka panel /admin */
    public const PANEL_ROLES = [self::ROLE_ADMIN, self::ROLE_PANITIA];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'password',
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
        ];
    }

    /* ---------------- Helper ---------------- */

    /** Boleh masuk panel /admin? */
    public function canAccessPanel(): bool
    {
        return in_array($this->role, self::PANEL_ROLES, true);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isPeserta(): bool
    {
        return $this->role === self::ROLE_PESERTA;
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? ucfirst((string) $this->role);
    }

    /* ---------------- Scope ---------------- */

    public function scopePanel(Builder $q): Builder
    {
        return $q->whereIn('role', self::PANEL_ROLES);
    }
}
