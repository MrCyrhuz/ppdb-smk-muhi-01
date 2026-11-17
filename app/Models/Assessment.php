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

    /**
     * Soal yang boleh diundi untuk peserta: hanya yang aktif.
     *
     * Dipakai saat membuat percobaan baru, sehingga soal yang dinonaktifkan
     * panitia tidak akan muncul lagi — tanpa menghapus riwayat jawaban lama.
     */
    public function soalAktif(): HasMany
    {
        return $this->hasMany(Question::class)->where('aktif', true)->orderBy('no');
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

    /** Sebutan jenis asesmen untuk tampilan panel. */
    public function labelJenis(): string
    {
        return match ($this->jenis) {
            'skala'  => 'Minat Bakat',
            'umum'   => 'Pengetahuan Umum',
            'cbt'    => 'CBT',
            default  => ucfirst((string) $this->jenis),
        };
    }

    /**
     * Jumlah soal yang ditampilkan ke peserta.
     * Hanya menghitung soal AKTIF: soal yang dinonaktifkan panitia tidak
     * boleh ikut menentukan kuota undian.
     */
    public function getJumlahSoalAttribute(): int
    {
        $tersedia = $this->soalAktif()->count();

        return $this->jumlah_tampil > 0
            ? min($this->jumlah_tampil, $tersedia)
            : $tersedia;
    }
}
