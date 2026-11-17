<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Hasil seleksi SPMB untuk seorang pendaftar.
 * Selama diumumkan_at masih null, peserta hanya melihat "belum diumumkan".
 */
class HasilSeleksi extends Model
{
    protected $table = 'hasil_seleksis';

    public const STATUS = [
        'pending'      => 'Belum diputuskan',
        'lulus'        => 'Diterima',
        'cadangan'     => 'Cadangan',
        'tidak_lulus'  => 'Tidak diterima',
    ];

    public const STATUS_TONE = [
        'pending'     => 'info',
        'lulus'       => 'success',
        'cadangan'    => 'warning',
        'tidak_lulus' => 'danger',
    ];

    /** Keterangan panjang untuk peserta */
    public const STATUS_PESAN = [
        'lulus' => 'Selamat! Kamu diterima sebagai peserta didik baru. '
                 . 'Silakan lakukan daftar ulang sesuai jadwal yang tertera.',
        'cadangan' => 'Kamu masuk daftar cadangan. '
                    . 'Kami akan menghubungi bila ada kuota yang tersedia.',
        'tidak_lulus' => 'Mohon maaf, kamu belum dapat diterima pada seleksi kali ini. '
                       . 'Terima kasih atas minatmu.',
        'pending' => 'Hasil seleksimu sedang disiapkan panitia.',
    ];

    protected $fillable = [
        'pendaftar_id', 'status', 'skor_akhir', 'peringkat',
        'jurusan_diterima', 'catatan', 'diumumkan_at', 'diumumkan_oleh',
    ];

    protected $casts = [
        'diumumkan_at' => 'datetime',
        'skor_akhir'   => 'integer',
    ];

    public function pendaftar(): BelongsTo
    {
        return $this->belongsTo(Pendaftar::class);
    }

    public function pengumum(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diumumkan_oleh');
    }

    /* ---------------- Aksesori ---------------- */

    public function getSudahDiumumkanAttribute(): bool
    {
        return $this->diumumkan_at !== null;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function getStatusToneAttribute(): string
    {
        return self::STATUS_TONE[$this->status] ?? 'info';
    }

    public function getStatusPesanAttribute(): string
    {
        return self::STATUS_PESAN[$this->status] ?? '';
    }

    public function getTanggalFmtAttribute(): ?string
    {
        return $this->diumumkan_at?->translatedFormat('j F Y, H:i');
    }

    /** Status yang menyatakan diterima */
    public function getDiterimaAttribute(): bool
    {
        return $this->status === 'lulus';
    }
}
