<?php

namespace Tests\Feature;

use App\Models\Assessment;
use App\Models\Attempt;
use App\Models\Question;
use App\Models\User;
use Database\Seeders\AssessmentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Pengujian asesmen: pengacakan soal, pengacakan opsi, dan penilaian.
 *
 * Dua hal yang paling penting dibuktikan:
 *  1. Undian soal TIDAK berubah saat halaman dibuka berulang kali
 *     (bug yang pernah terjadi pada tes Minat & Bakat).
 *  2. Skor tetap benar meski tampilan pilihan jawaban diacak.
 */
class AsesmenTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AssessmentSeeder::class);
    }

    private function peserta(): User
    {
        return User::create([
            'name'     => 'Peserta Uji',
            'email'    => 'peserta@test.local',
            'password' => Hash::make('rahasia12345'),
            'role'     => User::ROLE_PESERTA,
        ]);
    }

    public function test_halaman_asesmen_menampilkan_soal(): void
    {
        $this->actingAs($this->peserta())
            ->get('/asesmen/cbt')
            ->assertOk()
            ->assertSee('exam-question', false);
    }

    public function test_jumlah_soal_yang_tampil_sesuai_pengaturan(): void
    {
        $user = $this->peserta();

        $this->actingAs($user)->get('/asesmen/cbt')->assertOk();

        $att = Attempt::where('user_id', $user->id)->first();

        $this->assertNotNull($att);
        $this->assertSame(20, count($att->soal_ids), 'Tes CBT harus menampilkan 20 soal');
    }

    public function test_undian_soal_tidak_berubah_saat_dibuka_berulang(): void
    {
        $user = $this->peserta();

        $this->actingAs($user)->get('/asesmen/minat-bakat')->assertOk();
        $awal = Attempt::where('user_id', $user->id)->first()->soal_ids;

        // buka berkali-kali, termasuk lompat ke soal lain
        foreach ([1, 5, 12, 24, 1] as $no) {
            $this->actingAs($user)->get('/asesmen/minat-bakat?no=' . $no)->assertOk();
        }

        $akhir = Attempt::where('user_id', $user->id)->first()->soal_ids;

        $this->assertSame($awal, $akhir, 'Urutan soal harus tetap sama setiap kali dibuka');
    }

    public function test_asesmen_minat_tidak_mengacak_opsi_tapi_tetap_menyimpan_soal(): void
    {
        $user = $this->peserta();

        $this->actingAs($user)->get('/asesmen/minat-bakat')->assertOk();

        $att = Attempt::where('user_id', $user->id)->first();

        $this->assertNotNull($att->soal_ids, 'soal_ids wajib tersimpan');
        $this->assertNull($att->opsi_seed, 'asesmen skala tidak mengacak opsi');
    }

    public function test_opsi_dilabeli_ulang_a_sampai_d(): void
    {
        $user = $this->peserta();
        $this->actingAs($user)->get('/asesmen/cbt')->assertOk();

        $att = Attempt::where('user_id', $user->id)->first();
        $soal = $att->soalTerpilih()->first();
        $opsi = $att->opsiTampil($soal);

        $this->assertCount(4, $opsi);
        $this->assertSame(['A', 'B', 'C', 'D'], array_column($opsi, 'kode'));
    }

    public function test_jawaban_benar_menghasilkan_skor_seratus(): void
    {
        $user = $this->peserta();
        $this->actingAs($user)->get('/asesmen/cbt')->assertOk();

        $att = Attempt::where('user_id', $user->id)->first();
        $soal = $att->soalTerpilih();

        // jawab semua dengan kunci asli
        foreach ($soal as $s) {
            $this->actingAs($user)->postJson('/asesmen/cbt/simpan', [
                'question_id' => $s->id,
                'jawaban'     => $s->jawaban,
            ])->assertOk();
        }

        $this->actingAs($user)->post('/asesmen/cbt/selesai');

        $att = $att->fresh();
        $this->assertSame('selesai', $att->status);
        $this->assertSame(100, $att->skor);
        $this->assertSame($att->total_soal, $att->benar);
    }

    public function test_jawaban_salah_menghasilkan_skor_nol(): void
    {
        $user = $this->peserta();
        $this->actingAs($user)->get('/asesmen/cbt')->assertOk();

        $att = Attempt::where('user_id', $user->id)->first();

        foreach ($att->soalTerpilih() as $s) {
            // pilih opsi yang bukan kunci
            $salah = $s->jawaban === 'A' ? 'B' : 'A';

            $this->actingAs($user)->postJson('/asesmen/cbt/simpan', [
                'question_id' => $s->id,
                'jawaban'     => $salah,
            ])->assertOk();
        }

        $this->actingAs($user)->post('/asesmen/cbt/selesai');

        $this->assertSame(0, $att->fresh()->skor);
    }

    public function test_soal_di_luar_undian_ditolak(): void
    {
        $user = $this->peserta();
        $this->actingAs($user)->get('/asesmen/cbt')->assertOk();

        $att = Attempt::where('user_id', $user->id)->first();
        $dipakai = $att->soal_ids;

        $asing = Question::whereNotIn('id', $dipakai)
            ->where('assessment_id', $att->assessment_id)
            ->first();

        $this->assertNotNull($asing, 'perlu soal di luar undian untuk diuji');

        $this->actingAs($user)->postJson('/asesmen/cbt/simpan', [
            'question_id' => $asing->id,
            'jawaban'     => 'A',
        ])->assertStatus(422);
    }

    public function test_asesmen_yang_sudah_selesai_diarahkan_ke_hasil(): void
    {
        $user = $this->peserta();
        $this->actingAs($user)->get('/asesmen/cbt')->assertOk();

        $att = Attempt::where('user_id', $user->id)->first();
        $att->update(['status' => 'selesai', 'selesai_at' => now()]);

        $this->actingAs($user)
            ->get('/asesmen/cbt')
            ->assertRedirect(route('asesmen.hasil'));
    }

    public function test_bank_soal_tersedia_lebih_banyak_daripada_yang_ditampilkan(): void
    {
        $cbt = Assessment::byKode('cbt');

        $this->assertSame(40, $cbt->questions()->count(), 'bank soal CBT harus 40');
        $this->assertSame(20, $cbt->jumlah_soal, 'yang ditampilkan 20');
    }
}
