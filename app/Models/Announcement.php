<?php

namespace App\Models;

use App\Support\UploadsImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Announcement extends Model
{
    use UploadsImage;

    protected $fillable = [
        'title', 'slug', 'category', 'excerpt', 'body', 'image',
        'tone', 'link_url', 'published_at', 'is_published', 'is_pinned',
    ];

    protected $casts = [
        'published_at' => 'date',
        'is_published' => 'boolean',
        'is_pinned'    => 'boolean',
    ];

    /** Kategori pengumuman = pemberitahuan resmi, layanan, dan BKK/lowongan */
    public const CATEGORIES = ['Umum', 'PPDB', 'BKK', 'Akademik', 'Layanan'];
    public const TONES      = ['teal' => 'Teal', 'green' => 'Hijau', 'blue' => 'Biru'];

    /* ---------------- Scope ---------------- */

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true)
                 ->where(function ($w) {
                     $w->whereNull('published_at')
                       ->orWhere('published_at', '<=', now()->endOfDay());
                 });
    }

    public function scopePinnedFirst(Builder $q): Builder
    {
        return $q->orderByDesc('is_pinned')->orderByDesc('published_at');
    }

    /* ---------------- Accessor ---------------- */

    public function paragraphs(): array
    {
        if (blank($this->body)) {
            return [];
        }

        return array_values(array_filter(
            preg_split('/\R{2,}/', trim($this->body)),
            fn ($p) => trim($p) !== ''
        ));
    }

    public function getDateFmtAttribute(): string
    {
        $d = $this->published_at ?? $this->created_at;
        return $d ? $d->locale('id')->translatedFormat('j F Y') : '—';
    }

    public function getDateIsoAttribute(): string
    {
        $d = $this->published_at ?? $this->created_at;
        return $d ? $d->format('Y-m-d') : '';
    }

    public function getImageUrlAttribute(): ?string
    {
        return static::imageUrl($this->image);
    }

    public function getUrlAttribute(): string
    {
        return route('pengumuman.detail', $this->slug);
    }

    /* ---------------- Slug ---------------- */

    public static function makeSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'pengumuman';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)
                    ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                    ->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    /* ---------------- Hapus gambar ikut terhapus ---------------- */

    protected static function booted(): void
    {
        static::deleting(function (Announcement $m) {
            static::deleteImage($m->image);
        });
    }
}
