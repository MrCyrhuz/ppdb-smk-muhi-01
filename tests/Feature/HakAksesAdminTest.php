<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Pengujian hak akses panel admin.
 *
 * Membuktikan bahwa peserta TIDAK dapat membuka /admin — bagian penting
 * karena data pendaftar berisi identitas calon siswa.
 */
class HakAksesAdminTest extends TestCase
{
    use RefreshDatabase;

    private function buatUser(string $role): User
    {
        return User::create([
            'name'     => 'Pengguna ' . $role,
            'email'    => $role . '@test.local',
            'password' => Hash::make('rahasia12345'),
            'role'     => $role,
        ]);
    }

    public function test_tamu_dialihkan_ke_halaman_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_admin_dapat_membuka_panel(): void
    {
        $admin = $this->buatUser(User::ROLE_ADMIN_UTAMA);

        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_peserta_tidak_dapat_membuka_panel_admin(): void
    {
        $peserta = $this->buatUser(User::ROLE_PESERTA);

        $this->actingAs($peserta)
            ->get('/admin')
            ->assertRedirect(route('dashboard'));
    }

    public function test_peserta_tidak_dapat_membuka_menu_spmb(): void
    {
        $peserta = $this->buatUser(User::ROLE_PESERTA);

        foreach (['/panel-spmb', '/panel-spmb/pendaftar', '/panel-spmb/verifikasi', '/panel-spmb/hasil'] as $jalur) {
            $this->actingAs($peserta)
                ->get($jalur)
                ->assertRedirect(route('dashboard'));
        }
    }

    public function test_peserta_tidak_dapat_membuka_menu_admin_lain(): void
    {
        $peserta = $this->buatUser(User::ROLE_PESERTA);

        foreach (['/admin/artikel', '/admin/pengumuman', '/admin/bkk'] as $jalur) {
            $this->actingAs($peserta)
                ->get($jalur)
                ->assertRedirect(route('dashboard'));
        }
    }

    public function test_peran_bawaan_adalah_peserta(): void
    {
        $user = User::create([
            'name'     => 'Pendaftar Baru',
            'email'    => 'baru@test.local',
            'password' => Hash::make('rahasia12345'),
        ]);

        $this->assertSame(User::ROLE_PESERTA, $user->fresh()->role);
        $this->assertFalse($user->canAccessPanel());
    }

    public function test_admin_dan_panitia_dapat_mengakses_panel(): void
    {
        $this->assertTrue($this->buatUser(User::ROLE_ADMIN_UTAMA)->canAccessPanel());
        $this->assertTrue($this->buatUser(User::ROLE_ADMIN_SPMB)->canAccessPanel());
    }
}
