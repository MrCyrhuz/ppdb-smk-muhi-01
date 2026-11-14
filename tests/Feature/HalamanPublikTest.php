<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Article;
use App\Models\JobVacancy;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Pengujian halaman publik (situs sekolah).
 * Membuktikan setiap halaman dapat diakses tanpa login dan berisi elemen wajib.
 */
class HalamanPublikTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_dapat_diakses(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('SMK Muhammadiyah 01');
    }

    public function test_halaman_sejarah_dapat_diakses(): void
    {
        $this->get('/sejarah')->assertOk();
    }

    public function test_halaman_guru_menampilkan_kartu_pendidik(): void
    {
        $this->get('/guru')
            ->assertOk()
            ->assertSee('guru-card', false);
    }

    public function test_halaman_artikel_dapat_diakses(): void
    {
        $this->get('/artikel')->assertOk();
    }

    public function test_halaman_pengumuman_dapat_diakses(): void
    {
        $this->get('/pengumuman')->assertOk();
    }

    public function test_halaman_bkk_menampilkan_lowongan_aktif(): void
    {
        JobVacancy::create([
            'title'        => 'Operator Produksi',
            'company'      => 'PT Uji Coba',
            'slug'         => 'operator-produksi',
            'job_type'     => 'Penuh waktu',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->get('/bkk')
            ->assertOk()
            ->assertSee('Operator Produksi');
    }

    public function test_lowongan_yang_belum_terbit_tidak_tampil(): void
    {
        JobVacancy::create([
            'title'        => 'Lowongan Rahasia',
            'company'      => 'PT Uji',
            'slug'         => 'lowongan-rahasia',
            'job_type'     => 'Magang',
            'is_published' => false,
        ]);

        $this->get('/bkk')->assertDontSee('Lowongan Rahasia');
    }

    public function test_detail_lowongan_dapat_dibuka(): void
    {
        JobVacancy::create([
            'title'        => 'Teknisi Jaringan',
            'company'      => 'PT Telkom',
            'slug'         => 'teknisi-jaringan',
            'job_type'     => 'Kontrak',
            'location'     => 'Bekasi',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->get('/bkk/teknisi-jaringan')
            ->assertOk()
            ->assertSee('Teknisi Jaringan');
    }

    public function test_halaman_informasi_tidak_lagi_memuat_bagian_unduhan_mati(): void
    {
        $this->get('/informasi')
            ->assertOk()
            ->assertDontSee('Unduhan resmi');
    }

    public function test_halaman_ppdb_dan_bantuan_dapat_diakses(): void
    {
        $this->get('/ppdb')->assertOk();
        $this->get('/ppdb/bantuan')->assertOk();
        $this->get('/ppdb/alur-pendaftaran')->assertOk();
    }

    public function test_formulir_pendaftaran_dapat_dibuka(): void
    {
        $this->get('/daftar')
            ->assertOk()
            ->assertSee('name="nisn"', false)
            ->assertSee('name="password"', false);
    }
}
