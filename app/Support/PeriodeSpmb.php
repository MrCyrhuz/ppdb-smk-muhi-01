<?php

namespace App\Support;

use Carbon\CarbonImmutable;

/**
 * Periode SPMB — menentukan TAHUN AJARAN secara otomatis dari kalender.
 *
 * PENTING — acuan yang dipakai:
 * SPMB yang dibuka Desember 2026 sampai April 2027 adalah penerimaan untuk
 * tahun ajaran 2027/2028 (murid masuk Juli 2027). Jadi tahun ajaran selalu
 * SATU TAHUN DI ATAS tahun pendaftaran dibuka:
 *
 *   Des 2025 – Apr 2026  ->  SPMB 2026/2027
 *   Des 2026 – Apr 2027  ->  SPMB 2027/2028   <-- periode sekolah saat ini
 *   Des 2027 – Apr 2028  ->  SPMB 2028/2029
 *
 * Karena itu:
 *   - Jan … Jun 2027 -> masih menuju 2027/2028
 *   - Jul … Nov 2027 -> menuju 2028/2029 (persiapan pendaftaran berikutnya)
 *   - Des 2027       -> 2028/2029 dimulai
 *
 * Tahun bisa ditimpa lewat env TAHUN_AJARAN bila sekolah ingin mengunci
 * tahun tertentu (mis. untuk pengujian atau arsip).
 */
class PeriodeSpmb
{
    /** Bulan mulai pendaftaran gelombang 1 (Desember). */
    public const BULAN_MULAI = 12;

    /** Bulan murid baru masuk sekolah (Juli). */
    public const BULAN_MASUK = 7;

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

        // Tahun murid masuk sekolah:
        //   Desember tahun N  -> murid masuk N+1
        //   Januari..Juni N   -> murid masuk N
        //   Juli..November N  -> murid masuk N+1 (persiapan periode berikutnya)
        if ($saat->month >= self::BULAN_MULAI) {
            $tahunMasuk = $saat->year + 1;
        } elseif ($saat->month >= self::BULAN_MASUK) {
            $tahunMasuk = $saat->year + 1;
        } else {
            $tahunMasuk = $saat->year;
        }

        // Tahun ajaran dinamai dari tahun masuk: masuk 2027 -> "2027/2028".
        return $tahunMasuk . '/' . ($tahunMasuk + 1);
    }

    /**
     * Label pendek untuk tampilan: "SPMB 2027".
     * Mengambil angka depan tahun ajaran (tahun murid masuk).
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

    /**
     * Awal periode pendaftaran: 1 Desember pada tahun SEBELUM tahun masuk.
     * Untuk 2027/2028 -> 1 Desember 2026.
     */
    public static function mulai(?CarbonImmutable $saat = null): CarbonImmutable
    {
        $tahunMasuk = (int) self::tahunPendek($saat);

        return self::tanggal($tahunMasuk - 1, self::BULAN_MULAI, 1);
    }

    /**
     * Akhir periode pendaftaran: 30 April pada tahun masuk.
     * Untuk 2027/2028 -> 30 April 2027.
     */
    public static function selesai(?CarbonImmutable $saat = null): CarbonImmutable
    {
        $tahunMasuk = (int) self::tahunPendek($saat);

        return self::tanggal($tahunMasuk, 4, 30)->endOfDay();
    }

    /** Apakah tanggal berada dalam rentang pendaftaran periode ini? */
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

    /**
     * Buat tanggal tanpa terpengaruh "sekarang".
     *
     * CarbonImmutable::create() mengisi bagian yang tidak diberikan dari
     * waktu sekarang, sehingga bulan/tahun bisa tertimpa. setDate() eksplisit
     * memastikan nilai yang kita maksud benar-benar dipakai.
     */
    private static function tanggal(int $tahun, int $bulan, int $hari): CarbonImmutable
    {
        return CarbonImmutable::now()
            ->setDate($tahun, $bulan, $hari)
            ->setTime(0, 0, 0);
    }
}
