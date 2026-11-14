<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    /**
     * 11 guru & tenaga kependidikan
     * Kepala Sekolah ditampilkan di urutan pertama.
     */
    public static function teachers(): array
    {
        return [
            [
                'name'    => 'Ima Dyah Sukmawati, S.Pd.',
                'role'    => 'Pemimpin sekolah',
                'subject' => null,
                'photo'   => 'guru/p01.jpg',
                'badge'   => 'Kepala Sekolah',
            ],
            [
                'name'    => 'Fajar Saputra, S.Kom',
                'role'    => 'Teknisi, Guru',
                'subject' => 'Produktif TJKT',
                'photo'   => 'guru/p02.jpg',
            ],
            [
                'name'    => 'Fakhirah Rizki, S.Pd',
                'role'    => 'Guru',
                'subject' => 'Matematika',
                'photo'   => 'guru/p03.jpg',
            ],
            [
                'name'    => 'Siti Hidayatur R, S.Pd.',
                'role'    => 'Guru, Wali Kelas XI MPLB',
                'subject' => 'Bahasa Indonesia',
                'photo'   => 'guru/p04.jpg',
            ],
            [
                'name'    => 'Muhsinin',
                'role'    => 'Operator, Guru',
                'subject' => 'PJOK',
                'photo'   => 'guru/p05.jpg',
            ],
            [
                'name'    => 'Nurlaela, M.Pd',
                'role'    => 'Wakasek Kurikulum, Pembina Siswa, Guru',
                'subject' => 'Pendidikan Pancasila, Sejarah',
                'photo'   => 'guru/p06.jpg',
            ],
            [
                'name'    => 'Riska Serfiana, S.Kom',
                'role'    => 'Guru, Wali Kelas XI TJKT, Kaprog TJKT',
                'subject' => 'Produktif TJKT',
                'photo'   => 'guru/p07.jpg',
            ],
            [
                'name'    => 'Sarsito Priyadi, M.Pd.',
                'role'    => 'Guru',
                'subject' => 'Produktif MPLB',
                'photo'   => 'guru/p08.jpg',
            ],
            [
                'name'    => 'Siti Kholisoh',
                'role'    => 'Bendahara',
                'subject' => 'Produktif MPLB',
                'photo'   => 'guru/p09.jpg',
            ],
            [
                'name'    => 'Ubaidillah, S.Ag',
                'role'    => 'Guru',
                'subject' => 'Bahasa Arab',
                'photo'   => 'guru/p10.jpg',
            ],
            [
                'name'    => 'Uten Futhaenah, S.Pd.I',
                'role'    => 'Guru, Wali Kelas XII TJKT',
                'subject' => 'Bahasa Inggris',
                'photo'   => 'guru/p11.jpg',
            ],
            [
                'name'    => 'Fatiha Khoirunisa, S.T',
                'role'    => 'Guru, Wali Kelas X MPLB & TJKT',
                'subject' => 'Produktif TJKT',
                'photo'   => 'guru/p12.jpg',
            ],
            [
                'name'    => 'Dina Septi Riyanti',
                'role'    => 'Staf Tata Usaha',
                'subject' => null,
                'photo'   => 'guru/p13.jpg',
            ],
            [
                'name'    => 'Zahida Munifah I, S.Ag',
                'role'    => 'Guru',
                'subject' => 'Tahfidz, Public Speaking',
                'photo'   => 'guru/p14.jpg',
            ],
            [
                'name'    => 'Hanny Herlambang P, S.Pd',
                'role'    => 'Guru, Wali Kelas XII MPLB, Kaprog MPLB',
                'subject' => 'Produktif MPLB',
                'photo'   => 'guru/p15.jpg',
            ],
        ];
    }

    /**
     * 3 asesmen sesuai desain
     */
    public static function assessments(): array
    {
        return [
            [
                'no'       => '01',
                'name'     => 'Tes CBT',
                'desc'     => 'Ukur kemampuan akademikmu.',
                'meta'     => '40 soal • 60 menit',
                'subject'  => 'Kemampuan dasar akademik',
                'route'    => 'asesmen.cbt',
                'state'    => 'done',
            ],
            [
                'no'       => '02',
                'name'     => 'Pengetahuan umum',
                'desc'     => 'Perluas wawasan dan cara berpikir.',
                'meta'     => '30 soal • 30 menit',
                'subject'  => 'Wawasan, logika, dan kebangsaan',
                'route'    => 'asesmen.umum',
                'state'    => 'idle',
            ],
            [
                'no'       => '03',
                'name'     => 'Minat & bakat',
                'desc'     => 'Temukan bidang yang paling sesuai.',
                'meta'     => '24 pernyataan • ±15 menit',
                'subject'  => 'Preferensi aktivitas dan cara berpikir',
                'route'    => 'asesmen.minat',
                'state'    => 'idle',
            ],
        ];
    }

    /**
     * 3 poster resmi sekolah
     */
    public static function posters(): array
    {
        return [
            [
                'no'    => '01',
                'title' => 'Penerimaan & program keahlian',
                'image' => 'poster/poster-1.jpg',
                'theme' => 'poster--a',
            ],
            [
                'no'    => '02',
                'title' => 'Fasilitas, kegiatan & persyaratan',
                'image' => 'poster/poster-2.jpg',
                'theme' => 'poster--b',
            ],
            [
                'no'    => '03',
                'title' => 'Promo pendaftaran gelombang 1',
                'image' => 'poster/poster-3.jpg',
                'theme' => 'poster--c',
            ],
        ];
    }

    public function index()
    {
        return view('home', [
            'teachers'    => self::teachers(),
            'assessments' => self::assessments(),
            'posters'     => self::posters(),
        ]);
    }

    public function program()
    {
        return view('program', [
            'teachers' => self::teachers(),
        ]);
    }

    public function alur()
    {
        return view('alur');
    }

    public function bantuan()
    {
        return view('bantuan');
    }

    public function informasi()
    {
        return redirect()->route('program');
    }

    public function pengumuman()
    {
        return view('pengumuman');
    }

    public function kontak()
    {
        return view('bantuan');
    }
}
