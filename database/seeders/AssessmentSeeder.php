<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\Question;
use Illuminate\Database\Seeder;

/**
 * Bank soal: 40 soal per asesmen, ditampilkan 20 secara acak.
 * Urutan pilihan jawaban juga diacak per peserta.
 */
class AssessmentSeeder extends Seeder
{
    public function run(): void
    {
        $this->cbt();
        $this->umum();
        $this->minat();

        $this->command?->info('Bank soal siap (pengacakan aktif).');
    }

    /* ================= 01. Tes CBT — 40 soal ================= */
    private function cbt(): void
    {
        $a = Assessment::updateOrCreate(
            ['kode' => 'cbt'],
            [
                'nama'          => 'Tes CBT',
                'deskripsi'     => 'Kemampuan dasar akademik: numerik & logika',
                'jenis'         => 'pilihan',
                'durasi_menit'  => 45,
                'jumlah_tampil' => 20,
                'acak_soal'     => true,
                'acak_opsi'     => true,
                'urutan'        => 1,
                'aktif'         => true,
            ]
        );

        $soal = [
            ['Hasil dari 12 × 8 − 36 ÷ 4 adalah …', ['87','88','90','96'], 0],
            ['Jika 3x + 6 = 21, maka nilai x adalah …', ['3','5','7','9'], 1],
            ['Lanjutkan pola: 2, 4, 8, 16, …', ['18','24','32','36'], 2],
            ['Berapakah 25% dari 240?', ['50','55','60','65'], 2],
            ['Lanjutkan pola: 1, 4, 9, 16, …', ['20','24','25','30'], 2],
            ['Sebuah barang Rp80.000 didiskon 15%. Harga akhirnya …', ['Rp64.000','Rp68.000','Rp70.000','Rp72.000'], 1],
            ['Jika 5 pekerja menyelesaikan proyek dalam 12 hari, 10 pekerja memerlukan …', ['4 hari','6 hari','8 hari','24 hari'], 1],
            ['Rata-rata dari 7, 9, 11, 13 adalah …', ['9','10','11','12'], 1],
            ['Berapakah 2/5 dari 150?', ['50','55','60','65'], 2],
            ['Lanjutkan pola: 3, 6, 11, 18, …', ['25','26','27','28'], 2],
            ['Semua siswa memakai seragam. Budi seorang siswa. Maka …', ['Budi mungkin memakai seragam','Budi pasti memakai seragam','Budi tidak memakai seragam','Tidak dapat disimpulkan'], 1],
            ['Jika A > B dan B > C, maka …', ['A < C','A = C','A > C','Tidak dapat ditentukan'], 2],
            ['Sebuah kubus memiliki 6 sisi. Total rusuknya …', ['8','10','12','14'], 2],
            ['Berapakah hasil 144 ÷ 12 + 6 × 2?', ['22','24','26','28'], 1],
            ['Keliling persegi dengan sisi 9 cm adalah …', ['18 cm','27 cm','36 cm','81 cm'], 2],
            ['Lanjutkan pola: 100, 90, 81, 73, …', ['65','66','67','68'], 1],
            ['Jika hari ini Senin, 40 hari lagi adalah hari …', ['Rabu','Kamis','Jumat','Sabtu'], 2],
            ['Berapakah 15% dari 400?', ['55','60','65','70'], 1],
            ['Sebuah segitiga memiliki sudut 90° dan 45°. Sudut ketiga …', ['30°','45°','60°','90°'], 1],
            ['Lanjutkan pola: 5, 10, 20, 40, …', ['60','70','80','90'], 2],

            // ---- tambahan agar bank soal 40 ----
            ['Berapakah 7 × 13 − 11?', ['80','82','84','86'], 0],
            ['Jika 4x − 8 = 20, maka x = …', ['5','6','7','8'], 2],
            ['Lanjutkan pola: 81, 27, 9, 3, …', ['0','1','2','3'], 1],
            ['Berapakah 40% dari 75?', ['25','28','30','32'], 2],
            ['Sebuah roda berputar 60 kali per menit. Dalam 5 menit … kali', ['240','280','300','320'], 2],
            ['Harga Rp250.000 naik 20%. Harga barunya …', ['Rp280.000','Rp290.000','Rp300.000','Rp310.000'], 2],
            ['Rata-rata dari 12, 15, 18, 21, 24 adalah …', ['16','17','18','19'], 2],
            ['Berapakah 3/4 dari 200?', ['140','150','160','170'], 1],
            ['Lanjutkan pola: 2, 6, 12, 20, …', ['28','30','32','34'], 1],
            ['Jika semua A adalah B, dan semua B adalah C, maka …', ['Semua A adalah C','Semua C adalah A','Tidak ada A yang C','Tidak dapat disimpulkan'], 0],
            ['Sebuah balok 4×3×2. Volumenya …', ['18','20','24','26'], 2],
            ['Berapakah 256 ÷ 8 + 4 × 3?', ['44','46','48','50'], 0],
            ['Luas persegi dengan sisi 11 cm adalah …', ['111 cm²','121 cm²','131 cm²','141 cm²'], 1],
            ['Lanjutkan pola: 7, 14, 28, 56, …', ['98','104','112','120'], 2],
            ['Jika hari ini Rabu, 100 hari lagi adalah hari …', ['Kamis','Jumat','Sabtu','Minggu'], 1],
            ['Berapakah 5% dari 1.200?', ['50','55','60','65'], 2],
            ['Jumlah sudut dalam segitiga adalah …', ['90°','180°','270°','360°'], 1],
            ['Lanjutkan pola: 4, 9, 16, 25, …', ['32','34','36','38'], 2],
            ['Sebuah mobil menempuh 240 km dalam 3 jam. Kecepatannya …', ['70 km/jam','75 km/jam','80 km/jam','85 km/jam'], 2],
            ['Jika 2/3 dari suatu bilangan adalah 18, bilangannya …', ['24','26','27','30'], 2],
        ];

        $this->isiSoal($a, $soal);
    }

