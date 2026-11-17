<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Attempt;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Asesmen peserta — Tes CBT, Pengetahuan Umum, Minat & Bakat.
 *
 * Pengacakan:
 *  - soal diundi dari bank soal (mis. 40 soal tersedia, 20 ditampilkan)
 *  - urutan pilihan jawaban diacak dan dilabeli ulang A/B/C/D
 *  - undian disimpan per percobaan, jadi tetap sama saat peserta kembali
 */
class AsesmenController extends Controller
{
    private const SKALA = [
        ['1', 'Sangat tidak setuju'],
        ['2', 'Tidak setuju'],
        ['3', 'Netral'],
        ['4', 'Setuju'],
        ['5', 'Sangat setuju'],
    ];

    /* ==================== MULAI / LANJUT ==================== */

    private function attemptBerjalan(Assessment $a, int $userId): Attempt
    {
        // Asesmen hanya dikerjakan sekali. Bila sudah selesai, jangan buat
        // percobaan baru — kembalikan percobaan yang selesai agar peserta
        // diarahkan ke halaman hasil (bukan memulai ulang).
        $selesai = Attempt::where('user_id', $userId)
            ->where('assessment_id', $a->id)
            ->whereIn('status', ['selesai', 'habis'])
            ->latest()->first();

        if ($selesai) {
            return $selesai;
        }

        $att = Attempt::firstOrCreate(
            ['user_id' => $userId, 'assessment_id' => $a->id, 'status' => 'jalan'],
            ['mulai_at' => now(), 'total_soal' => $a->jumlah_soal]
        );

        // waktu habis -> kunci lalu mulai percobaan baru
        if ($att->sisaDetik() <= 0) {
            $this->kunci($att, 'habis');
            $att = Attempt::create([
                'user_id'       => $userId,
                'assessment_id' => $a->id,
                'mulai_at'      => now(),
                'status'        => 'jalan',
                'total_soal'    => $a->jumlah_soal,
            ]);
        }

        // undi soal & urutan opsi (sekali saja)
        $att->undi();

        return $att->fresh();
    }

    private function halaman(Request $request, string $kode)
    {
        $a   = Assessment::byKode($kode);
        $att = $this->attemptBerjalan($a, auth()->id());

        // sudah selesai -> tampilkan hasil, bukan memulai ulang
        if (in_array($att->status, ['selesai', 'habis'], true)) {
            return redirect()->route('asesmen.hasil')
                ->with('success', "{$a->nama} sudah kamu selesaikan. Berikut hasilnya.");
        }

        $soal = $att->soalTerpilih();
        $jawab = $att->answers()->pluck('jawaban', 'question_id')->toArray();

        if ($soal->isEmpty()) {
            return view('asesmen.kosong', ['a' => $a]);
        }

        // nomor posisi (1..N), bukan nomor asli soal
        $pos = (int) $request->get('no', 1);
        $pos = max(1, min($pos, $soal->count()));

        $q      = $soal[$pos - 1];
        $terisi = array_filter($jawab, fn ($v) => $v !== null && $v !== '');

        $kosong = [];
        foreach ($soal as $i => $s) {
            if (empty($jawab[$s->id])) {
                $kosong[] = $i + 1;
            }
        }

        return view('asesmen.ujian', [
            'a'        => $a,
            'attempt'  => $att,
            'soal'     => $soal,
            'q'        => $q,
            'pos'      => $pos,
            'jawab'    => $jawab,
            'terjawab' => count($terisi),
            'kosong'   => $kosong,
            'skala'    => $a->is_skala ? self::SKALA : [],
            'opsi'     => $a->is_skala ? [] : $att->opsiTampil($q),
            'sisa'     => $att->sisa_format,
            'progress' => $soal->count() ? round(count($terisi) / $soal->count() * 100) : 0,
        ]);
    }

    public function cbt(Request $request)   { return $this->halaman($request, 'cbt'); }
    public function umum(Request $request)  { return $this->halaman($request, 'umum'); }
    public function minat(Request $request) { return $this->halaman($request, 'minat'); }

    /* ==================== SIMPAN JAWABAN (AJAX) ==================== */

