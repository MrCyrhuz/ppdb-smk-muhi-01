<?php

namespace Tests\Feature;

use App\Support\Sekolah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Visi & Misi sesuai Surat Perubahan Visi dan Misi
 * Nomor 266/III.4.AU/F/VII/2026, berlaku Tahun Pelajaran 2026–2027.
 */
class VisiMisiTest extends TestCase
{
    use RefreshDatabase;

    public function test_visi_sesuai_surat_perubahan(): void
    {
        $this->assertSame(
            'Menghasilkan Lulusan SMK yang berakhlak Islami dan Berkualitas serta siap bersaing di Era Globalisasi.',
            Sekolah::visi()
        );
    }

    public function test_misi_berjumlah_empat_dan_berurutan(): void
    {
        $misi = Sekolah::misi();

        $this->assertCount(4, $misi, 'Misi baru berjumlah 4 butir.');

        $this->assertSame('Menanamkan nilai-nilai Keislaman dan Kemuhammadiyahan.', $misi[0]);
        $this->assertSame('Meningkatkan kemampuan Ilmu Pengetahuan dan Teknologi.', $misi[1]);
        $this->assertSame('Mampu beradaptasi dan bersaing di Era Globalisasi yang dinamis.', $misi[2]);
        $this->assertSame('Menghasilkan lulusan yang siap Bekerja, Melanjutkan dan Wirausaha.', $misi[3]);
    }

    public function test_visi_misi_lama_sudah_tidak_dipakai(): void
    {
        $semua = Sekolah::visi() . ' ' . implode(' ', Sekolah::misi());

        foreach ([
            'berwawasan global',
            'berakhlak mulia, kompeten',
            'berjiwa wirausaha',
            'Mengembangkan kurikulum berbasis kebutuhan dunia industri',
        ] as $lama) {
            $this->assertStringNotContainsStringIgnoringCase($lama, $semua, "Frasa lama masih ada: {$lama}");
        }
    }

    public function test_halaman_sejarah_menampilkan_visi_misi_baru(): void
    {
        $html = $this->get('/sejarah')->getContent();

        $this->assertStringContainsString('berakhlak Islami dan Berkualitas', $html);
        $this->assertStringContainsString('Menanamkan nilai-nilai Keislaman dan Kemuhammadiyahan', $html);
        $this->assertStringContainsString('Menghasilkan lulusan yang siap Bekerja, Melanjutkan dan Wirausaha', $html);

        // urutan misi tampil 01..04
        $this->assertStringContainsString('>01<', str_replace(' ', '', $html));
        $this->assertStringContainsString('>04<', str_replace(' ', '', $html));
    }

    public function test_perubahan_visi_misi_masuk_tonggak_sejarah(): void
    {
        $tahun = array_column(Sekolah::sejarah()['tonggak'], 0);

        $this->assertContains('2026', $tahun);
    }
}
