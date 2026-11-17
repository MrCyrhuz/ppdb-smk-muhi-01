<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;

/**
 * Periode SPMB — menentukan TAHUN AJARAN secara otomatis dari kalender.
 *
 * Aturan: penerimaan murid baru dimulai bulan DESEMBER untuk tahun ajaran
 * berikutnya. Jadi:
 *
 *   Des 2026 … Nov 2027  ->  SPMB 2027/2028
 *   Des 2027 … Nov 2028  ->  SPMB 2028/2029
 *
 * Dengan begitu tampilan "SPMB 2027" berubah sendiri tiap Desember tanpa
 * perlu mengubah kode atau variabel apa pun.
 *
 * Tahun bisa ditimpa lewat env TAHUN_AJARAN bila sekolah ingin mengunci
 * tahun tertentu (mis. untuk pengujian atau arsip).
 */
class PeriodeSpmb
{
    /** Bulan mulai periode SPMB (Desember). */
    public const BULAN_MULAI = 12;

    /**
     * Tahun ajaran untuk tanggal tertentu, format "2027/2028".
     */
    public static function tahunAjaran(?CarbonImmutable $saat = null): string
    {
        $timpa = env('TAHUN_AJARAN');
        if (filled($timpa) && preg_match('#^\d{4}/\d{4}$#', (string) $timpa)) {
            return (string) $timpa;
        }

        $saat ??= CarbonImmutable::now();

        // Desember = sudah masuk periode tahun ajaran berikutnya.
        $tahunAwal = $saat->month >= self::BULAN_MULAI
            ? $saat->year
            : $saat->year - 1;

        return $tahunAwal . '/' . ($tahunAwal + 1);
    }

    /**
     * Buat tanggal pada periode berjalan tanpa terpengaruh "sekarang".
     *
     * CarbonImmutable::create() mengisi bagian yang tidak diberikan dari
     * waktu sekarang, sehingga bulan bisa tertimpa. setDate() eksplisit
     * memastikan tahun/bulan/tanggal yang kita maksud benar-benar dipakai.
     */
    private static function tanggal(int $tahun, int $bulan, int $hari): CarbonImmutable
    {
        return CarbonImmutable::now()
            ->setDate($tahun, $bulan, $hari)
            ->setTime(0, 0, 0);
    }

    /**
     * Label pendek untuk tampilan: "SPMB 2027".
     * Mengambil angka depan tahun ajaran.
     */
    public static function label(?CarbonImmutable $saat = null): string
    {
        return 'SPMB ' . self::tahunPendek($saat);
    }

    /** Angka tahun pertama: 2027 (dari 2027/2028). */
    public static function tahunPendek(?CarbonImmutable $saat = null): string
    {
        return explode('/', self::tahunAjaran($saat))[0];
    }

    /** Awal periode: 1 Desember tahun pertama. */
    public static function mulai(?CarbonImmutable $saat = null): CarbonImmutable
    {
        $tahun = (int) self::tahunPendek($saat);

        return self::tanggal($tahun, self::BULAN_MULAI, 1);
    }

    /** Akhir periode: 30 November tahun kedua. */
    public static function selesai(?CarbonImmutable $saat = null): CarbonImmutable
    {
        $tahun = (int) self::tahunPendek($saat);

        return self::tanggal($tahun + 1, self::BULAN_MULAI - 1, 30)->endOfDay();
    }

    /** Apakah tanggal berada dalam periode SPMB yang sedang berjalan? */
    public static function sedangBerjalan(?CarbonImmutable $saat = null): bool
    {
        $saat ??= CarbonImmutable::now();

        return $saat->betweenIncluded(self::mulai($saat), self::selesai($saat));
    }

    /** Daftar tahun ajaran yang tersedia untuk pemilihan laporan. */
    public static function daftarTahun(int $mundur = 2): array
    {
        $kini = (int) self::tahunPendek();
        $hasil = [];

        for ($i = 0; $i <= $mundur; $i++) {
            $t = $kini - $i;
            $hasil[] = $t . '/' . ($t + 1);
        }

        return $hasil;
    }
}