    /* ================= 02. Pengetahuan Umum — 40 soal ================= */
    private function umum(): void
    {
        $a = Assessment::updateOrCreate(
            ['kode' => 'umum'],
            [
                'nama'          => 'Pengetahuan Umum',
                'deskripsi'     => 'Wawasan kebangsaan, sejarah, dan pengetahuan dasar',
                'jenis'         => 'pilihan',
                'durasi_menit'  => 30,
                'jumlah_tampil' => 20,
                'acak_soal'     => true,
                'acak_opsi'     => true,
                'urutan'        => 2,
                'aktif'         => true,
            ]
        );

        $soal = [
            ['Proklamasi Kemerdekaan Indonesia dibacakan pada tanggal …', ['17 Agustus 1945','18 Agustus 1945','1 Juni 1945','28 Oktober 1928'], 0],
            ['Pancasila sebagai dasar negara disahkan pada tanggal …', ['1 Juni 1945','17 Agustus 1945','18 Agustus 1945','1 Oktober 1965'], 2],
            ['Pencipta lagu Indonesia Raya adalah …', ['W.R. Supratman','Ismail Marzuki','Kusbini','C. Simanjuntak'], 0],
            ['Ibu kota Provinsi Jawa Barat adalah …', ['Bekasi','Bandung','Bogor','Semarang'], 1],
            ['Organisasi Muhammadiyah didirikan oleh …', ['KH Ahmad Dahlan','KH Hasyim Asyari','Ki Hajar Dewantara','Douwes Dekker'], 0],
            ['Sumpah Pemuda diikrarkan pada tahun …', ['1908','1928','1945','1949'], 1],
            ['Alat musik angklung berasal dari daerah …', ['Jawa Tengah','Bali','Jawa Barat','Sumatra Barat'], 2],
            ['Teks Proklamasi disusun di rumah …', ['Soekarno','Laksamana Maeda','Moh. Hatta','Ahmad Soebardjo'], 1],
            ['Badan yang menetapkan UUD 1945 adalah …', ['BPUPKI','PPKI','KNIP','DPR'], 1],
            ['Hari Pendidikan Nasional diperingati tanggal …', ['2 Mei','20 Mei','1 Juni','10 November'], 0],
            ['Danau terluas di Indonesia adalah …', ['Danau Toba','Danau Sentani','Danau Singkarak','Danau Batur'], 0],
            ['Mata uang negara Jepang adalah …', ['Won','Yen','Yuan','Baht'], 1],
            ['Perubahan energi pada kipas angin adalah …', ['Listrik → panas','Listrik → gerak','Gerak → listrik','Panas → gerak'], 1],
            ['Planet terdekat dengan Matahari adalah …', ['Venus','Merkurius','Bumi','Mars'], 1],
            ['Organisasi ASEAN didirikan pada tahun …', ['1945','1967','1976','1999'], 1],
            ['Zat yang diperlukan tumbuhan untuk fotosintesis adalah …', ['Oksigen','Nitrogen','Karbon dioksida','Helium'], 2],
            ['Kitab suci umat Islam adalah …', ['Injil','Taurat','Al-Quran','Zabur'], 2],
            ['Gunung tertinggi di Pulau Jawa adalah …', ['Semeru','Slamet','Merapi','Sumbing'], 0],
            ['Bapak Proklamator Indonesia adalah …', ['Soekarno & Moh. Hatta','Soekarno & Sjahrir','Hatta & Tan Malaka','Soekarno & Soeharto'], 0],
            ['Satuan kuat arus listrik adalah …', ['Volt','Ohm','Ampere','Watt'], 2],

            // ---- tambahan ----
            ['Ibu kota negara Indonesia saat ini adalah …', ['Jakarta','Bandung','Nusantara','Surabaya'], 2],
            ['Lambang negara Indonesia adalah …', ['Garuda Pancasila','Bhinneka Tunggal Ika','Merah Putih','Padi dan Kapas'], 0],
            ['Semboyan bangsa Indonesia adalah …', ['Tut Wuri Handayani','Bhinneka Tunggal Ika','Jalesveva Jayamahe','Kartika Eka Paksi'], 1],
            ['Jumlah provinsi di Indonesia saat ini sekitar …', ['33','34','38','40'], 2],
            ['Hari Sumpah Pemuda diperingati tanggal …', ['20 Mei','28 Oktober','10 November','1 Oktober'], 1],
            ['Hari Pahlawan diperingati tanggal …', ['10 November','20 Mei','17 Agustus','1 Oktober'], 0],
            ['Alat pengukur suhu udara adalah …', ['Barometer','Termometer','Higrometer','Anemometer'], 1],
            ['Proses perubahan air menjadi uap disebut …', ['Kondensasi','Evaporasi','Presipitasi','Sublimasi'], 1],
            ['Bahan bakar utama kendaraan bermotor di Indonesia adalah …', ['Bensin','Air','Batu bara','Kayu'], 0],
            ['Organisasi PBB dibentuk pada tahun …', ['1919','1939','1945','1967'], 2],
            ['Ibu kota Jepang adalah …', ['Osaka','Kyoto','Tokyo','Nagoya'], 2],
            ['Mata uang negara Malaysia adalah …', ['Ringgit','Baht','Peso','Dolar'], 0],
            ['Alat yang mengubah energi gerak menjadi listrik disebut …', ['Motor','Generator','Trafo','Dinamo'], 1],
            ['Bunga terbesar di dunia berasal dari Indonesia, yaitu …', ['Anggrek','Rafflesia arnoldii','Melati','Teratai'], 1],
            ['Candi Borobudur terletak di provinsi …', ['Jawa Timur','Jawa Tengah','Jawa Barat','DI Yogyakarta'], 1],
            ['Hewan yang dilindungi dan menjadi ikon Indonesia adalah …', ['Komodo','Kucing','Ayam','Sapi'], 0],
            ['Satelit alami Bumi adalah …', ['Matahari','Bulan','Mars','Venus'], 1],
            ['Zat yang memiliki rumus kimia H2O adalah …', ['Garam','Air','Gula','Udara'], 1],
            ['Bank sentral Indonesia adalah …', ['Bank Mandiri','Bank Indonesia','BNI','BRI'], 1],
            ['Wakil Presiden pertama Indonesia adalah …', ['Moh. Hatta','Sjahrir','Hamengkubuwono','Adam Malik'], 0],
        ];

        $this->isiSoal($a, $soal);
    }

