<?php

namespace Tests\Feature;

use App\Support\Gelombang;
use App\Support\PeriodeSpmb;
use App\Support\Sekolah;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tahun ajaran SPMB dihitung otomatis dari kalender, dan tiga gelombang
 * punya jadwal Desember–April dengan status buka/tutup.
 */
class PeriodeSpmbTest extends TestCase
{
    use RefreshDatabase;

    /* ---------- Tahun ajaran otomatis ---------- */

    public function test_desember_mulai_tahun_ajaran_baru(): void
    {
        // Des 2026 = AWAL tahun ajaran 2026/2027, tampil sebagai "SPMB 2026".
        // Inilah yang diminta: SPMB yang berjalan Des 2026–Apr 2027 adalah
        // penerimaan untuk tahun ajaran 2026/2027.
        $this->assertSame('2026/2027', PeriodeSpmb::tahunAjaran(CarbonImmutable::parse('2026-12-01')));
        $this->assertSame('SPMB 2026', 'SPMB ' . PeriodeSpmb::tahunPendek(CarbonImmutable::parse('2026-12-01')));
    }

    public function test_november_masih_tahun_ajaran_sebelumnya(): void
    {
        // 30 Nov 2026 -> masih tahun ajaran 2025/2026 (periode sebelumnya)
        $this->assertSame('2025/2026', PeriodeSpmb::tahunAjaran(CarbonImmutable::parse('2026-11-30')));
    }

    public function test_tahun_berganti_otomatis_setahun_kemudian(): void
    {
        // Des 2027 -> 2027/2028, tampil "SPMB 2027" — naik satu tahun sendiri.
        $this->assertSame('2027/2028', PeriodeSpmb::tahunAjaran(CarbonImmutable::parse('2027-12-01')));
        $this->assertSame(
            'SPMB 2027',
            'SPMB ' . PeriodeSpmb::tahunPendek(CarbonImmutable::parse('2027-12-01'))
        );
    }

    public function test_tiga_periode_berurutan_naik_satu_tahun(): void
    {
        $this->assertSame('2025/2026', PeriodeSpmb::tahunAjaran(CarbonImmutable::parse('2025-12-10')));
        $this->assertSame('2026/2027', PeriodeSpmb::tahunAjaran(CarbonImmutable::parse('2026-12-10')));
        $this->assertSame('2027/2028', PeriodeSpmb::tahunAjaran(CarbonImmutable::parse('2027-12-10')));
    }

    public function test_januari_sampai_april_masih_periode_sama(): void
    {
        // Jan–Apr 2027 masih dalam tahun ajaran 2026/2027 yang mulai Des 2026.
        foreach (['2027-01-15', '2027-03-10', '2027-04-30'] as $tgl) {
            $this->assertSame('2026/2027', PeriodeSpmb::tahunAjaran(CarbonImmutable::parse($tgl)), $tgl);
        }
    }

    /* ---------- Jadwal gelombang ---------- */

    public function test_jadwal_gelombang_mengikuti_pola_desember_sampai_april(): void
    {
        $acuan = CarbonImmutable::parse('2026-12-15');

        $this->assertSame('2026-12-01', Gelombang::mulai('gelombang1', $acuan)->toDateString());
        $this->assertSame('2026-12-31', Gelombang::selesai('gelombang1', $acuan)->toDateString());

        $this->assertSame('2027-01-01', Gelombang::mulai('gelombang2', $acuan)->toDateString());
        $this->assertSame('2027-02-28', Gelombang::selesai('gelombang2', $acuan)->toDateString());

        $this->assertSame('2027-03-01', Gelombang::mulai('gelombang3', $acuan)->toDateString());
        $this->assertSame('2027-04-30', Gelombang::selesai('gelombang3', $acuan)->toDateString());
    }

