<?php

namespace App\Models;

use App\Support\UploadsImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class JobVacancy extends Model
{
    use UploadsImage;

    public const JOB_TYPES = ['Penuh waktu', 'Magang', 'Paruh waktu', 'Kontrak'];

    public const EDUCATIONS = ['Semua', 'SMA/SMK', 'SMK TJKT', 'SMK MPLB', 'D3', 'S1'];

    public const GENDERS = ['Semua', 'Laki-laki', 'Perempuan'];

    public const PLACEMENTS = ['Kantor', 'Pabrik', 'Outlet', 'Gudang', 'Proyek', 'Remote'];

    protected $fillable = [
        'title', 'company', 'slug', 'location', 'placement',
        'job_type', 'education', 'gender', 'age_min', 'age_max', 'slots',
        'salary_min', 'salary_max', 'salary_note',
        'description', 'requirements', 'benefits',
        'contact_name', 'contact_phone', 'contact_email', 'apply_url',
        'image', 'deadline', 'published_at', 'is_published', 'is_pinned',
    ];

    protected $casts = [
        'deadline'     => 'date',
        'published_at' => 'date',
        'is_published' => 'boolean',
        'is_pinned'    => 'boolean',
        'age_min'      => 'integer',
        'age_max'      => 'integer',
        'salary_min'   => 'integer',
        'salary_max'   => 'integer',
        'slots'        => 'integer',
    ];

    /* ---------------- Scope ---------------- */

    public function scopeTerbit(Builder $q): Builder
    {
        return $q->where('is_published', true)
                 ->where(fn ($w) => $w->whereNull('published_at')
                                       ->orWhere('published_at', '<=', now()));
    }

    public function scopeAktif(Builder $q): Builder
    {
        return $q->terbit()
                 ->where(fn ($w) => $w->whereNull('deadline')
                                       ->orWhere('deadline', '>=', now()->toDateString()));
    }

    /* ---------------- Aksesori ---------------- */

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    /** Rentang gaji terformat, mis. "Rp4.500.000 – Rp5.500.000" */
    public function getSalaryFmtAttribute(): ?string
    {
        if ($this->salary_note) {
            return $this->salary_note;
        }

        $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.');

        if ($this->salary_min && $this->salary_max) {
            return $rp($this->salary_min) . ' – ' . $rp($this->salary_max);
        }
        if ($this->salary_min) {
            return 'Mulai ' . $rp($this->salary_min);
        }
        if ($this->salary_max) {
            return 'Hingga ' . $rp($this->salary_max);
        }

        return null;
    }

    /** Rentang usia, mis. "18–25 tahun" */
    public function getAgeFmtAttribute(): ?string
    {
        if ($this->age_min && $this->age_max) {
            return $this->age_min . '–' . $this->age_max . ' tahun';
        }
        if ($this->age_min) {
            return 'Min. ' . $this->age_min . ' tahun';
        }
        if ($this->age_max) {
            return 'Maks. ' . $this->age_max . ' tahun';
        }

        return null;
    }

    public function getDeadlineFmtAttribute(): ?string
    {
        return $this->deadline?->translatedFormat('j F Y');
    }

    public function getDateFmtAttribute(): string
    {
        return ($this->published_at ?? $this->created_at)?->translatedFormat('j F Y') ?? '';
    }

    /** Sisa hari menuju batas lamaran */
    public function getSisaHariAttribute(): ?int
    {
        if (! $this->deadline) {
            return null;
        }

        return (int) now()->startOfDay()->diffInDays($this->deadline->startOfDay(), false);
    }

    public function getIsTutupAttribute(): bool
    {
        return $this->deadline !== null && $this->sisaHari !== null && $this->sisaHari < 0;
    }

    /** Persyaratan/fasilitas sebagai array baris */
    public function getRequirementsListAttribute(): array
    {
        return $this->baris($this->requirements);
    }

    public function getBenefitsListAttribute(): array
    {
        return $this->baris($this->benefits);
    }

    private function baris(?string $teks): array
    {
        if (! $teks) {
            return [];
        }

        return collect(preg_split('/\r\n|\r|\n/', $teks))
            ->map(fn ($l) => trim(preg_replace('/^[-•*\s]+/', '', $l)))
            ->filter()
            ->values()
            ->all();
    }

    /* ---------------- Slug ---------------- */

    public static function makeSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'lowongan';
        $slug = $base;
        $i    = 2;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    /* ---------------- Gambar (dari trait UploadsImage) ---------------- */

    /** Folder penyimpanan poster lowongan */
    protected static function uploadFolder(): string
    {
        return 'bkk';
    }

    /** Poster cukup lebar 1200px */
    protected static function uploadMaxWidth(): int
    {
        return 1200;
    }
}