    /* ================= 03. Minat & Bakat — 40 pernyataan ================= */
    private function minat(): void
    {
        $a = Assessment::updateOrCreate(
            ['kode' => 'minat'],
            [
                'nama'          => 'Minat & Bakat',
                'deskripsi'     => 'Preferensi aktivitas dan cara berpikir',
                'jenis'         => 'skala',
                'durasi_menit'  => 15,
                'jumlah_tampil' => 24,
                'acak_soal'     => true,
                'acak_opsi'     => false,     // skala 1–5 tetap urut
                'urutan'        => 3,
                'aktif'         => true,
            ]
        );

        // [pernyataan, dimensi]
        $pernyataan = [
            // Realistik
            ['Saya suka mencari tahu bagaimana sebuah alat atau sistem bekerja.', 'realistik'],
            ['Saya menikmati kegiatan memperbaiki barang yang rusak.', 'realistik'],
            ['Saya lebih suka belajar sambil mempraktikkan langsung.', 'realistik'],
            ['Saya senang bekerja dengan perkakas atau mesin.', 'realistik'],
            ['Saya tertarik merakit atau membongkar perangkat.', 'realistik'],
            ['Saya nyaman bekerja di lapangan daripada di ruangan.', 'realistik'],
            ['Saya suka mengoperasikan alat atau mesin.', 'realistik'],

            // Investigatif
            ['Saya suka menganalisis data untuk menemukan pola.', 'investigatif'],
            ['Saya tertarik melakukan percobaan untuk membuktikan sesuatu.', 'investigatif'],
            ['Saya nyaman memecahkan soal yang rumit.', 'investigatif'],
            ['Saya senang membaca penjelasan ilmiah.', 'investigatif'],
            ['Saya suka mencari penyebab di balik suatu kejadian.', 'investigatif'],
            ['Saya menikmati mempelajari cara kerja teknologi baru.', 'investigatif'],
            ['Saya suka mengamati dan mencatat hasil pengamatan.', 'investigatif'],

            // Artistik
            ['Saya suka menuangkan ide ke dalam gambar atau tulisan.', 'artistik'],
            ['Saya menikmati kegiatan membuat desain atau karya visual.', 'artistik'],
            ['Saya senang tampil di depan orang banyak.', 'artistik'],
            ['Saya tertarik pada musik, seni, atau sastra.', 'artistik'],
            ['Saya suka membuat sesuatu yang belum pernah ada.', 'artistik'],
            ['Saya menikmati kegiatan fotografi atau videografi.', 'artistik'],
            ['Saya suka menghias atau mempercantik tampilan sesuatu.', 'artistik'],

            // Sosial
            ['Saya suka membantu orang lain menyelesaikan masalahnya.', 'sosial'],
            ['Saya senang bekerja dalam tim.', 'sosial'],
            ['Saya menikmati kegiatan mengajar atau membimbing teman.', 'sosial'],
            ['Saya mudah bersimpati pada kesulitan orang lain.', 'sosial'],
            ['Saya suka berdiskusi dan bertukar pendapat.', 'sosial'],
            ['Saya nyaman melayani dan menemani orang lain.', 'sosial'],
            ['Saya senang mengikuti kegiatan sosial di lingkungan.', 'sosial'],

            // Enterprising
            ['Saya tertarik memimpin sebuah kegiatan.', 'enterprise'],
            ['Saya senang meyakinkan orang tentang ide saya.', 'enterprise'],
            ['Saya tertarik membuka usaha sendiri.', 'enterprise'],
            ['Saya nyaman mengambil keputusan dalam situasi mendesak.', 'enterprise'],
            ['Saya suka mengatur dan membagi tugas dalam kelompok.', 'enterprise'],
            ['Saya tertarik pada kegiatan jual beli dan pemasaran.', 'enterprise'],
            ['Saya berani mengambil risiko yang terukur.', 'enterprise'],

            // Konvensional
            ['Saya suka pekerjaan yang tertata dan teratur.', 'konvensional'],
            ['Saya teliti dalam mencatat dan mengarsipkan data.', 'konvensional'],
            ['Saya nyaman mengikuti prosedur yang sudah baku.', 'konvensional'],
            ['Saya senang bekerja dengan angka dan laporan.', 'konvensional'],
            ['Saya suka merapikan berkas dan dokumen.', 'konvensional'],
            ['Saya memperhatikan detail kecil dalam pekerjaan.', 'konvensional'],
            ['Saya nyaman bekerja dengan jadwal dan target yang jelas.', 'konvensional'],
        ];

        foreach ($pernyataan as $i => [$teks, $dimensi]) {
            Question::updateOrCreate(
                ['assessment_id' => $a->id, 'no' => $i + 1],
                ['teks' => $teks, 'opsi' => null, 'jawaban' => null, 'dimensi' => $dimensi]
            );
        }

        // buang sisa soal dari versi sebelumnya
        Question::where('assessment_id', $a->id)
            ->where('no', '>', count($pernyataan))
            ->delete();
    }

    /* ================= Helper ================= */

    /**
     * Simpan soal pilihan ganda.
     * $soal = [[teks, [opsi...], indeks_kunci], ...]
     * Opsi disimpan sudah berlabel A–D (label akan dilabeli ulang saat ditampilkan).
     */
    private function isiSoal(Assessment $a, array $soal): void
    {
        // hapus soal lama di luar jumlah baru (agar tidak ada sisa)
        Question::where('assessment_id', $a->id)->where('no', '>', count($soal))->delete();

        foreach ($soal as $i => [$teks, $opsi, $kunciIdx]) {
            $opsiBerlabel = [];
            foreach ($opsi as $j => $teksOpsi) {
                $opsiBerlabel[] = [chr(65 + $j), $teksOpsi];
            }

            Question::updateOrCreate(
                ['assessment_id' => $a->id, 'no' => $i + 1],
                [
                    'teks'    => $teks,
                    'opsi'    => $opsiBerlabel,
                    'jawaban' => chr(65 + $kunciIdx),
                    'dimensi' => null,
                ]
            );
        }
    }
}