    public function test_status_gelombang_benar_pada_tiap_bulan(): void
    {
        $des = CarbonImmutable::parse('2026-12-15');
        $this->assertSame('dibuka', Gelombang::status('gelombang1', $des));
        $this->assertSame('belum', Gelombang::status('gelombang2', $des));
        $this->assertSame('belum', Gelombang::status('gelombang3', $des));

        $feb = CarbonImmutable::parse('2027-02-10');
        $this->assertSame('ditutup', Gelombang::status('gelombang1', $feb));
        $this->assertSame('dibuka', Gelombang::status('gelombang2', $feb));

        $apr = CarbonImmutable::parse('2027-04-15');
        $this->assertSame('dibuka', Gelombang::status('gelombang3', $apr));

        // Mei: semua sudah tutup
        $mei = CarbonImmutable::parse('2027-05-10');
        foreach (['gelombang1', 'gelombang2', 'gelombang3'] as $k) {
            $this->assertSame('ditutup', Gelombang::status($k, $mei), $k);
        }
        $this->assertNull(Gelombang::yangDibuka($mei));
    }

    /* ---------- Validasi server saat mendaftar ---------- */

    public function test_pendaftaran_ditolak_bila_gelombang_belum_dibuka(): void
    {
        // Bekukan waktu ke Desember 2026: gelombang 1 dibuka, gelombang 3 belum.
        $this->travelTo(CarbonImmutable::parse('2026-12-15 10:00:00'));

        $this->post('/daftar', $this->dataDaftar(['jalur' => 'gelombang3']))
            ->assertSessionHasErrors('jalur');

        $this->assertDatabaseMissing('pendaftars', ['nisn' => '1112223334']);
    }

    public function test_pendaftaran_ditolak_bila_gelombang_sudah_ditutup(): void
    {
        $this->travelTo(CarbonImmutable::parse('2027-04-15 10:00:00'));

        // Gelombang 1 sudah tutup pada April.
        $this->post('/daftar', $this->dataDaftar(['jalur' => 'gelombang1']))
            ->assertSessionHasErrors('jalur');
    }

    public function test_pendaftaran_diterima_pada_gelombang_yang_dibuka(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-15 10:00:00'));

        $this->post('/daftar', $this->dataDaftar(['jalur' => 'gelombang1']))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('pendaftars', ['nisn' => '1112223334', 'jalur' => 'gelombang1']);
    }

    /* ---------- Tampilan ---------- */

    public function test_halaman_spmb_menampilkan_tiga_gelombang(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-15 10:00:00'));

        $html = $this->get('/spmb')->getContent();

        $this->assertStringContainsString('Gelombang 1', $html);
        $this->assertStringContainsString('Gelombang 2', $html);
        $this->assertStringContainsString('Gelombang 3', $html);
        $this->assertStringContainsString('Sedang dibuka', $html);
        $this->assertStringContainsString('Belum dibuka', $html);
    }

    public function test_label_tahun_muncul_di_halaman(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-15 10:00:00'));

        $html = $this->get('/spmb')->getContent();
        $this->assertStringContainsString('SPMB 2026', $html);
        $this->assertStringContainsString('2026/2027', $html);
    }

    public function test_form_daftar_mengunci_gelombang_yang_tidak_aktif(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-15 10:00:00'));

        $html = $this->get('/daftar')->getContent();

        // Gelombang 2 dan 3 tampil dengan atribut disabled.
        $this->assertStringContainsString('disabled', $html);
        $this->assertStringContainsString('belum dibuka', $html);
    }

    private function dataDaftar(array $timpa = []): array
    {
        return array_merge([
            'nama'          => 'Calon Murid',
            'nisn'          => '1112223334',
            'jenis_kelamin' => 'L',
            'alamat'        => 'Jl. Uji No. 1',
            'sekolah_asal'  => 'SMP Uji',
            'email'         => 'calon@uji.test',
            'telepon'       => '081200003333',
            'password'      => 'RahasiaUji12345',
            'password_confirmation' => 'RahasiaUji12345',
            'jurusan'       => 'tjkt',
            'jalur'         => 'gelombang1',
        ], $timpa);
    }
}
