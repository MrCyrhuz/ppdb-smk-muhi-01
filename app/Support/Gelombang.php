<?php

namespace App\Support;

use Carbon\CarbonImmutable;

/**
 * Tiga gelombang pendaftaran SPMB.
 *
 * Jadwal mengikuti pola tiap periode: Desember sampai April.
 * Untuk periode 2027/2028 (mulai Des 2026):
 *
 *   Gelombang 1 : 01 Des 2026 – 31 Des 2026
 *   Gelombang 2 : 01 Jan 2027 – 28 Feb 2027
 *   Gelombang 3 : 01 Mar 2027 – 30 Apr 2027
 *
 * Tanggal dihitung dari tahun ajaran berjalan, jadi jadwal 2028/2029
 * otomatis bergeser satu tahun tanpa mengubah kode.
 */
class Gelombang
{
    /**
     * Definisi tiap gelombang.
     * 'mulai' dan 'selesai' memakai bulan/tanggal; tahunnya mengikuti periode.
     */
    public const DAFTAR = [
        'gelombang1' => [
            'nama'    => 'Gelombang 1',
            'sub'     => 'Desember',
            'bulan_awal'  => 12,
            'hari_awal'   => 1,
            'bulan_akhir' => 12,
            'hari_akhir'  => 31,
            'benefit' => 'Diskon biaya pendidikan 10%',
        ],
        'gelombang2' => [
            'nama'    => 'Gelombang 2',
            'sub'     => 'Januari – Februari',
            'bulan_awal'  => 1,
            'hari_awal'   => 1,
            'bulan_akhir' => 2,
            'hari_akhir'  => 28,
            'benefit' => 'Diskon biaya pendidikan 5%',
        ],
        'gelombang3' => [
            'nama'    => 'Gelombang 3',
            'sub'     => 'Maret – April',
            'bulan_awal'  => 3,
            'hari_awal'   => 1,
            'bulan_akhir' => 4,
            'hari_akhir'  => 30,
            'benefit' => 'Biaya normal',
        ],
    ];

    /** Tahun pertama periode: 2027 (dari 2027/2028). */
    private static function tahunAwal(?CarbonImmutable $saat = null): int
    {
        return (int) PeriodeSpmb::tahunPendek($saat);
    }

    /** Tanggal mulai satu gelombang. */
    public static function mulai(string $kode, ?CarbonImmutable $saat = null): ?CarbonImmutable
    {
        $g = self::DAFTAR[$kode] ?? null;
        if (! $g) {
            return null;
        }

        // Gelombang 1 mulai Desember pada tahun PERTAMA periode.
        // Gelombang 2 dan 3 mulai pada tahun BERIKUTNYA.
        $tahun = $g['bulan_awal'] === 12
            ? self::tahunAwal($saat)
            : self::tahunAwal($saat) + 1;

        return CarbonImmutable::now()->setDate($tahun, $g['bulan_awal'], $g['hari_awal'])->setTime(0, 0, 0);
    }

    /** Tanggal akhir satu gelombang (23:59:59). */
    public static function selesai(string $kode, ?CarbonImmutable $saat = null): ?CarbonImmutable
    {
        $g = self::DAFTAR[$kode] ?? null;
        if (! $g) {
            return null;
        }

        $tahun = $g['bulan_akhir'] === 12
            ? self::tahunAwal($saat)
            : self::tahunAwal($saat) + 1;

        return CarbonImmutable::now()->setDate($tahun, $g['bulan_akhir'], $g['hari_akhir'])->endOfDay();
    }

    /** Status: 'belum' | 'dibuka' | 'ditutup'. */
    public static function status(string $kode, ?CarbonImmutable $saat = null): string
    {
        $saat ??= CarbonImmutable::now();

        $mulai = self::mulai($kode, $saat);
        $selesai = self::selesai($kode, $saat);

        if (! $mulai || ! $selesai) {
            return 'ditutup';
        }

        if ($saat->lt($mulai)) {
            return 'belum';
        }

        return $saat->lte($selesai) ? 'dibuka' : 'ditutup';
    }

    public static function dibuka(string $kode, ?CarbonImmutable $saat = null): bool
    {
        return self::status($kode, $saat) === 'dibuka';
    }

    /** Kode gelombang yang sedang dibuka (null bila tidak ada). */
    public static function yangDibuka(?CarbonImmutable $saat = null): ?string
    {
        foreach (array_keys(self::DAFTAR) as $kode) {
            if (self::dibuka($kode, $saat)) {
                return $kode;
            }
        }

        return null;
    }

    /** Daftar kode yang sedang dibuka. */
    public static function semuaDibuka(?CarbonImmutable $saat = null): array
    {
        return array_values(array_filter(
            array_keys(self::DAFTAR),
            fn ($k) => self::dibuka($k, $saat)
        ));
    }

    /**
     * Ringkasan untuk tampilan: kode, nama, rentang tanggal, benefit, status.
     */
    public static function ringkasan(?CarbonImmutable $saat = null): array
    {
        $saat ??= CarbonImmutable::now();
        $hasil = [];

        foreach (self::DAFTAR as $kode => $g) {
            $mulai = self::mulai($kode, $saat);
            $selesai = self::selesai($kode, $saat);

            $hasil[] = [
                'kode'     => $kode,
                'nama'     => $g['nama'],
                'sub'      => $g['sub'],
                'benefit'  => $g['benefit'],
                'mulai'    => $mulai,
                'selesai'  => $selesai,
                'status'   => self::status($kode, $saat),
                'rentang'  => $mulai && $selesai
                    ? $mulai->translatedFormat('d M Y') . ' – ' . $selesai->translatedFormat('d M Y')
                    : '—',
            ];
        }

        return $hasil;
    }
}
