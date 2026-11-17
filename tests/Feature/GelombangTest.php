<?php

namespace Tests\Feature;

use App\Models\Gelombang;
use App\Models\User;
use App\Support\PeriodeSpmb;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Gelombang SPMB dikelola panitia lewat panel: tambah, edit, buka/tutup,
 * salin ke periode berikutnya. Status dihitung dari tanggal.
 */
class GelombangTest extends TestCase
{
    use RefreshDatabase;

    private function adminSpmb(): User
    {
        return User::create([
            'name'     => 'Panitia SPMB',
            'email'    => 'spmb@uji.test',
            'password' => bcrypt('rahasia123'),
            'role'     => User::ROLE_ADMIN_SPMB,
        ]);
    }

    private function adminUtama(): User
    {
        return User::create([
            'name'     => 'Admin Utama',
            'email'    => 'utama@uji.test',
            'password' => bcrypt('rahasia123'),
            'role'     => User::ROLE_ADMIN_UTAMA,
        ]);
    }

    private function buatGelombang(array $timpa = []): Gelombang
    {
        return Gelombang::create(array_merge([
            'tahun_ajaran' => '2027/2028',
            'kode'         => 'gelombang1',
            'nama'         => 'Gelombang 1',
            'sub'          => 'Desember',
            'benefit'      => 'Diskon 10%',
            'mulai'        => '2026-12-01',
            'selesai'      => '2026-12-31',
            'dibuka'       => true,
            'urutan'       => 1,
        ], $timpa));
    }

    /* ---------- Rumus tahun ajaran ---------- */

    public function test_periode_berjalan_adalah_2027_2028(): void
    {
        // Des 2026 - Apr 2027 -> murid masuk Juli 2027 -> 2027/2028
        $this->assertSame('2027/2028', PeriodeSpmb::tahunAjaran(CarbonImmutable::parse('2026-11-18')));
        $this->assertSame('2027/2028', PeriodeSpmb::tahunAjaran(CarbonImmutable::parse('2026-12-15')));
        $this->assertSame('2027/2028', PeriodeSpmb::tahunAjaran(CarbonImmutable::parse('2027-04-20')));
    }

    /* ---------- Status dari tanggal ---------- */

    public function test_status_dihitung_dari_tanggal(): void
    {
        $g = $this->buatGelombang();

        $this->assertSame('belum', $g->status(CarbonImmutable::parse('2026-11-20')));
        $this->assertSame('dibuka', $g->status(CarbonImmutable::parse('2026-12-01')));
        $this->assertSame('dibuka', $g->status(CarbonImmutable::parse('2026-12-31')));
        $this->assertSame('ditutup', $g->status(CarbonImmutable::parse('2027-01-05')));
    }

    public function test_gelombang_yang_dinonaktifkan_selalu_ditutup(): void
    {
        $g = $this->buatGelombang(['dibuka' => false]);

        // Meski tanggalnya sedang berjalan, statusnya tetap ditutup.
        $this->assertSame('ditutup', $g->status(CarbonImmutable::parse('2026-12-15')));
        $this->assertFalse($g->sedangDibuka(CarbonImmutable::parse('2026-12-15')));
    }

    /* ---------- Hak akses ---------- */

    public function test_panitia_spmb_dapat_membuka_halaman_gelombang(): void
    {
        $this->actingAs($this->adminSpmb())
            ->get('/panel-spmb/gelombang')
            ->assertOk();
    }

    public function test_admin_utama_tidak_dapat_mengelola_gelombang(): void
    {
        // Dikembalikan ke panelnya sendiri.
        $this->actingAs($this->adminUtama())
            ->get('/panel-spmb/gelombang')
            ->assertRedirect('/admin');
    }

    /* ---------- CRUD ---------- */

