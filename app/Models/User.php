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

    /**
     * Peran panel.
     *
     * admin_utama : mengelola isi situs sekolah (artikel, pengumuman, BKK).
     * admin_spmb  : mengelola penerimaan murid baru (pendaftar, verifikasi, hasil).
     *
     * Keduanya BERDIRI SENDIRI dan tidak boleh saling masuk panel.
     */
    public const ROLE_ADMIN_UTAMA = 'admin_utama';
    public const ROLE_ADMIN_SPMB  = 'admin_spmb';

    /** Peran lama, dipertahankan agar data lama tetap terbaca. */
    public const ROLE_ADMIN   = 'admin';
    public const ROLE_PANITIA = 'panitia';
    public const ROLE_PESERTA = 'peserta';

    public const ROLES = [
        self::ROLE_ADMIN_UTAMA => 'Admin Utama',
        self::ROLE_ADMIN_SPMB  => 'Admin SPMB',
        self::ROLE_ADMIN       => 'Administrator (lama)',
        self::ROLE_PANITIA     => 'Panitia SPMB (lama)',
        self::ROLE_PESERTA     => 'Peserta',
    ];

    /** Peran yang boleh membuka panel utama /admin */
    public const PANEL_UTAMA_ROLES = [self::ROLE_ADMIN_UTAMA];

    /** Peran yang boleh membuka panel SPMB /panel-spmb */
    public const PANEL_SPMB_ROLES = [self::ROLE_ADMIN_SPMB];

    /** Gabungan, dipakai bila ada fitur yang mengizinkan keduanya. */
    public const PANEL_ROLES = [self::ROLE_ADMIN_UTAMA, self::ROLE_ADMIN_SPMB];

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

    /** Boleh masuk panel utama /admin? */
    public function canAccessPanelUtama(): bool
    {
        return in_array($this->role, self::PANEL_UTAMA_ROLES, true);
    }

    /** Boleh masuk panel SPMB /panel-spmb? */
    public function canAccessPanelSpmb(): bool
    {
        return in_array($this->role, self::PANEL_SPMB_ROLES, true);
    }

    /** Boleh masuk salah satu panel admin? */
    public function canAccessPanel(): bool
    {
        return $this->canAccessPanelUtama() || $this->canAccessPanelSpmb();
    }

    public function isAdminUtama(): bool
    {
        return $this->role === self::ROLE_ADMIN_UTAMA;
    }

    public function isAdminSpmb(): bool
    {
        return $this->role === self::ROLE_ADMIN_SPMB;
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isPeserta(): bool
    {
        return $this->role === self::ROLE_PESERTA;
    }

    /** Rumah panel sesuai peran — dipakai setelah login untuk mengarahkan. */
    public function panelHome(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN_SPMB  => 'spmb.dashboard',
            self::ROLE_ADMIN_UTAMA => 'admin.dashboard',
            default                => 'dashboard',
        };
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

    public function scopePanelUtama(Builder $q): Builder
    {
        return $q->whereIn('role', self::PANEL_UTAMA_ROLES);
    }

    public function scopePanelSpmb(Builder $q): Builder
    {
        return $q->whereIn('role', self::PANEL_SPMB_ROLES);
    }
}
