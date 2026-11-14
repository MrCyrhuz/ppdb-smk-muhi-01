<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Attempt;
use App\Models\Pendaftar;

/**
 * Dashboard & halaman peserta.
 *
 * Menyediakan:
 *  - data pendaftaran milik user yang login
 *  - status tiap asesmen (belum / sedang / selesai + skor)
 *  - tahapan pendaftaran yang sebenarnya (bukan statis)
 *  - pengumuman hasil seleksi
 */
class PesertaController extends Controller
{
    private function pendaftar(): ?Pendaftar
    {
        $user = auth()->user();

        return Pendaftar::where('user_id', $user->id)->latest()->first()
            ?? Pendaftar::where('email', $user->email)->latest()->first();
    }

    /** Status tiap asesmen untuk user ini */
    private function statusAsesmen(?int $userId): array
    {
        if (! $userId) {
            return [];
        }

        return Assessment::aktif()->get()->map(function (Assessment $a) use ($userId) {
            // utamakan percobaan yang sudah selesai; kalau belum ada, ambil yang berjalan
            $percobaan = Attempt::where('user_id', $userId)
                ->where('assessment_id', $a->id)
                ->whereIn('status', ['selesai', 'habis'])
                ->latest()->first()
                ?? Attempt::where('user_id', $userId)
                    ->where('assessment_id', $a->id)
                    ->where('status', 'jalan')
                    ->latest()->first();

            $selesai = $percobaan && in_array($percobaan->status, ['selesai', 'habis'], true);
            $jalan   = $percobaan && $percobaan->status === 'jalan';

            return [
                'a'        => $a,
                'attempt'  => $percobaan,
                'selesai'  => $selesai,
                'jalan'    => $jalan,
                'terjawab' => $percobaan ? $percobaan->answers()->whereNotNull('jawaban')->count() : 0,
                'skor'     => $selesai ? $percobaan->skor : null,
                'benar'    => $selesai ? $percobaan->benar : null,
                'total'    => $percobaan?->total_soal ?: $a->jumlah_soal,
            ];
        })->all();
    }

    public function dashboard()
    {
        $user      = auth()->user();
        $pendaftar = $this->pendaftar();
        $asesmen   = $this->statusAsesmen($user->id);

        // ringkasan
        $selesaiCount = collect($asesmen)->where('selesai', true)->count();
        $totalAsesmen = count($asesmen);

        // rata-rata skor asesmen pilihan ganda (minat tidak dihitung rata-rata)
        $skorAda = collect($asesmen)->filter(fn ($r) => $r['selesai'] && ! $r['a']->is_skala)->pluck('skor');
        $rataSkor = $skorAda->count() ? (int) round($skorAda->avg()) : null;

        // hasil seleksi (hanya tampil bila sudah diumumkan)
        $hasil = $pendaftar?->hasilSeleksi;

        // tahapan sebenarnya
        $tahap = [
            ['Formulir dikirim',                          $pendaftar !== null],
            ['Berkas diverifikasi',                       $pendaftar && $pendaftar->status === 'terverifikasi'],
            ['Ikuti asesmen',                             $totalAsesmen > 0 && $selesaiCount >= $totalAsesmen],
            ['Pengumuman hasil',                          (bool) ($hasil && $hasil->sudah_diumumkan)],
        ];

        return view('dashboard', [
            'pendaftar'     => $pendaftar,
            'user'          => $user,
            'asesmen'       => $asesmen,
            'selesaiCount'  => $selesaiCount,
            'totalAsesmen'  => $totalAsesmen,
            'rataSkor'      => $rataSkor,
            'tahap'         => $tahap,
            'hasil'         => $hasil,
        ]);
    }

    /** Halaman pengumuman hasil seleksi */
    public function hasilSeleksi()
    {
        $pendaftar = $this->pendaftar();
        $hasil     = $pendaftar?->hasilSeleksi;

        return view('peserta.hasil-seleksi', [
            'pendaftar' => $pendaftar,
            'hasil'     => $hasil,
        ]);
    }
}
