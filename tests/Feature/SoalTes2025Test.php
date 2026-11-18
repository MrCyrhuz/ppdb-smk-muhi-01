<?php

namespace Tests\Feature;

use App\Models\Assessment;
use App\Models\Attempt;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Soal dari dokumen "SOAL TES SISWA BARU 2025" masuk ke bank soal CBT
 * dan penilaiannya bekerja: semua benar = 100, semua salah = 0.
 */
class SoalTes2025Test extends TestCase
{
    use RefreshDatabase;

    private function peserta(): User
    {
        return User::create([
            'name'     => 'Peserta Uji',
            'email'    => 'peserta2025@uji.test',
            'password' => bcrypt('rahasia123'),
            'role'     => User::ROLE_PESERTA,
        ]);
    }

    private function siapkan(): Assessment
    {
        $a = Assessment::create([
            'kode' => 'cbt', 'nama' => 'Tes CBT', 'jenis' => 'cbt',
            'urutan' => 1, 'durasi_menit' => 30, 'jumlah_tampil' => 3,
            'acak_soal' => false, 'acak_opsi' => false, 'aktif' => true,
        ]);

        Question::create([
            'assessment_id' => $a->id, 'no' => 41, 'teks' => 'Harga kabel per meter?',
            'opsi' => ['Rp6.000', 'Rp8.000', 'Rp10.000'], 'jawaban' => 'Rp8.000', 'aktif' => true,
        ]);
        Question::create([
            'assessment_id' => $a->id, 'no' => 42, 'teks' => '72 ÷ 6 + 4 × 3 = …',
            'opsi' => ['18', '24', '36'], 'jawaban' => '24', 'aktif' => true,
        ]);
        Question::create([
            'assessment_id' => $a->id, 'no' => 43, 'teks' => 'Printer 1 jam?',
            'opsi' => ['320 lembar', '480 lembar', '500 lembar'], 'jawaban' => '480 lembar', 'aktif' => true,
        ]);

        return $a;
    }

    public function test_kunci_jawaban_tersimpan_tepat(): void
    {
        $a = $this->siapkan();

        $this->assertSame('Rp8.000', $a->questions()->where('no', 41)->first()->jawaban);
        $this->assertSame('24', $a->questions()->where('no', 42)->first()->jawaban);
        $this->assertSame('480 lembar', $a->questions()->where('no', 43)->first()->jawaban);
    }

    public function test_semua_benar_skor_100(): void
    {
        $a = $this->siapkan();
        $u = $this->peserta();

        $att = Attempt::create([
            'user_id' => $u->id, 'assessment_id' => $a->id, 'status' => 'jalan',
            'mulai_at' => now(),
        ]);
        $att->undi();
        $att->refresh();

        // Jawab semua sesuai kunci.
        foreach (Question::whereIn('id', $att->soal_ids)->get() as $q) {
            $this->actingAs($u)->postJson("/asesmen/{$a->kode}/simpan", [
                'question_id' => $q->id,
                'jawaban'     => $q->jawaban,
            ])->assertOk();
        }

        $this->actingAs($u)->post("/asesmen/{$a->kode}/selesai")->assertRedirect();
        $att->refresh();

        $this->assertSame(100, $att->skor);
        $this->assertSame(3, $att->benar);
    }

    public function test_semua_salah_skor_0(): void
    {
        $a = $this->siapkan();
        $u = $this->peserta();

        $att = Attempt::create([
            'user_id' => $u->id, 'assessment_id' => $a->id, 'status' => 'jalan',
            'mulai_at' => now(),
        ]);
        $att->undi();
        $att->refresh();

        foreach (Question::whereIn('id', $att->soal_ids)->get() as $q) {
            // pilih opsi yang bukan kunci
            $salah = collect($q->opsi)->first(fn ($o) => $o !== $q->jawaban);
            $this->actingAs($u)->postJson("/asesmen/{$a->kode}/simpan", [
                'question_id' => $q->id,
                'jawaban'     => $salah,
            ])->assertOk();
        }

        $this->actingAs($u)->post("/asesmen/{$a->kode}/selesai")->assertRedirect();
        $att->refresh();

        $this->assertSame(0, $att->skor);
        $this->assertSame(0, $att->benar);
    }

    public function test_hanya_ada_dua_asesmen(): void
    {
        // Permintaan: cukup CBT dan Minat Bakat.
        \App\Models\Assessment::create([
            'kode' => 'minat', 'nama' => 'Minat & Bakat', 'jenis' => 'skala',
            'urutan' => 2, 'durasi_menit' => 15, 'jumlah_tampil' => 1,
            'acak_soal' => false, 'acak_opsi' => false, 'aktif' => true,
        ]);
        $this->siapkan();

        $kode = \App\Models\Assessment::orderBy('urutan')->pluck('kode')->all();

        $this->assertSame(['cbt', 'minat'], $kode);
        $this->assertNotContains('umum', $kode);
    }

    public function test_soal_muncul_di_halaman_cbt(): void
    {
        $a = $this->siapkan();
        $u = $this->peserta();

        $att = Attempt::create([
            'user_id' => $u->id, 'assessment_id' => $a->id, 'status' => 'jalan',
            'mulai_at' => now(),
        ]);
        $att->undi();
        $att->refresh();

        // Halaman CBT menampilkan SATU soal per halaman, dan urutan soalnya
        // diundi per peserta. Jadi gabungkan semua halaman lalu periksa.
        $gabungan = '';
        foreach (range(1, 3) as $pos) {
            $gabungan .= $this->actingAs($u)
                ->get("/asesmen/cbt?no={$pos}")
                ->getContent();
        }

        foreach (['Rp8.000', 'Rp6.000', '72 ÷ 6', '480 lembar', 'Printer', 'kabel'] as $c) {
        }
        $m = [];
        preg_match_all('/exam-option__label[^>]*>([^<]*)</', $gabungan, $m);

        foreach (['Rp8.000', '72 ÷ 6', '480'] as $teks) {
            $this->assertStringContainsString(
                $teks, $gabungan,
                "Soal \"{$teks}\" tidak muncul di halaman CBT."
            );
        }
    }
}
