<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Gelombang pendaftaran SPMB — diatur panitia lewat panel, per tahun ajaran.
 *
 * Status dihitung dari tanggal:
 *   belum   : hari ini < mulai
 *   dibuka  : mulai <= hari ini <= selesai DAN kolom `dibuka` true
 *   ditutup : sudah lewat selesai, atau panitia menutupnya
 */
class Gelombang extends Model
{
    protected $table = 'gelombangs';

    protected $fillable = [
        'tahun_ajaran', 'kode', 'nama', 'sub', 'benefit',
        'mulai', 'selesai', 'dibuka', 'urutan',
    ];

    protected $casts = [
        'mulai'   => 'date',
        'selesai' => 'date',
        'dibuka'  => 'boolean',
        'urutan'  => 'integer',
    ];

    /* ---------------- Query dasar ---------------- */

    public function scopePeriode(Builder $q, ?string $tahunAjaran = null): Builder
    {
        return $q->where('tahun_ajaran', $tahunAjaran ?? \App\Support\PeriodeSpmb::tahunAjaran());
    }

    public function scopeAktif(Builder $q): Builder
    {
        $hariIni = CarbonImmutable::now()->toDateString();

        return $q->where('dibuka', true)
            ->whereDate('mulai', '<=', $hariIni)
            ->whereDate('selesai', '>=', $hariIni);
    }

    public function scopeUrut(Builder $q): Builder
    {
        return $q->orderBy('urutan')->orderBy('mulai');
    }

    /* ---------------- Status ---------------- */

    /** 'belum' | 'dibuka' | 'ditutup' */
    public function status(?CarbonImmutable $saat = null): string
    {
        $saat ??= CarbonImmutable::now();

        if (! $this->dibuka) {
            return 'ditutup';
        }

        if ($saat->lt($this->mulai->startOfDay())) {
            return 'belum';
        }

        return $saat->lte($this->selesai->endOfDay()) ? 'dibuka' : 'ditutup';
    }

    public function sedangDibuka(?CarbonImmutable $saat = null): bool
    {
        return $this->status($saat) === 'dibuka';
    }

    public function labelStatus(?CarbonImmutable $saat = null): string
    {
        return match ($this->status($saat)) {
            'dibuka' => 'Sedang dibuka',
            'belum'  => 'Belum dibuka',
            default  => 'Ditutup',
        };
    }

    /** "01 Des 2026 – 31 Des 2026" */
    public function getRentangAttribute(): string
    {
        if (! $this->mulai || ! $this->selesai) {
            return '—';
        }

        return $this->mulai->translatedFormat('d M Y')
            . ' – '
            . $this->selesai->translatedFormat('d M Y');
    }

    /* ---------------- Helper statis ---------------- */

    /** Gelombang periode berjalan, terurut. */
    public static function periodeIni(?string $tahunAjaran = null): \Illuminate\Database\Eloquent\Collection
    {
        return static::query()->periode($tahunAjaran)->urut()->get();
    }

    /** Gelombang yang sedang dibuka pada periode ini (bisa lebih dari satu). */
    public static function yangDibuka(?string $tahunAjaran = null): \Illuminate\Database\Eloquent\Collection
    {
        return static::query()->periode($tahunAjaran)->aktif()->urut()->get();
    }

    /** Kode gelombang pertama yang dibuka — untuk penanda di form. */
    public static function kodeDibuka(?string $tahunAjaran = null): ?string
    {
        return static::yangDibuka($tahunAjaran)->first()?->kode;
    }

    /** Apakah kode tertentu sedang dibuka pada periode ini? */
    public static function kodeSedangDibuka(string $kode, ?string $tahunAjaran = null): bool
    {
        return static::query()
            ->periode($tahunAjaran)
            ->where('kode', $kode)
            ->aktif()
            ->exists();
    }
}
