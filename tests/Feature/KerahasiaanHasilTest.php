<?php

namespace Tests\Feature;

use App\Models\Assessment;
use App\Models\Attempt;
use App\Models\Pendaftar;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Peserta TIDAK boleh melihat benar/salah per soal maupun kunci jawaban.
 *
 * Yang boleh dilihat peserta hanya keputusan lulus / tidak lulus.
 * Rincian jawaban hanya untuk panitia SPMB.
 */
class KerahasiaanHasilTest extends TestCase
{
    use RefreshDatabase;

    private function peserta(): User
    {
        return User::create([
            'name'     => 'Peserta Uji',
            'email'    => 'peserta@uji.test',
            'password' => bcrypt('rahasia123'),
            'role'     => User::ROLE_PESERTA,
        ]);
    }

    private function adminSpmb(): User
    {
        return User::create([
            'name'     => 'Panitia',
            'email'    => 'spmb@uji.test',
            'password' => bcrypt('rahasia123'),
            'role'     => User::ROLE_ADMIN_SPMB,
        ]);
    }

    private function siapkanAttempt(User $peserta): Attempt
    {
        $a = Assessment::create([
            'kode' => 'cbt-test', 'nama' => 'CBT Rahasia', 'jenis' => 'cbt',
            'urutan' => 1, 'durasi_menit' => 30, 'jumlah_tampil' => 2,
            'acak_soal' => false, 'acak_opsi' => false, 'aktif' => true,
        ]);

        foreach ([1, 2] as $n) {
            Question::create([
                'assessment_id' => $a->id, 'no' => $n,
                'teks' => "Pertanyaan rahasia nomor {$n}",
                'opsi' => ['Jawaban Salah', 'Jawaban Benar'],
                'jawaban' => 'Jawaban Benar', 'aktif' => true,
            ]);
        }

        $att = Attempt::create([
            'user_id'       => $peserta->id,
            'assessment_id' => $a->id,
            'status'        => 'selesai',
            'mulai_at'      => now()->subMinutes(10),
            'selesai_at'    => now(),
        ]);
        $att->undi();
        $att->refresh();

        return $att;
    }

    public function test_peserta_tidak_melihat_skor_maupun_benar_salah(): void
    {
        $u = $this->peserta();
        $this->siapkanAttempt($u);

        $html = $this->actingAs($u)->get('/asesmen/hasil')->getContent();

        // Kata-kata yang menandakan kebocoran penilaian.
        foreach (['/100', 'benar dari', 'Kunci', 'Salah', 'Rincian'] as $bocor) {
            $this->assertStringNotContainsString(
                $bocor, $html,
                "Halaman hasil peserta masih memuat \"{$bocor}\"."
            );
        }

        // Peserta tetap mendapat konfirmasi bahwa jawaban tersimpan.
        $this->assertStringContainsString('Sudah dikerjakan', $html);
    }

    public function test_kunci_jawaban_tidak_ada_di_halaman_hasil_peserta(): void
    {
        $u = $this->peserta();
        $this->siapkanAttempt($u);

        $html = $this->actingAs($u)->get('/asesmen/hasil')->getContent();

        $this->assertStringNotContainsString('Jawaban Benar', $html);
    }

    public function test_rincian_jawaban_hanya_untuk_panitia(): void
    {
        $u = $this->peserta();
        $this->siapkanAttempt($u);

        $p = Pendaftar::create([
            'user_id'           => $u->id,
            'nomor'             => 'SPMB-2027-9999',
            'nomor_pendaftaran' => 'SPMB-2027-9999',
            'nama'              => $u->name,
            'nisn'              => '1234567890',
            'tahun_ajaran'      => '2027/2028',
            'email'             => $u->email,
            'telepon'           => '081234567890',
            'sekolah_asal'      => 'SMP Negeri Uji',
            'alamat'            => 'Jl. Uji No. 1',
            'jurusan'           => 'TJKT',
            'jenis_kelamin'     => 'L',
            'jalur'             => 'reguler',
            'status'            => 'terverifikasi',
        ]);

        // Panitia boleh membuka dan melihat kunci.
        $this->actingAs($this->adminSpmb())
            ->get("/panel-spmb/pendaftar/{$p->id}/rincian")
            ->assertOk()
            ->assertSee('Jawaban Benar');

        // Peserta ditolak.
        $this->actingAs($u)
            ->get("/panel-spmb/pendaftar/{$p->id}/rincian")
            ->assertRedirect();

        // Tamu ditolak.
        $this->get("/panel-spmb/pendaftar/{$p->id}/rincian")
            ->assertRedirect();
    }

    public function test_peserta_tidak_melihat_nilai_akhir_di_pengumuman(): void
    {
        $u = $this->peserta();

        Pendaftar::create([
            'user_id'           => $u->id,
            'nomor'             => 'SPMB-2027-8888',
            'nomor_pendaftaran' => 'SPMB-2027-8888',
            'nama'              => $u->name,
            'nisn'              => '9998887776',
            'tahun_ajaran'      => '2027/2028',
            'email'             => $u->email,
            'telepon'           => '081234567890',
            'sekolah_asal'      => 'SMP Negeri Uji',
            'alamat'            => 'Jl. Uji No. 1',
            'jurusan'           => 'TJKT',
            'jenis_kelamin'     => 'P',
            'jalur'             => 'reguler',
            'status'            => 'terverifikasi',
        ]);

        $html = $this->actingAs($u)->get('/hasil-seleksi')->getContent();

        // Nilai akhir & peringkat tidak boleh tampil.
        $this->assertStringNotContainsString('Nilai akhir', $html);
        $this->assertStringNotContainsString('Peringkat', $html);
    }

    public function test_peserta_dapat_menjawab_pilihan_panjang(): void
    {
        // Regresi: dulu validasi max:8 membuat pilihan lebih dari 8 karakter
        // selalu ditolak, sehingga peserta tidak bisa menjawab.
        $u = $this->peserta();
        $att = $this->siapkanAttempt($u);

        // Attempt harus berstatus "jalan" agar bisa menyimpan jawaban.
        $att->update(['status' => 'jalan', 'selesai_at' => null]);
        $qid = $att->soal_ids[0];

        $this->actingAs($u)
            ->postJson('/asesmen/cbt-test/simpan', [
                'question_id' => $qid,
                'jawaban'     => 'Jawaban Benar',   // 13 karakter
            ])
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('answers', [
            'attempt_id'  => $att->id,
            'question_id' => $qid,
            'jawaban'     => 'Jawaban Benar',
        ]);
    }
}
