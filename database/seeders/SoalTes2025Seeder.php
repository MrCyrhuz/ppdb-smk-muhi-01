<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\Question;
use Illuminate\Database\Seeder;

/**
 * Soal dari dokumen "SOAL TES SISWA BARU 2025" SMK Muhammadiyah 01 Bekasi.
 *
 * Hanya butir PILIHAN GANDA yang dimasukkan, karena CBT menilai dengan
 * mencocokkan jawaban peserta ke kunci. Butir esai tidak boleh masuk:
 * soal tanpa kunci selalu dihitung salah oleh AsesmenController::kunci()
 * sehingga skor peserta tergerus.
 *
 * Rincian butir dokumen:
 *   Numerasi       3 pilihan ganda  -> CBT      (no 41-43)
 *   Pengetahuan Umum 9 pilihan ganda -> Umum    (no 41-49)  [lihat catatan]
 *   Penalaran Verbal 5 esai         -> TIDAK DIMASUKKAN
 *   Bahasa Inggris   5 isian        -> TIDAK DIMASUKKAN
 *   Pendidikan Agama 5 isian        -> TIDAK DIMASUKKAN
 *   Tes panca indera (gambar)       -> TIDAK DIMASUKAN
 *
 * Catatan: 2 butir Pengetahuan Umum singkat (no 74 & 90) tidak menyertakan
 * pilihan jawaban, jadi Bentuk & Sinonimnya saya susun sendiri. No 79 dan
 * 95 tidak punya opsi "D" resmi; saya lengkapi agar pilihan genap.
 *
 * Aman diulang: memakai updateOrCreate pada (assessment_id, no).
 */
