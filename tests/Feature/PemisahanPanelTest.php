<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Memastikan dua panel admin benar-benar terpisah:
 * pintu login berbeda, dan akun tidak bisa menyeberang panel.
 */
class PemisahanPanelTest extends TestCase
{
    use RefreshDatabase;

    private function adminUtama(): User
    {
        return User::create([
            'name' => 'Admin Utama',
            'email' => 'utama@uji.test',
            'password' => bcrypt('rahasia123'),
            'role' => User::ROLE_ADMIN_UTAMA,
        ]);
    }

    private function adminSpmb(): User
    {
        return User::create([
            'name' => 'Admin SPMB',
            'email' => 'spmb@uji.test',
            'password' => bcrypt('rahasia123'),
            'role' => User::ROLE_ADMIN_SPMB,
        ]);
    }

    /* ---------------- Pintu login ---------------- */

    public function test_dua_halaman_login_tersedia_dan_terpisah(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk ke Akun');
        $this->get('/spmb/login')->assertOk()->assertSee('Masuk Panel SPMB');
    }

    public function test_admin_utama_login_lewat_pintu_umum_masuk_panel_utama(): void
    {
        $this->adminUtama();

        $this->post('/login', [
            'email' => 'utama@uji.test',
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_admin_spmb_login_lewat_pintu_spmb_masuk_panel_spmb(): void
    {
        $this->adminSpmb();

        $this->post('/spmb/login', [
            'email' => 'spmb@uji.test',
            'password' => 'rahasia123',
        ])->assertRedirect(route('spmb.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_admin_utama_ditolak_di_pintu_spmb(): void
    {
        $this->adminUtama();

        $this->post('/spmb/login', [
            'email' => 'utama@uji.test',
            'password' => 'rahasia123',
        ])->assertRedirect(route('spmb.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_password_salah_ditolak(): void
    {
        $this->adminUtama();

        $this->post('/login', [
            'email' => 'utama@uji.test',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    /* ---------------- Middleware panel ---------------- */

    public function test_admin_utama_tidak_bisa_membuka_panel_spmb(): void
    {
        $user = $this->adminUtama();

        $this->actingAs($user)
            ->get('/panel-spmb')
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($user)
            ->get('/panel-spmb/pendaftar')
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_spmb_tidak_bisa_membuka_panel_utama(): void
    {
        $user = $this->adminSpmb();

        $this->actingAs($user)
            ->get('/admin')
            ->assertRedirect(route('spmb.dashboard'));

        $this->actingAs($user)
            ->get('/admin/artikel')
            ->assertRedirect(route('spmb.dashboard'));
    }

    public function test_tiap_admin_bisa_membuka_panelnya_sendiri(): void
    {
        $this->actingAs($this->adminUtama())->get('/admin')->assertOk();
        $this->actingAs($this->adminSpmb())->get('/panel-spmb')->assertOk();
    }

    public function test_tamu_diarahkan_ke_pintu_yang_benar(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/panel-spmb')->assertRedirect(route('spmb.login'));
    }

    public function test_peserta_diarahkan_keluar_dari_kedua_panel(): void
    {
        $peserta = User::create([
            'name' => 'Peserta',
            'email' => 'peserta@uji.test',
            'password' => bcrypt('rahasia123'),
            'role' => User::ROLE_PESERTA,
        ]);

        // Peserta tidak punya panel admin: ia dikembalikan, bukan diberi 403,
        // agar tidak terasa seperti kesalahan sistem.
        foreach (['/admin', '/panel-spmb'] as $jalur) {
            $this->actingAs($peserta)
                ->get($jalur)
                ->assertRedirect(route('dashboard'));
        }
    }

    /* ---------------- Helper peran ---------------- */

    public function test_helper_peran_menentukan_panel_dengan_benar(): void
    {
        $utama = $this->adminUtama();
        $spmb = $this->adminSpmb();

        $this->assertTrue($utama->canAccessPanelUtama());
        $this->assertFalse($utama->canAccessPanelSpmb());
        $this->assertSame('admin.dashboard', $utama->panelHome());

        $this->assertTrue($spmb->canAccessPanelSpmb());
        $this->assertFalse($spmb->canAccessPanelUtama());
        $this->assertSame('spmb.dashboard', $spmb->panelHome());
    }
}