    public function test_panitia_dapat_menambah_gelombang(): void
    {
        $this->actingAs($this->adminSpmb())
            ->post('/panel-spmb/gelombang', [
                'tahun_ajaran' => '2027/2028',
                'kode'         => 'gelombang1',
                'nama'         => 'Gelombang 1',
                'sub'          => 'Desember',
                'benefit'      => 'Diskon 10%',
                'mulai'        => '2026-12-01',
                'selesai'      => '2026-12-31',
                'urutan'       => 1,
                'dibuka'       => 1,
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('gelombangs', [
            'tahun_ajaran' => '2027/2028',
            'kode'         => 'gelombang1',
        ]);
    }

    public function test_panitia_dapat_mengubah_tanggal(): void
    {
        $g = $this->buatGelombang();

        $this->actingAs($this->adminSpmb())
            ->put("/panel-spmb/gelombang/{$g->id}", [
                'tahun_ajaran' => '2027/2028',
                'kode'         => 'gelombang1',
                'nama'         => 'Gelombang 1 (diperpanjang)',
                'mulai'        => '2026-11-15',
                'selesai'      => '2027-01-15',
                'urutan'       => 1,
                'dibuka'       => 1,
            ])
            ->assertSessionHasNoErrors();

        $g->refresh();
        $this->assertSame('2026-11-15', $g->mulai->toDateString());
        $this->assertSame('2027-01-15', $g->selesai->toDateString());
    }

    public function test_tanggal_selesai_sebelum_mulai_ditolak(): void
    {
        $this->actingAs($this->adminSpmb())
            ->post('/panel-spmb/gelombang', [
                'tahun_ajaran' => '2027/2028',
                'kode'         => 'gelombang1',
                'nama'         => 'Salah tanggal',
                'mulai'        => '2026-12-31',
                'selesai'      => '2026-12-01',
                'urutan'       => 1,
            ])
            ->assertSessionHasErrors('selesai');
    }

    public function test_kode_ganda_pada_periode_sama_ditolak(): void
    {
        $this->buatGelombang();

        $this->actingAs($this->adminSpmb())
            ->post('/panel-spmb/gelombang', [
                'tahun_ajaran' => '2027/2028',
                'kode'         => 'gelombang1',   // sudah ada
                'nama'         => 'Duplikat',
                'mulai'        => '2026-12-01',
                'selesai'      => '2026-12-31',
                'urutan'       => 2,
            ])
            ->assertSessionHasErrors('kode');
    }

    public function test_panitia_dapat_menutup_dan_membuka_gelombang(): void
    {
        $g = $this->buatGelombang();
        $admin = $this->adminSpmb();   // buat sekali, jangan duplikat

        $this->actingAs($admin)->post("/panel-spmb/gelombang/{$g->id}/aktif");
        $this->assertFalse($g->refresh()->dibuka);

        $this->actingAs($admin)->post("/panel-spmb/gelombang/{$g->id}/aktif");
        $this->assertTrue($g->refresh()->dibuka);
    }

    public function test_gelombang_yang_sudah_dipakai_tidak_bisa_dihapus(): void
    {
        $g = $this->buatGelombang();

        \App\Models\Pendaftar::create([
            'user_id'           => null,
            'nomor'             => 'SPMB-2027-0001',
            'nomor_pendaftaran' => 'SPMB-2027-0001',
            'nama'              => 'Peserta',
            'nisn'              => '1234567890',
            'jenis_kelamin'     => 'L',
            'tempat_lahir'      => 'Bekasi',
            'tanggal_lahir'     => '2010-01-01',
            'alamat'            => 'Jl. Uji',
            'sekolah_asal'      => 'SMP Uji',
            'email'             => 'peserta@uji.test',
            'telepon'           => '081234567890',
            'tahun_ajaran'      => '2027/2028',
            'jurusan'           => 'tjkt',
            'jalur'             => 'gelombang1',
            'status'            => 'menunggu',
        ]);

        $this->actingAs($this->adminSpmb())
            ->delete("/panel-spmb/gelombang/{$g->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('gelombangs', ['id' => $g->id]);
    }

    /* ---------- Salin ke periode berikutnya ---------- */

    public function test_salin_gelombang_ke_periode_berikutnya_dengan_geser_tahun(): void
    {
        $this->buatGelombang();

        $this->actingAs($this->adminSpmb())
            ->post('/panel-spmb/gelombang/salin', [
                'dari' => '2027/2028',
                'ke'   => '2028/2029',
            ])
            ->assertSessionHasNoErrors();

        $baru = Gelombang::where('tahun_ajaran', '2028/2029')->first();
        $this->assertNotNull($baru);
        $this->assertSame('gelombang1', $baru->kode);
        // 01 Des 2026 + 1 tahun = 01 Des 2027
        $this->assertSame('2027-12-01', $baru->mulai->toDateString());
        // Disalin dalam keadaan tertutup.
        $this->assertFalse($baru->dibuka);
    }

    /* ---------- Dampak ke peserta ---------- */

    public function test_pendaftaran_tertutup_bila_tidak_ada_gelombang_aktif(): void
    {
        // Gelombang ada tapi tanggalnya belum tiba.
        $this->buatGelombang();
        $this->travelTo(CarbonImmutable::parse('2026-11-20 10:00:00'));

        $this->post('/daftar', [
            'nama' => 'Calon', 'nisn' => '1112223334', 'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Uji', 'sekolah_asal' => 'SMP Uji',
            'email' => 'calon@uji.test', 'telepon' => '081200003333',
            'password' => 'RahasiaUji12345', 'password_confirmation' => 'RahasiaUji12345',
            'jurusan' => 'tjkt', 'jalur' => 'gelombang1',
        ])->assertSessionHasErrors('jalur');
    }

    public function test_pendaftaran_diterima_saat_gelombang_dibuka(): void
    {
        $this->buatGelombang();
        $this->travelTo(CarbonImmutable::parse('2026-12-15 10:00:00'));

        $this->post('/daftar', [
            'nama' => 'Calon', 'nisn' => '1112223334', 'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Uji', 'sekolah_asal' => 'SMP Uji',
            'email' => 'calon@uji.test', 'telepon' => '081200003333',
            'password' => 'RahasiaUji12345', 'password_confirmation' => 'RahasiaUji12345',
            'jurusan' => 'tjkt', 'jalur' => 'gelombang1',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('pendaftars', ['nisn' => '1112223334', 'jalur' => 'gelombang1']);
    }

    public function test_halaman_spmb_menampilkan_gelombang_dari_database(): void
    {
        $this->buatGelombang();
        $this->travelTo(CarbonImmutable::parse('2026-12-15 10:00:00'));

        $html = $this->get('/spmb')->getContent();

        $this->assertStringContainsString('Gelombang 1', $html);
        $this->assertStringContainsString('Sedang dibuka', $html);
        $this->assertStringContainsString('Diskon 10%', $html);
    }
}
