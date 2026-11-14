<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assessment extends Model
{
    protected $fillable = [
        'kode', 'nama', 'deskripsi', 'jenis', 'durasi_menit',
        'jumlah_tampil', 'acak_soal', 'acak_opsi', 'urutan', 'aktif',
    ];

    protected $casts = [
        'aktif'        => 'boolean',
        'acak_soal'    => 'boolean',
        'acak_opsi'    => 'boolean',
        'jumlah_tampil' => 'integer',
    ];

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('no');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(Attempt::class);
    }

    public function scopeAktif($q)
    {
        return $q->where('aktif', true)->orderBy('urutan');
    }

    public static function byKode(string $kode): self
    {
        return static::where('kode', $kode)->firstOrFail();
    }

    public function getIsSkalaAttribute(): bool
    {
        return $this->jenis === 'skala';
    }

    /** Jumlah soal yang ditampilkan ke peserta */
    public function getJumlahSoalAttribute(): int
    {
        $tersedia = $this->questions()->count();

        return $this->jumlah_tampil > 0
            ? min($this->jumlah_tampil, $tersedia)
            : $tersedia;
    }
}
