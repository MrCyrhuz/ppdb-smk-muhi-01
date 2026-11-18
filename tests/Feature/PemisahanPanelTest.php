<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Satu pintu login, panel tetap terpisah.
 *
 * Semua akun masuk lewat /login, lalu diarahkan ke panel sesuai peran:
 *   admin_utama -> /admin
 *   admin_spmb  -> /panel-spmb
 *   peserta     -> /dashboard
 *
 * Meski halaman loginnya sama, PEMISAHAN PANEL tetap berlaku: admin SPMB
 * tidak bisa membuka /admin, dan sebaliknya.
 */
class PemisahanPanelTest extends TestCase
{
    use RefreshDatabase;

    private function adminUtama(): User
    {
        return User::create([
            'name'     => 'Admin Utama',
            'email'    => 'utama@uji.test',
            'password' => bcrypt('rahasia123'),
            'role'     => User::ROLE_ADMIN_UTAMA,
        ]);
    }

    private function adminSpmb(): User
    {
        return User::create([
            'name'     => 'Panitia SPMB',
            'email'    => 'spmb@uji.test',
            'password' => bcrypt('rahasia123'),
            'role'     => User::ROLE_ADMIN_SPMB,
        ]);
    }

    private function peserta(): User
    {
        return User::create([
            'name'     => 'Peserta',
            'email'    => 'peserta@uji.test',
            'password' => bcrypt('rahasia123'),
            'role'     => User::ROLE_PESERTA,
        ]);
    }

    /* ---------- Satu halaman login ---------- */

    public function test_hanya_ada_satu_halaman_login(): void
    {
        $this->get('/login')->assertOk();

        // Halaman login khusus panitia sudah tidak ada; alamatnya dialihkan.
        $this->get('/spmb/login')->assertStatus(301)->assertRedirect('/login');
    }

    public function test_halaman_login_tidak_menampilkan_pintu_panel_spmb(): void
    {
        $html = $this->get('/login')->getContent();

        // Tidak ada lagi ajakan / tautan masuk panel SPMB.
        $this->assertStringNotContainsString('Masuk Panel SPMB', $html);
        $this->assertStringNotContainsString('Masuk panel SPMB', $html);
        $this->assertStringNotContainsString('Khusus Panitia SPMB', $html);

        // Yang ada hanya formulir login biasa.
        $this->assertStringContainsString('Masuk ke Akun', $html);
    }

    /* ---------- Login mengarahkan sesuai peran ---------- */

    public function test_admin_utama_masuk_ke_panel_utama(): void
    {
        $this->adminUtama();

        $this->post('/login', [
            'email' => 'utama@uji.test', 'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_admin_spmb_masuk_ke_panel_spmb(): void
    {
        $this->adminSpmb();

        $this->post('/login', [
            'email' => 'spmb@uji.test', 'password' => 'rahasia123',
        ])->assertRedirect(route('spmb.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_peserta_masuk_ke_dashboard_peserta(): void
    {
        $this->peserta();

        $this->post('/login', [
            'email' => 'peserta@uji.test', 'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_password_salah_ditolak(): void
    {
        $this->adminUtama();

        $this->post('/login', [
            'email' => 'utama@uji.test', 'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    /* ---------- Pemisahan panel tetap berlaku ---------- */

    public function test_admin_spmb_tidak_dapat_membuka_panel_utama(): void
    {
        $admin = $this->adminSpmb();   // buat sekali

        $this->actingAs($admin)
            ->get('/admin')
            ->assertRedirect(route('spmb.dashboard'));

        $this->actingAs($admin)
            ->get('/admin/artikel')
            ->assertRedirect(route('spmb.dashboard'));
    }

    public function test_admin_utama_tidak_dapat_membuka_panel_spmb(): void
    {
        $this->actingAs($this->adminUtama())
            ->get('/panel-spmb')
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_masing_masing_dapat_membuka_panelnya_sendiri(): void
    {
        $this->actingAs($this->adminUtama())->get('/admin')->assertOk();
        $this->actingAs($this->adminSpmb())->get('/panel-spmb')->assertOk();
    }

    /* ---------- Tamu ---------- */

    public function test_tamu_diarahkan_ke_login_dari_kedua_panel(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/panel-spmb')->assertRedirect(route('login'));
    }
}