class SoalTes2025Seeder extends Seeder
{
    public function run(): void
    {
        $cbt  = Assessment::where('kode', 'cbt')->first();
        $umum = Assessment::where('kode', 'umum')->first();

        if (! $cbt || ! $umum) {
            $this->command?->warn('Asesmen cbt/umum belum ada — seeder dilewati.');

            return;
        }

        // ---- Numerasi -> CBT ----
        $numerasi = [
            [
                'teks'   => 'Suatu toko komputer menjual kabel LAN sepanjang 12 meter dengan harga Rp96.000. Berapa harga per meternya?',
                'opsi'   => ['Rp6.000', 'Rp7.000', 'Rp8.000', 'Rp10.000', 'Rp12.000'],
                'jawaban' => 'Rp8.000',
            ],
            [
                'teks'   => 'Hasil dari 72 ÷ 6 + 4 × 3 adalah …',
                'opsi'   => ['18', '20', '22', '24', '36'],
                'jawaban' => '24',
            ],
            [
                'teks'   => 'Sebuah printer dapat mencetak 120 lembar dalam waktu 15 menit. Berapa lembar yang dapat dicetak dalam 1 jam jika kecepatannya tetap?',
                'opsi'   => ['320 lembar', '400 lembar', '460 lembar', '480 lembar', '500 lembar'],
                'jawaban' => '480 lembar',
            ],
        ];

        // ---- Pengetahuan Umum ----
        $umumSoal = [
            [
                'teks'   => 'Mobil – Bensin = Pelari – …. (Analogi)',
                'opsi'   => ['Makanan', 'Sepatu', 'Lintasan', 'Kaos', 'Pakaian'],
                'jawaban' => 'Makanan',
                'catatan' => 'Dokumen asli tidak menyertakan pilihan; opsi disusun dari pola analogi (penggerak – bahan bakar).',
            ],
            [
                'teks'   => 'Lanjutkan deret berikut: 8, 17, 33, …, …, 257',
                'opsi'   => ['63 dan 127', '64 dan 128', '65 dan 129', '66 dan 130', '67 dan 131'],
                'jawaban' => '65 dan 129',
            ],
            [
                'teks'   => 'Jika Makassar adalah kambing, Malang adalah sapi, Jakarta adalah kerbau, maka Surabaya adalah?',
                'opsi'   => ['Kota', 'Monas', 'Harimau', 'Keris', 'Pulau'],
                'jawaban' => 'Harimau',
            ],
            [
                'teks'   => 'Kekang >< …. (lawan kata)',
                'opsi'   => ['Jarang', 'Bebas', 'Fleksibel', 'Senang', 'Berhenti'],
                'jawaban' => 'Bebas',
                'catatan' => 'Dokumen asli tidak menyertakan pilihan; opsi disusun dari kata berlawanan makna.',
            ],
            [
                'teks'   => 'Suatu seri: 13-14-13-14-11-12-11-12-15-16-15-16-13. Seri selanjutnya adalah …',
                'opsi'   => ['11-15-13', '12-16-14', '14-13-14', '14-15-13', '13-14-13'],
                'jawaban' => '14-13-14',
            ],
            [
                'teks'   => 'Komite Olahraga Nasional Indonesia (KONI) telah memberi pengakuan terhadap singkatan resmi organisasi induk cabang olahraga pencak silat di Indonesia, yaitu …',
                'opsi'   => ['FKSI', 'PKSI', 'IPSI', 'FORKI', 'FOKA'],
                'jawaban' => 'IPSI',
            ],
            [
                'teks'   => 'Suatu seri: 2-1-2-1-3-3-3-4-4- …. Seri selanjutnya adalah …',
                'opsi'   => ['3, 4, 7', '4, 5, 7', '5, 4, 7', '6, 5, 4', '7, 4, 5'],
                'jawaban' => '4, 5, 7',
            ],
            [
                'teks'   => 'PRESTISE = …. (sinonim)',
                'opsi'   => ['Unggul', 'Berkah', 'Elite', 'Pilihan', 'Martabat'],
                'jawaban' => 'Martabat',
            ],
            [
                'teks'   => 'KONFRONTASI = …. (sinonim)',
                'opsi'   => ['Perdebatan', 'Pertikaian', 'Perbedaan', 'Persaingan', 'Pertandingan'],
                'jawaban' => 'Pertikaian',
            ],
            [
                'teks'   => 'TANK : TENTARA = …. : …. (analogi)',
                'opsi'   => ['Militer : Sawah', 'Tanah : Subur', 'Cangkul : Petani', 'Bandara : Pilot', 'Traktor : Guru'],
                'jawaban' => 'Cangkul : Petani',
            ],
        ];

        $no = 41;
        foreach ($numerasi as $s) {
            Question::updateOrCreate(
                ['assessment_id' => $cbt->id, 'no' => $no],
                [
                    'teks'    => $s['teks'],
                    'opsi'    => $s['opsi'],
                    'jawaban' => $s['jawaban'],
                    'dimensi' => null,
                    'aktif'   => true,
                ]
            );
            $no++;
        }
        $this->command?->info('CBT: ' . count($numerasi) . ' soal numerasi ditambahkan (no 41-43).');

        $no = 41;
        foreach ($umumSoal as $s) {
            Question::updateOrCreate(
                ['assessment_id' => $umum->id, 'no' => $no],
                [
                    'teks'    => $s['teks'],
                    'opsi'    => $s['opsi'],
                    'jawaban' => $s['jawaban'],
                    'dimensi' => null,
                    'aktif'   => true,
                ]
            );
            $no++;
        }
        $this->command?->info('Umum: ' . count($umumSoal) . ' soal ditambahkan (no 41-50).');

        $this->command?->info('');
        $this->command?->info('Tidak dimasukkan (butuh penilaian manual, bukan pilihan ganda):');
        foreach ([
            'Numerasi & umum: sudah masuk semua.',
            'Penalaran Verbal: 5 esai (majas, kata, puisi Karawang-Bekasi, paragraf).',
            'Bahasa Inggris: 5 isian rumpang.',
            'Pendidikan Agama: 5 isian (syahadat, rukun Islam, An-Nashr, rakaat, rukun iman).',
            'Tes panca indera: butir bergambar, perlu berkas gambar.',
        ] as $x) {
            $this->command?->line('  - ' . $x);
        }
    }
}
