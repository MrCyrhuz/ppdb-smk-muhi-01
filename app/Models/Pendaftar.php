<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Pendaftar extends Model
{
    protected $table = 'pendaftars';

    protected $fillable = [
        'nomor', 'tahun_ajaran', 'nama', 'nisn', 'email', 'telepon',
        'jenis_kelamin', 'sekolah_asal', 'alamat', 'jurusan', 'jalur',
        'berkas_raport', 'berkas_kk', 'berkas_akta', 'berkas_foto',
        'status', 'catatan', 'verified_at', 'user_id',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    /* ---------------- Label ---------------- */

    public const JURUSAN = [
        'tjkt'      => 'TJKT',
        'manajemen' => 'MPLB',
    ];

    public const JURUSAN_PANJANG = [
        'tjkt'      => 'Teknik Jaringan Komputer & Telekomunikasi',
        'manajemen' => 'Manajemen Perkantoran & Layanan Bisnis',
    ];

    public const JALUR = [
        'gelombang1' => 'Gelombang 1',
        'gelombang2' => 'Gelombang 2',
        'gelombang3' => 'Gelombang 3',
    ];

    public const STATUS = [
        'menunggu'       => 'Menunggu',
        'terverifikasi'  => 'Terverifikasi',
        'ditolak'        => 'Ditolak',
    ];

    public const STATUS_TONE = [
        'menunggu'      => 'warning',
        'terverifikasi' => 'success',
        'ditolak'       => 'danger',
    ];

    public const BERKAS = [
        'berkas_raport' => 'Raport',
        'berkas_kk'     => 'Kartu Keluarga',
        'berkas_akta'   => 'Akta Kelahiran',
        'berkas_foto'   => 'Pas Foto',
    ];

    /* ---------------- Accessor ---------------- */

    public function getJurusanLabelAttribute(): string
    {
        return self::JURUSAN[$this->jurusan] ?? strtoupper((string) $this->jurusan);
    }

    public function getJurusanPanjangAttribute(): string
    {
        return self::JURUSAN_PANJANG[$this->jurusan] ?? '-';
    }

    public function getJalurLabelAttribute(): string
    {
        return self::JALUR[$this->jalur] ?? $this->jalur;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function getStatusToneAttribute(): string
    {
        return self::STATUS_TONE[$this->status] ?? 'info';
    }

    public function getTanggalDaftarAttribute(): string
    {
        return $this->created_at
            ? $this->created_at->locale('id')->translatedFormat('j F Y')
            : '—';
    }

    public function getJenisKelaminLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    /** Daftar berkas yang benar-benar diunggah */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Hasil seleksi PPDB */
    public function hasilSeleksi(): HasOne
    {
        return $this->hasOne(HasilSeleksi::class);
    }

    public function berkasTerunggah(): array
    {
        $out = [];

        foreach (self::BERKAS as $field => $label) {
            if ($this->{$field}) {
                $out[$field] = [
                    'label' => $label,
                    'path'  => $this->{$field},
                    'url'   => Storage::disk('public')->url($this->{$field}),
                ];
            }
        }

        return $out;
    }

    /* ---------------- Nomor pendaftaran ---------------- */

    /**
     * Buat nomor unik berurutan, mis. PPDB-2027-0001
     */
    public static function nomorBaru(string $tahun = '2027/2028'): string
    {
        $tahunAwal = explode('/', $tahun)[0];

        $last = static::where('tahun_ajaran', $tahun)
            ->where('nomor', 'like', "PPDB-{$tahunAwal}-%")
            ->orderByDesc('id')
            ->value('nomor');

        $urut = 1;
        if ($last && preg_match('/-(\d+)$/', $last, $m)) {
            $urut = (int) $m[1] + 1;
        }

        do {
            $nomor = sprintf('PPDB-%s-%04d', $tahunAwal, $urut++);
        } while (static::where('nomor', $nomor)->exists());

        return $nomor;
    }

    /* ---------------- Scope ---------------- */

    public function scopeTahun(Builder $q, ?string $tahun = null): Builder
    {
        return $tahun ? $q->where('tahun_ajaran', $tahun) : $q;
    }

    public function scopeStatus(Builder $q, ?string $status): Builder
    {
        return $status && isset(self::STATUS[$status]) ? $q->where('status', $status) : $q;
    }

    public function scopeCari(Builder $q, ?string $term): Builder
    {
        if (! $term) {
            return $q;
        }

        return $q->where(fn ($w) => $w
            ->where('nama', 'like', "%{$term}%")
            ->orWhere('nisn', 'like', "%{$term}%")
            ->orWhere('nomor', 'like', "%{$term}%")
            ->orWhere('email', 'like', "%{$term}%"));
    }

    /* ---------------- Hapus berkas ikut terhapus ---------------- */

    protected static function booted(): void
    {
        static::deleting(function (Pendaftar $p) {
            foreach (array_keys(self::BERKAS) as $f) {
                if ($p->{$f} && Storage::disk('public')->exists($p->{$f})) {
                    Storage::disk('public')->delete($p->{$f});
                }
            }
        });
    }
}
