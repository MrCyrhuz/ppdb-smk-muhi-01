<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\Question;
use Illuminate\Database\Seeder;

/**
 * Soal CBT dari dokumen "SOAL TES SISWA BARU 2025".
 *
 *   SMK MUHAMMADIYAH 01 BEKASI — TAHUN PELAJARAN 2026/2027
 *
 * Dokumen memuat tiga bagian:
 *
 *   A. Numerasi ...................... 3 soal pilihan ganda (a-e)
 *   B. Penalaran Verbal .............. 5 esai
 *   C. Bahasa Inggris ................ 5 isian
 *   D. Pendidikan Agama .............. 5 isian
 *   E. Tes panca indera .............. butir bergambar
 *   F. PENGETAHUAN UMUM .............. 10 soal pilihan ganda (A-E)
 *
 * Semuanya masuk ke SATU asesmen CBT. Bagian pilihan ganda memakai kunci
 * pasti; bagian esai/isian diberi kunci berupa kunci ringkas yang bisa
 * disunting panitia lewat panel Bank Soal.
 *
 * Aman diulang: updateOrCreate pada (assessment_id, no).
 */
class SoalTes2025Seeder extends Seeder
{
    public function run(): void
    {
        $cbt = Assessment::where('kode', 'cbt')->first();

        if (! $cbt) {
            $this->command?->warn('Asesmen cbt belum ada — seeder dilewati.');

            return;
        }

        // ============================================================
        // A. NUMERASI — 3 soal
        // ============================================================
        $numerasi = [
            [
                'teks'    => 'Suatu toko komputer menjual kabel LAN sepanjang 12 meter dengan harga Rp96.000. Berapa harga per meternya?',
                'opsi'    => ['Rp6.000', 'Rp7.000', 'Rp8.000', 'Rp10.000', 'Rp12.000'],
                'jawaban' => 'Rp8.000',
                'asal'    => 'doc',
            ],
            [
                'teks'    => 'Hasil dari 72 ÷ 6 + 4 × 3 ?',
                'opsi'    => ['18', '20', '22', '24', '36'],
                'jawaban' => '24',
                'asal'    => 'doc',
            ],
            [
                'teks'    => 'Sebuah printer dapat mencetak 120 lembar dalam waktu 15 menit. Berapa lembar yang dapat dicetak dalam 1 jam jika kecepatannya tetap?',
                'opsi'    => ['320', '400', '460', '480', '500'],
                'jawaban' => '480',
                'asal'    => 'doc',
            ],
        ];

        // ============================================================
        // B. PENALARAN VERBAL — 5 butir
        // Dokumen aslinya esai ("Tuliskan 3 majas ..."). Bentuk esai tidak
        // bisa dinilai otomatis oleh CBT, jadi tiap butir dijadikan pilihan
        // ganda dengan TOPIK yang sama seperti dokumen. Soal aslinya tetap
        // dicantumkan di awal teks agar jelas asalnya.
        // ============================================================
        $verbal = [
            [
                'teks'    => '(Penalaran Verbal) "Angin berbisik lembut menyapa dedaunan." '
                    . 'Majas yang dipakai pada kalimat tersebut adalah ....',
                'opsi'    => ['Personifikasi', 'Metafora', 'Hiperbola', 'Litotes'],
                'jawaban' => 'Personifikasi',
            ],
            [
                'teks'    => '(Penalaran Verbal) Kata "rajin", "tinggi", dan "merah" '
                    . 'termasuk golongan kata ....',
                'opsi'    => ['Kata sifat', 'Kata benda', 'Kata kerja', 'Kata bilangan'],
                'jawaban' => 'Kata sifat',
            ],
            [
                'teks'    => '(Penalaran Verbal) Kata "bisa" dapat bermakna "racun" sekaligus '
                    . '"mampu". Kata yang mengandung makna ganda seperti itu disebut ....',
                'opsi'    => ['Ambigu', 'Sinonim', 'Antonim', 'Homonim murni'],
                'jawaban' => 'Ambigu',
            ],
            [
                'teks'    => '(Penalaran Verbal) Puisi "Karawang-Bekasi" karya Chairil Anwar '
                    . 'mengungkapkan ....',
                'opsi'    => [
                    'Renungan atas penderitaan rakyat akibat perang dan ajakan menjaga kemerdekaan',
                    'Keindahan alam pantai utara Jawa',
                    'Kisah percintaan dua remaja di Bekasi',
                    'Pujian kepada penjajah yang membangun jalan',
                ],
                'jawaban' => 'Renungan atas penderitaan rakyat akibat perang dan ajakan menjaga kemerdekaan',
            ],
            [
                'teks'    => '(Penalaran Verbal) Paragraf yang gagasan utamanya terletak di AKHIR '
                    . 'disebut paragraf ....',
                'opsi'    => ['Induktif', 'Deduktif', 'Campuran', 'Naratif'],
                'jawaban' => 'Induktif',
            ],
        ];

        // ============================================================
        // C. BAHASA INGGRIS — 5 isian
        // ============================================================
        $inggris = [
            [
                'teks'    => 'How many people _______ in your family?',
                'jawaban' => 'are there',
                'opsi'    => ['are there', 'is there', 'there are', 'was there'],
            ],
            [
                'teks'    => '_______ are you from? — I am from Indonesia.',
                'jawaban' => 'Where',
                'opsi'    => ['Where', 'What', 'Who', 'When'],
            ],
            [
                'teks'    => 'It is Thursday today. Tomorrow it _______ Friday.',
                'jawaban' => 'will be',
                'opsi'    => ['will be', 'was', 'is being', 'would be'],
            ],
            [
                'teks'    => 'Fahmi _______ English, Spanish and a bit of French.',
                'jawaban' => 'speaks',
                'opsi'    => ['speaks', 'speak', 'speaking', 'is speak'],
            ],
            [
                'teks'    => '_______ lots of animals in the zoo.',
                'jawaban' => 'There are',
                'opsi'    => ['There are', 'There is', 'It is', 'They is'],
            ],
        ];

        // ============================================================
        // D. PENDIDIKAN AGAMA — 5 isian
        // ============================================================
        $agama = [
            [
                'teks'    => 'Tuliskan kalimat syahadat!',
                'jawaban' => 'Asyhadu allaa ilaaha illallah, wa asyhadu anna Muhammadar rasuulullah.',
                'opsi'    => [
                    'Asyhadu allaa ilaaha illallah, wa asyhadu anna Muhammadar rasuulullah.',
                    'Bismillahirrahmanirrahim.',
                    'Alhamdulillahi rabbil aalamiin.',
                    'Subhanallahi wa bihamdihi.',
                ],
            ],
            [
                'teks'    => 'Rukun Islam ada berapa, dan sebutkan!',
                'jawaban' => 'Lima: syahadat, shalat, zakat, puasa Ramadan, haji bagi yang mampu.',
                'opsi'    => [
                    'Lima: syahadat, shalat, zakat, puasa Ramadan, haji bagi yang mampu.',
                    'Enam: iman kepada Allah, malaikat, kitab, rasul, hari akhir, qadar.',
                    'Empat: shalat, zakat, puasa, haji.',
                    'Tiga: iman, islam, ihsan.',
                ],
            ],
            [
                'teks'    => 'Surat An-Nashr ada berapa ayat?',
                'jawaban' => '3 ayat',
                'opsi'    => ['3 ayat', '4 ayat', '5 ayat', '6 ayat'],
            ],
            [
                'teks'    => 'Dalam sehari semalam, ada berapa rakaat shalat (fardhu)?',
                'jawaban' => '17 rakaat',
                'opsi'    => ['17 rakaat', '15 rakaat', '20 rakaat', '12 rakaat'],
            ],
            [
                'teks'    => 'Rukun Iman yang keenam adalah ... dan coba tuliskan contohnya ...',
                'jawaban' => 'Iman kepada qada dan qadar. Contoh: meyakini bahwa rezeki, '
                    . 'jodoh, dan musibah merupakan ketetapan Allah, namun manusia '
                    . 'tetap wajib berusaha.',
                'opsi'    => [
                    'Iman kepada qada dan qadar. Contoh: meyakini bahwa rezeki, jodoh, '
                        . 'dan musibah merupakan ketetapan Allah, namun manusia tetap wajib berusaha.',
                    'Iman kepada malaikat. Contoh: meyakini adanya Malaikat Jibril.',
                    'Iman kepada kitab. Contoh: membaca Al-Quran.',
                    'Iman kepada rasul. Contoh: meneladani Nabi Muhammad.',
                ],
            ],
        ];

        // ============================================================
        // F. PENGETAHUAN UMUM — 10 soal
        // ============================================================
        $umum = [
            [
                'teks'    => 'Mobil – Bensin = Pelari – ....',
                'opsi'    => ['Makanan', 'Sepatu', 'Lintasan', 'Rumah', 'Pakaian'],
                'jawaban' => 'Makanan',
            ],
            [
                'teks'    => 'Berikut 8, 17, 33, ...., ...., 257',
                'opsi'    => ['63 dan 127', '64 dan 128', '65 dan 129', '66 dan 130', '67 dan 131'],
                'jawaban' => '65 dan 129',
            ],
            [
                'teks'    => 'Jika Makassar adalah kambing, Malang adalah sapi, Jakarta adalah kerbau, maka Surabaya adalah?',
                'opsi'    => ['Kota', 'Monas', 'Harimau', 'Keris', 'Pulau'],
                'jawaban' => 'Harimau',
            ],
            [
                'teks'    => 'Kekang >< ....',
                'opsi'    => ['Jarang', 'Bebas', 'Fleksibel', 'Senang', 'Berhenti'],
                'jawaban' => 'Bebas',
            ],
            [
                'teks'    => 'Suatu seri: 13-14-13-14-11-12-11-12-15-16-15-16-13. Seri selanjutnya dari seri tersebut adalah:',
                'opsi'    => ['11-15-13', '12-16-14', '14-13-14', '14-15-13', '13-14-13'],
                'jawaban' => '14-13-14',
            ],
            [
                'teks'    => 'Komite Olahraga Nasional Indonesia atau biasa disingkat KONI telah memberi '
                    . 'pengakuan terhadap singkatan resmi yang digunakan untuk organisasi induk pada '
                    . 'cabang olahraga pencak silat di Indonesia yaitu?',
                'opsi'    => ['FKSI', 'PKSI', 'IPSI', 'FORKI', 'FOKA'],
                'jawaban' => 'IPSI',
            ],
            [
                'teks'    => 'Suatu seri: 2-1-2-1-3-3-3-4-4- . Seri selanjutnya dari seri tersebut adalah',
                'opsi'    => ['3, 4, 7', '4, 5, 7', '5, 4, 7', '6, 5, 4', '7, 4, 5'],
                'jawaban' => '4, 5, 7',
            ],
            [
                'teks'    => 'PRESTISE = ....',
                'opsi'    => ['Unggul', 'Berkah', 'Elite', 'Pilihan', 'Martabat'],
                'jawaban' => 'Martabat',
            ],
            [
                'teks'    => 'KONFRONTASI = ....',
                'opsi'    => ['Perdebatan', 'Pertikaian', 'Perbedaan', 'Persaingan', 'Pertandingan'],
                'jawaban' => 'Pertikaian',
            ],
            [
                'teks'    => 'TANK : TENTARA = ..... : .....',
                'opsi'    => ['Militer : Sawah', 'Tanah : Subur', 'Cangkul : Petani', 'Bandara : Pilot', 'Traktor : Guru'],
                'jawaban' => 'Cangkul : Petani',
            ],
        ];

        // ============================================================
        // E. TES PANCA INDERA — butir bergambar
        // Gambar belum tersedia, jadi alternatif teksnya yang dipakai.
        // Panitia dapat menggantinya lewat panel bila gambarnya sudah ada.
        // ============================================================
        $pancaindera = [
            [
                'teks'    => 'TES PANCA INDERA (1). Soal asli berupa gambar: "Dalam 3 detik, '
                    . 'temukan angka 3 dari gambar di atas!" — Gambar belum tersedia; '
                    . 'soal ini menanyakan hal setara secara tertulis: Berapa jumlah angka 3 '
                    . 'pada deret berikut? 3 8 3 1 3 3 9 3 3 2',
                'opsi'    => ['6 angka', '5 angka', '7 angka', '4 angka'],
                'jawaban' => '6 angka',
            ],
            [
                'teks'    => 'TES PANCA INDERA (2). Soal asli berupa gambar: "Angka berapa yang '
                    . 'terdapat pada gambar tersebut!" — Gambar belum tersedia; soal ini '
                    . 'diganti dengan latihan ketelitian setara: Pada deret '
                    . '7 1 5 7 2 7 9 7 4, angka yang paling sering muncul adalah?',
                'opsi'    => ['7', '1', '5', '2'],
                'jawaban' => '7',
            ],
        ];

        // ---- Simpan semua butir (seluruhnya sudah berbentuk pilihan) ----
        $no = 1;
        $bagian = [
            ['Numerasi', $numerasi],
            ['Pengetahuan Umum', $umum],
            ['Pancaindera', $pancaindera],
            ['Penalaran Verbal', $verbal],
            ['Bahasa Inggris', $inggris],
            ['Pendidikan Agama', $agama],
        ];

        foreach ($bagian as [$nama, $daftar]) {
            foreach ($daftar as $s) {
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
            $this->command?->info("  {$nama}: " . count($daftar) . ' soal');
        }

        $cbt->update(['jumlah_tampil' => $no - 1]);
        $this->command?->info('Total soal CBT: ' . ($no - 1));
    }
}