    public function simpan(Request $request, string $kode)
    {
        $a = Assessment::byKode($kode);

        $att = Attempt::where('user_id', auth()->id())
            ->where('assessment_id', $a->id)
            ->where('status', 'jalan')
            ->latest()->firstOrFail();

        if ($att->sisaDetik() <= 0) {
            $this->kunci($att, 'habis');
            return response()->json(['ok' => false, 'habis' => true]);
        }

        $data = $request->validate([
            'question_id' => ['required', 'integer'],
            // Batas disamakan dengan lebar kolom answers.jawaban (VARCHAR 500).
            // Sebelumnya max:8, sehingga pilihan jawaban yang lebih panjang
            // dari 8 karakter selalu ditolak.
            'jawaban'     => ['required', 'string', 'max:500'],
        ]);

        // soal harus termasuk yang diundi untuk percobaan ini
        $ids = $att->soal_ids ?: [];
        if ($ids && ! in_array((int) $data['question_id'], array_map('intval', $ids), true)) {
            return response()->json(['ok' => false, 'pesan' => 'Soal bukan bagian dari ujian ini.'], 422);
        }

        $q = Question::findOrFail($data['question_id']);

        DB::table('answers')->updateOrInsert(
            ['attempt_id' => $att->id, 'question_id' => $q->id],
            [
                'jawaban'    => $data['jawaban'],
                'benar'      => $a->is_skala ? null : ($q->jawaban === $data['jawaban']),
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        $terjawab = $att->answers()->whereNotNull('jawaban')->count();
        $total    = count($ids) ?: $a->jumlah_soal;

        return response()->json([
            'ok'       => true,
            'terjawab' => $terjawab,
            'total'    => $total,
            'progress' => $total ? round($terjawab / $total * 100) : 0,
        ]);
    }

    /* ==================== SELESAI ==================== */

    public function selesai(string $kode)
    {
        $a = Assessment::byKode($kode);

        $att = Attempt::where('user_id', auth()->id())
            ->where('assessment_id', $a->id)
            ->where('status', 'jalan')->latest()->first();

        if ($att) {
            $this->kunci($att, 'selesai');
        }

        return redirect()->route('asesmen.hasil')
            ->with('success', "{$a->nama} selesai dikerjakan.");
    }

    /** Hitung skor lalu tandai selesai */
    private function kunci(Attempt $att, string $status): void
    {
        $a     = $att->assessment;
        $total = count($att->soal_ids ?: []) ?: $a->jumlah_soal;

        if ($a->is_skala) {
            $rows = DB::table('answers')
                ->join('questions', 'questions.id', '=', 'answers.question_id')
                ->where('answers.attempt_id', $att->id)
                ->whereNotNull('answers.jawaban')
                ->select('questions.dimensi', 'answers.jawaban')
                ->get();

            $profil = [];
            foreach ($rows as $r) {
                $d = $r->dimensi ?: 'lain';
                $profil[$d] = ($profil[$d] ?? 0) + (int) $r->jawaban;
            }
            arsort($profil);

            $terjawab = array_sum($profil);
            $maks     = $total * 5;

            $att->update([
                'status'     => $status,
                'selesai_at' => now(),
                'benar'      => 0,
                'total_soal' => $total,
                'profil'     => $profil ?: null,
                'skor'       => $maks ? (int) round($terjawab / $maks * 100) : 0,
            ]);

            return;
        }

        $benar = DB::table('answers')
            ->join('questions', 'questions.id', '=', 'answers.question_id')
            ->where('answers.attempt_id', $att->id)
            ->whereColumn('answers.jawaban', 'questions.jawaban')
            ->count();

        $att->update([
            'status'     => $status,
            'selesai_at' => now(),
            'benar'      => $benar,
            'total_soal' => $total,
            'skor'       => $total ? (int) round($benar / $total * 100) : 0,
        ]);

        $att->answers()->with('question')->get()->each(function ($ans) {
            if ($ans->question) {
                $ans->update(['benar' => $ans->jawaban === $ans->question->jawaban]);
            }
        });
    }

    /* ==================== HASIL ==================== */

    public function hasil()
    {
        $userId = auth()->id();

        $daftar = Assessment::aktif()->get()->map(function (Assessment $a) use ($userId) {
            $att = Attempt::where('user_id', $userId)
                ->where('assessment_id', $a->id)
                ->whereIn('status', ['selesai', 'habis'])
                ->latest()->first();

            return ['a' => $a, 'att' => $att];
        });

        $selesai = $daftar->filter(fn ($r) => $r['att'] !== null);

        $peta = [
            'realistik'    => ['Realistik', 'Suka bekerja dengan alat, mesin, dan kegiatan praktik langsung.',
                                ['Teknik & rekayasa', 'Praktik kejuruan', 'Perawatan & perbaikan']],
            'investigatif' => ['Investigatif', 'Suka menganalisis, meneliti, dan memecahkan masalah.',
                                ['Analisis data', 'Penelitian', 'Pemecahan masalah teknis']],
            'artistik'     => ['Artistik', 'Kreatif, ekspresif, dan peka terhadap keindahan.',
                                ['Desain & visual', 'Penulisan kreatif', 'Presentasi']],
            'sosial'       => ['Sosial', 'Senang membantu, membimbing, dan bekerja dengan orang lain.',
                                ['Pelayanan pelanggan', 'Pembimbingan', 'Kerja tim']],
            'enterprise'   => ['Enterprising', 'Suka memimpin, meyakinkan, dan mengambil keputusan.',
                                ['Kepemimpinan', 'Kewirausahaan', 'Negosiasi']],
            'konvensional' => ['Konvensional', 'Teliti, teratur, dan nyaman bekerja dengan data.',
                                ['Administrasi', 'Pengarsipan', 'Pengolahan data']],
        ];

        $profil = null;
        $potensi = [];

        $minat = $selesai->firstWhere(fn ($r) => $r['a']->kode === 'minat');
        if ($minat && $minat['att']->profil) {
            $kode = array_key_first($minat['att']->profil);
            if (isset($peta[$kode])) {
                [$judul, $desc, $pot] = $peta[$kode];
                $profil  = ['code' => $judul, 'desc' => $desc];
                $potensi = $pot;
            }
        }

        // untuk rincian jawaban: pakai yang punya soal pilihan
        $rincian = $daftar->first(fn ($r) => $r['att'] && ! $r['a']->is_skala);
        $detail  = [];

        if ($rincian) {
            $att = $rincian['att'];
            foreach ($att->soalTerpilih() as $i => $s) {
                $ans = $att->answers()->where('question_id', $s->id)->first();
                $detail[] = [
                    'pos'    => $i + 1,
                    'soal'   => $s,
                    'jawab'  => $ans?->jawaban,
                    'benar'  => $ans?->benar,
                ];
            }
        }

        // Rincian benar/salah TIDAK lagi disiapkan untuk peserta.
        //
        // Hasil per soal (benar/salah) dan kunci jawaban hanya boleh dilihat
        // panitia SPMB lewat panel /panel-spmb. Peserta hanya melihat bahwa
        // jawabannya sudah tersimpan, tanpa skor maupun kunci.
        return view('asesmen.hasil', [
            'daftar'  => $daftar,
            'selesai' => $selesai,
            'profil'  => $profil,
            'potensi' => $potensi,
            'rincian' => null,
            'detail'  => [],
        ]);
    }
}
