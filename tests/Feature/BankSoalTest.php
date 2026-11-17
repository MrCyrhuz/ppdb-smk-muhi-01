<?php

namespace Tests\Feature;

use App\Models\Assessment;
use App\Models\Attempt;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Bank soal dikelola panitia lewat panel SPMB.
 *
 * Yang dijaga tes ini:
 *   1. Hanya admin SPMB yang boleh mengelola soal.
 *   2. Tambah / edit / hapus / nonaktifkan soal berjalan.
 *   3. Soal nonaktif TIDAK ikut terundi ke peserta baru.
 *   4. Peserta yang sudah mulai ujian tidak terpengaruh perubahan soal.
 */
class BankSoalTest extends TestCase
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

    private function asesmen(int $jumlahSoal = 3): Assessment
    {
        $a = Assessment::create([
            'kode' => 'cbt', 'nama' => 'CBT Uji', 'jenis' => 'cbt', 'urutan' => 1,
            'durasi_menit' => 30, 'jumlah_tampil' => 2,
            'acak_soal' => true, 'acak_opsi' => true, 'aktif' => true,
        ]);

        for ($i = 1; $i <= $jumlahSoal; $i++) {
            Question::create([
                'assessment_id' => $a->id, 'no' => $i,
                'teks' => "Soal nomor {$i}",
                'opsi' => ['A', 'B', 'C'], 'jawaban' => 'A',
                'aktif' => true,
            ]);
        }

        return $a;
    }

    /* ---------------- Hak akses ---------------- */

    public function test_admin_spmb_dapat_membuka_bank_soal(): void
    {
        $this->actingAs($this->adminSpmb())
            ->get('/panel-spmb/bank-soal')
            ->assertOk();
    }

    public function test_admin_utama_tidak_dapat_membuka_bank_soal(): void
    {
        // Admin utama dikembalikan ke panelnya sendiri, bukan diberi 403.
        $this->actingAs($this->adminUtama())
            ->get('/panel-spmb/bank-soal')
            ->assertRedirect('/admin');
    }

    /* ---------------- CRUD ---------------- */

    public function test_panitia_dapat_menambah_soal(): void
    {
        $a = $this->asesmen();
        $sebelum = $a->questions()->count();

        $this->actingAs($this->adminSpmb())
            ->post("/panel-spmb/bank-soal/{$a->id}/soal", [
                'no'      => 4,
                'teks'    => 'Soal baru dari panitia',
                'opsi'    => ['Satu', 'Dua', 'Tiga'],
                'jawaban' => 'Dua',
                'aktif'   => 1,
            ])
            ->assertRedirect("/panel-spmb/bank-soal/{$a->id}/soal");

        $this->assertSame($sebelum + 1, $a->questions()->count());
        $this->assertDatabaseHas('questions', [
            'assessment_id' => $a->id,
            'teks'          => 'Soal baru dari panitia',
            'jawaban'       => 'Dua',
        ]);
    }

    public function test_panitia_dapat_mengubah_soal(): void
    {
        $a = $this->asesmen();
        $s = $a->questions()->first();

        $this->actingAs($this->adminSpmb())
            ->put("/panel-spmb/bank-soal/{$a->id}/soal/{$s->id}", [
                'no'      => $s->no,
                'teks'    => 'Teks sudah diperbaiki',
                'opsi'    => ['P', 'Q', 'R'],
                'jawaban' => 'Q',
                'aktif'   => 1,
            ])
            ->assertRedirect("/panel-spmb/bank-soal/{$a->id}/soal");

        $s->refresh();
        $this->assertSame('Teks sudah diperbaiki', $s->teks);
        $this->assertSame('Q', $s->jawaban);
    }

    public function test_panitia_dapat_menghapus_soal(): void
    {
        $a = $this->asesmen();
        $s = $a->questions()->first();
        $id = $s->id;

        $this->actingAs($this->adminSpmb())
            ->delete("/panel-spmb/bank-soal/{$a->id}/soal/{$id}")
            ->assertRedirect("/panel-spmb/bank-soal/{$a->id}/soal");

        $this->assertDatabaseMissing('questions', ['id' => $id]);
    }

    public function test_soal_dapat_dinonaktifkan_tanpa_dihapus(): void
    {
        $a = $this->asesmen();
        $s = $a->questions()->first();

        $this->actingAs($this->adminSpmb())
            ->post("/panel-spmb/bank-soal/{$a->id}/soal/{$s->id}/aktif")
            ->assertRedirect();

        $this->assertFalse($s->refresh()->aktif);
        $this->assertDatabaseHas('questions', ['id' => $s->id]);
    }

    public function test_nomor_soal_ganda_ditolak(): void
    {
        $a = $this->asesmen();

        $this->actingAs($this->adminSpmb())
            ->post("/panel-spmb/bank-soal/{$a->id}/soal", [
                'no'      => 1,           // sudah dipakai
                'teks'    => 'Bentrok nomor',
                'opsi'    => ['A', 'B'],
                'jawaban' => 'A',
                'aktif'   => 1,
            ])
            ->assertSessionHasErrors('no');
    }

    /* ---------------- Perilaku terhadap peserta ---------------- */

    public function test_soal_nonaktif_tidak_ikut_terundi(): void
    {
        $a = $this->asesmen(3);

        // Nonaktifkan dua soal, sisakan satu.
        $a->questions()->orderBy('no')->take(2)->get()
            ->each(fn ($q) => $q->update(['aktif' => false]));

        $this->assertSame(1, $a->soalAktif()->count());
        // Kuota ikut menyesuaikan jumlah soal aktif.
        $this->assertSame(1, $a->jumlah_soal);

        $peserta = User::create([
            'name' => 'Peserta', 'email' => 'p@uji.test',
            'password' => bcrypt('x'), 'role' => User::ROLE_PESERTA,
        ]);

        $attempt = Attempt::create([
            'user_id'       => $peserta->id,
            'assessment_id' => $a->id,
            'status'        => 'berjalan',
            'mulai_at'      => now(),
        ]);
        $attempt->undi();
        $attempt->refresh();

        $this->assertCount(1, $attempt->soal_ids);

        // Yang terundi hanya soal yang masih aktif.
        $aktifId = $a->soalAktif()->pluck('id')->all();
        $this->assertEmpty(array_diff($attempt->soal_ids, $aktifId));
        $this->assertSame(1, $a->jumlah_soal);
    }

    public function test_peserta_sedang_ujian_tidak_terpengaruh_perubahan_soal(): void
    {
        $a = $this->asesmen(3);

        $peserta = User::create([
            'name' => 'Peserta', 'email' => 'p2@uji.test',
            'password' => bcrypt('x'), 'role' => User::ROLE_PESERTA,
        ]);

        $attempt = Attempt::create([
            'user_id'       => $peserta->id,
            'assessment_id' => $a->id,
            'status'        => 'berjalan',
            'mulai_at'      => now(),
        ]);
        $attempt->undi();
        $attempt->refresh();

        $terkunci = $attempt->soal_ids;
        $this->assertNotEmpty($terkunci);

        // Panitia menghapus salah satu soal yang SUDAH dikunci ke peserta ini.
        $korban = Question::find($terkunci[0]);
        $this->assertNotNull($korban);
        $korban->delete();

        // Daftar soal peserta tetap sama — tidak berubah oleh penghapusan.
        $attempt->refresh();
        $this->assertSame($terkunci, $attempt->soal_ids);
    }

    public function test_jawaban_panjang_disimpan_utuh(): void
    {
        // Regresi: kolom jawaban dulu VARCHAR(8) sehingga kunci berupa
        // kalimat panjang menggagalkan penyimpanan.
        $a = $this->asesmen();

        $teksPanjang = 'Karena cahaya merambat lurus dan tidak dibiaskan';

        $this->actingAs($this->adminSpmb())
            ->post("/panel-spmb/bank-soal/{$a->id}/soal", [
                'no'      => 10,
                'teks'    => 'Mengapa bayangan terbentuk?',
                'opsi'    => ['Karena gravitasi', $teksPanjang],
                'jawaban' => $teksPanjang,
                'aktif'   => 1,
            ])
            ->assertSessionHasNoErrors();

        $q = $a->questions()->where('no', 10)->first();
        $this->assertNotNull($q);
        $this->assertSame($teksPanjang, $q->jawaban);
    }

    public function test_kunci_dapat_diisi_huruf_pilihan(): void
    {
        // Panitia menulis "B" padahal opsinya berupa teks — dipetakan otomatis.
        $a = $this->asesmen();

        $this->actingAs($this->adminSpmb())
            ->post("/panel-spmb/bank-soal/{$a->id}/soal", [
                'no'      => 11,
                'teks'    => 'Ibu kota Indonesia?',
                'opsi'    => ['Bandung', 'Jakarta', 'Surabaya'],
                'jawaban' => 'B',
                'aktif'   => 1,
            ])
            ->assertSessionHasNoErrors();

        $q = $a->questions()->where('no', 11)->first();
        $this->assertSame('Jakarta', $q->jawaban);
    }

    public function test_kunci_yang_tidak_cocok_ditolak(): void
    {
        $a = $this->asesmen();

        $this->actingAs($this->adminSpmb())
            ->post("/panel-spmb/bank-soal/{$a->id}/soal", [
                'no'      => 12,
                'teks'    => 'Soal dengan kunci ngawur',
                'opsi'    => ['Satu', 'Dua'],
                'jawaban' => 'Tidak ada di pilihan',
                'aktif'   => 1,
            ])
            ->assertSessionHasErrors('jawaban');
    }

    /* ---------------- Pengaturan asesmen ---------------- */

    public function test_panitia_dapat_mengubah_pengaturan_asesmen(): void
    {
        $a = $this->asesmen(5);

        $this->actingAs($this->adminSpmb())
            ->put("/panel-spmb/bank-soal/{$a->id}/atur", [
                'nama'          => 'CBT Diperbarui',
                'durasi_menit'  => 45,
                'jumlah_tampil' => 3,
                'acak_soal'     => 1,
                'acak_opsi'     => 1,
                'aktif'         => 1,
            ])
            ->assertRedirect('/panel-spmb/bank-soal');

        $a->refresh();
        $this->assertSame('CBT Diperbarui', $a->nama);
        $this->assertSame(45, $a->durasi_menit);
        $this->assertSame(3, $a->jumlah_tampil);
    }

    public function test_jumlah_tampil_melebihi_soal_aktif_ditolak(): void
    {
        $a = $this->asesmen(2);

        $this->actingAs($this->adminSpmb())
            ->put("/panel-spmb/bank-soal/{$a->id}/atur", [
                'nama'          => $a->nama,
                'durasi_menit'  => 30,
                'jumlah_tampil' => 99,
                'aktif'         => 1,
            ])
            ->assertSessionHasErrors('jumlah_tampil');
    }
}
