<?php

namespace Tests\Feature;

use App\Models\Pendaftar;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pengujian alur pendaftaran peserta.
 *
 * Membuktikan data benar-benar tersimpan ke database (bukan hanya
 * menampilkan pesan sukses), nomor pendaftaran terbentuk, akun peserta
 * dibuat, dan duplikat ditolak.
 */
class PendaftaranTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Pendaftaran hanya menerima gelombang yang sedang dibuka.
     * Tes ini mengunci waktu ke Gelombang 1 (Desember 2026) agar hasilnya
     * tidak bergantung pada tanggal saat tes dijalankan.
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(CarbonImmutable::parse('2026-12-15 10:00:00'));

        // Pendaftaran mensyaratkan gelombang yang sedang dibuka.
        \App\Models\Gelombang::create([
            'tahun_ajaran' => '2027/2028',
            'kode'         => 'gelombang1',
            'nama'         => 'Gelombang 1',
            'mulai'        => '2026-12-01',
            'selesai'      => '2026-12-31',
            'dibuka'       => true,
            'urutan'       => 1,
        ]);
    }

    /**
     * Data formulir pendaftaran.
     * Nilai jurusan & jalur mengikuti opsi pada resources/views/daftar.blade.php.
     */
    private function dataPendaftaran(array $ganti = []): array
    {
        return array_merge([
            'nama'          => 'Nadia Putri',
            'nisn'          => '0051234567',
            'jenis_kelamin' => 'P',
            'alamat'        => 'Jl. Uji No. 1, Bekasi',
            'sekolah_asal'  => 'SMP Negeri 1 Bekasi',
            'email'         => 'nadia@test.local',
            'telepon'       => '081234567890',
            'jurusan'       => 'tjkt',
            'jalur'         => 'gelombang1',
            'password'              => 'rahasia12345',
            'password_confirmation' => 'rahasia12345',
        ], $ganti);
    }

    public function test_pendaftaran_tersimpan_ke_database(): void
    {
        $this->post('/daftar', $this->dataPendaftaran());

        $this->assertDatabaseHas('pendaftars', [
            'nama' => 'Nadia Putri',
            'nisn' => '0051234567',
        ]);
    }

    public function test_nomor_pendaftaran_terbentuk_otomatis(): void
    {
        $this->post('/daftar', $this->dataPendaftaran());

        $p = Pendaftar::first();
        $this->assertNotNull($p);
        $this->assertStringStartsWith('SPMB-', $p->nomor);
    }

    public function test_akun_peserta_dibuat_dengan_peran_peserta(): void
    {
        $this->post('/daftar', $this->dataPendaftaran());

        $user = User::where('email', 'nadia@test.local')->first();

        $this->assertNotNull($user);
        $this->assertSame(User::ROLE_PESERTA, $user->role);
        $this->assertFalse($user->canAccessPanel());
    }

    public function test_peserta_dapat_login_setelah_daftar(): void
    {
        $this->post('/daftar', $this->dataPendaftaran());

        $this->post('/login', [
            'email'    => 'nadia@test.local',
            'password' => 'rahasia12345',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_nisn_duplikat_ditolak(): void
    {
        $this->post('/daftar', $this->dataPendaftaran());
        $jumlahAwal = Pendaftar::count();

        $this->post('/daftar', $this->dataPendaftaran([
            'email' => 'lain@test.local',
        ]));

        $this->assertSame($jumlahAwal, Pendaftar::count());
    }

    public function test_kata_sandi_wajib_dan_harus_cocok(): void
    {
        $this->post('/daftar', $this->dataPendaftaran([
            'password'              => 'rahasia12345',
            'password_confirmation' => 'berbeda99999',
        ]))->assertSessionHasErrors('password');

        $this->assertDatabaseCount('pendaftars', 0);
    }

    public function test_data_tidak_tersimpan_bila_validasi_gagal(): void
    {
        $this->post('/daftar', ['nama' => ''])->assertSessionHasErrors();

        $this->assertDatabaseCount('pendaftars', 0);
    }

    public function test_peserta_melihat_nomor_pendaftaran_di_halaman_sukses(): void
    {
        $this->post('/daftar', $this->dataPendaftaran());

        $p = Pendaftar::first();

        $this->get('/daftar/sukses/' . $p->nomor)
            ->assertOk()
            ->assertSee($p->nomor);
    }
}
