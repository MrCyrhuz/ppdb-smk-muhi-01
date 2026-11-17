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

    protected function setUp(): void
    {
        parent::setUp();
        $this->siapkanGelombang();
    }

    /* ---------- Tahun ajaran otomatis ---------- */

    public function test_desember_2026_masuk_tahun_ajaran_2027_2028(): void
    {
        // Acuan sekolah: SPMB yang dibuka Des 2026 adalah untuk 2027/2028.
        $des = CarbonImmutable::parse('2026-12-01');
        $this->assertSame('2027/2028', PeriodeSpmb::tahunAjaran($des));
        $this->assertSame('SPMB 2027', PeriodeSpmb::label($des));
    }

    public function test_november_2026_sudah_menuju_2027_2028(): void
    {
        // Hari ini (18 Nov 2026) harus menampilkan 2027/2028, bukan 2025/2026.
        $this->assertSame('2027/2028', PeriodeSpmb::tahunAjaran(CarbonImmutable::parse('2026-11-18')));
        $this->assertSame('SPMB 2027', PeriodeSpmb::label(CarbonImmutable::parse('2026-11-18')));
    }

    public function test_sepanjang_periode_pendaftaran_tahun_sama(): void
    {
        // Des 2026 sampai Apr 2027 semuanya 2027/2028.
        foreach (['2026-12-01', '2027-01-15', '2027-02-28', '2027-04-30'] as $tgl) {
            $this->assertSame('2027/2028', PeriodeSpmb::tahunAjaran(CarbonImmutable::parse($tgl)), $tgl);
        }
    }

    public function test_tahun_naik_satu_setiap_periode_berikutnya(): void
    {
        $this->assertSame('2026/2027', PeriodeSpmb::tahunAjaran(CarbonImmutable::parse('2025-12-10')));
        $this->assertSame('2027/2028', PeriodeSpmb::tahunAjaran(CarbonImmutable::parse('2026-12-10')));
        $this->assertSame('2028/2029', PeriodeSpmb::tahunAjaran(CarbonImmutable::parse('2027-12-10')));
        $this->assertSame('2029/2030', PeriodeSpmb::tahunAjaran(CarbonImmutable::parse('2028-12-10')));
    }

    public function test_rentang_pendaftaran_desember_sampai_april(): void
    {
        $des = CarbonImmutable::parse('2026-12-15');
        $this->assertSame('2026-12-01', PeriodeSpmb::mulai($des)->toDateString());
        $this->assertSame('2027-04-30', PeriodeSpmb::selesai($des)->toDateString());
    }

    /* ---------- Validasi gelombang saat mendaftar ---------- */

    public function test_pendaftaran_ditolak_bila_gelombang_belum_dibuka(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-15 10:00:00'));

        $this->post('/daftar', $this->dataDaftar(['jalur' => 'gelombang3']))
            ->assertSessionHasErrors('jalur');

        $this->assertDatabaseMissing('pendaftars', ['nisn' => '1112223334']);
    }

    public function test_pendaftaran_ditolak_bila_gelombang_sudah_ditutup(): void
    {
        $this->travelTo(CarbonImmutable::parse('2027-04-15 10:00:00'));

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

    private function siapkanGelombang(): void
    {
        foreach ([
            ['gelombang1', '2026-12-01', '2026-12-31'],
            ['gelombang2', '2027-01-01', '2027-02-28'],
            ['gelombang3', '2027-03-01', '2027-04-30'],
        ] as $i => [$kode, $mulai, $selesai]) {
            \App\Models\Gelombang::create([
                'tahun_ajaran' => '2027/2028',
                'kode'         => $kode,
                'nama'         => 'Gelombang ' . ($i + 1),
                'mulai'        => $mulai,
                'selesai'      => $selesai,
                'dibuka'       => true,
                'urutan'       => $i + 1,
            ]);
        }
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
