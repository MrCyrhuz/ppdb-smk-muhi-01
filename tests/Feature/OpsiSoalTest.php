<?php

namespace Tests\Feature;

use App\Models\Assessment;
use App\Models\Attempt;
use App\Models\Question;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Regresi: opsi soal sempat tampil sebagai satu huruf.
 *
 * Penyebab: Attempt::opsiTampil() selalu memperlakukan opsi sebagai array
 * [kode, teks]. Soal yang opsinya berupa daftar teks sederhana
 * (['Rp6.000', 'Rp8.000']) jadi diambil huruf pertamanya, sehingga
 * "Rp8.000" tampil sebagai "R" dan peserta tidak bisa menjawab.
 *
 * Sekarang kedua bentuk harus didukung.
 */
class OpsiSoalTest extends TestCase
{
    use RefreshDatabase;

    private function peserta(): User
    {
        return User::create([
            'name' => 'Peserta', 'email' => 'opsi@uji.test',
            'password' => bcrypt('x'), 'role' => User::ROLE_PESERTA,
        ]);
    }

    private function asesmen(): Assessment
    {
        return Assessment::create([
            'kode' => 'cbt', 'nama' => 'CBT', 'jenis' => 'cbt',
            'urutan' => 1, 'durasi_menit' => 30, 'jumlah_tampil' => 1,
            'acak_soal' => false, 'acak_opsi' => false, 'aktif' => true,
        ]);
    }

    private function attemptUntuk(Assessment $a): Attempt
    {
        $u = $this->peserta();
        $att = Attempt::create([
            'user_id' => $u->id, 'assessment_id' => $a->id,
            'status' => 'jalan', 'mulai_at' => now(),
        ]);
        $att->undi();
        $att->refresh();

        return $att;
    }

    public function test_opsi_teks_sederhana_tidak_terpotong(): void
    {
        $a = $this->asesmen();
        $q = Question::create([
            'assessment_id' => $a->id, 'no' => 1,
            'teks' => 'Harga kabel per meter?',
            'opsi' => ['Rp6.000', 'Rp8.000', 'Rp10.000'],
            'jawaban' => 'Rp8.000', 'aktif' => true,
        ]);

        $att = $this->attemptUntuk($a);
        $hasil = $att->opsiTampil($q);

        $this->assertCount(3, $hasil);
        $this->assertSame('Rp6.000', $hasil[0]['teks']);
        $this->assertSame('Rp8.000', $hasil[1]['teks']);
        $this->assertSame('Rp8.000', $hasil[1]['asli']);
    }

    public function test_opsi_berkode_lama_tetap_didukung(): void
    {
        // Bentuk lama dari seeder: [["A","3"],["B","5"], ...]
        $a = $this->asesmen();
        $q = Question::create([
            'assessment_id' => $a->id, 'no' => 2,
            'teks' => 'Jika 3x + 6 = 21, nilai x adalah …',
            'opsi' => [['A', '3'], ['B', '5'], ['C', '7'], ['D', '9']],
            'jawaban' => '5', 'aktif' => true,
        ]);

        $att = $this->attemptUntuk($a);
        $hasil = $att->opsiTampil($q);

        $this->assertCount(4, $hasil);
        $this->assertSame('3', $hasil[0]['teks']);
        $this->assertSame('A', $hasil[0]['asli']);
        $this->assertSame('5', $hasil[1]['teks']);
        $this->assertSame('B', $hasil[1]['asli']);
    }

    public function test_halaman_ujian_menampilkan_opsi_utuh(): void
    {
        $a = $this->asesmen();
        Question::create([
            'assessment_id' => $a->id, 'no' => 1,
            'teks' => 'Printer 1 jam mencetak berapa lembar?',
            'opsi' => ['320 lembar', '480 lembar', '500 lembar'],
            'jawaban' => '480 lembar', 'aktif' => true,
        ]);

        $att = $this->attemptUntuk($a);

        $html = $this->actingAs($att->user)
            ->get('/asesmen/cbt?no=1')
            ->getContent();

        $this->assertStringContainsString('480 lembar', $html);
        $this->assertStringContainsString('320 lembar', $html);
        // tidak boleh terpotong jadi satu huruf
        $this->assertStringNotContainsString('value="4"', $html);
    }
}
