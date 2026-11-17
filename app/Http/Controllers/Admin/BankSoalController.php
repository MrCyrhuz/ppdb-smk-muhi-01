<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Bank Soal — dikelola panitia lewat panel SPMB.
 *
 * Ada dua tingkat:
 *   1. Asesmen (CBT / Pengetahuan Umum / Minat Bakat) — jumlah tampil,
 *      durasi, dan pengacakan.
 *   2. Soal di dalamnya — teks, opsi, kunci jawaban, status aktif.
 *
 * Pengaman penting: mengubah atau menghapus soal TIDAK mengganggu peserta
 * yang sedang mengerjakan, karena soal mereka sudah dikunci di kolom
 * `soal_ids` pada tabel attempts saat percobaan dimulai.
 */
class BankSoalController extends Controller
{
    /** Daftar asesmen beserta ringkasan jumlah soalnya. */
    public function index()
    {
        $asesmens = Assessment::query()
            ->withCount([
                'questions as jumlah_soal_total',
                'questions as jumlah_soal_aktif' => fn ($q) => $q->where('aktif', true),
            ])
            ->orderBy('urutan')
            ->get();

        return view('admin.spmb.bank-soal.index', compact('asesmens'));
    }

    /** Form pengaturan satu asesmen. */
    public function edit(Assessment $asesmen)
    {
        return view('admin.spmb.bank-soal.asesmen', compact('asesmen'));
    }

    /** Simpan pengaturan asesmen. */
    public function update(Request $request, Assessment $asesmen)
    {
        $data = $request->validate([
            'nama'         => ['required', 'string', 'max:120'],
            'durasi_menit' => ['required', 'integer', 'min:1', 'max:600'],
            'jumlah_tampil' => ['required', 'integer', 'min:0', 'max:500'],
            'acak_soal'    => ['nullable', 'boolean'],
            'acak_opsi'    => ['nullable', 'boolean'],
            'aktif'        => ['nullable', 'boolean'],
        ], [], [
            'durasi_menit'  => 'durasi',
            'jumlah_tampil' => 'jumlah soal ditampilkan',
        ]);

        $tersedia = $asesmen->soalAktif()->count();

        // Peringatan bila kuota melebihi jumlah soal aktif yang tersedia.
        if ($data['jumlah_tampil'] > $tersedia && $tersedia > 0) {
            return back()
                ->withInput()
                ->withErrors([
                    'jumlah_tampil' => "Jumlah soal ditampilkan ({$data['jumlah_tampil']}) "
                        . "melebihi soal aktif yang tersedia ({$tersedia}). "
                        . 'Kelebihannya akan diabaikan saat pengundian.',
                ]);
        }

        $asesmen->update([
            'nama'          => $data['nama'],
            'durasi_menit'  => $data['durasi_menit'],
            'jumlah_tampil' => $data['jumlah_tampil'],
            'acak_soal'     => $request->boolean('acak_soal'),
            'acak_opsi'     => $request->boolean('acak_opsi'),
            'aktif'         => $request->boolean('aktif'),
        ]);

        return redirect()
            ->route('spmb.bank-soal.index')
            ->with('sukses', "Pengaturan asesmen \"{$asesmen->nama}\" disimpan.");
    }

    /** Daftar soal dalam satu asesmen. */
    public function soal(Assessment $asesmen)
    {
        $soal = $asesmen->questions()
            ->orderBy('no')
            ->paginate(25);

        return view('admin.spmb.bank-soal.soal', compact('asesmen', 'soal'));
    }

    /** Form tambah soal. */
    public function create(Assessment $asesmen)
    {
        return view('admin.spmb.bank-soal.form', [
            'asesmen' => $asesmen,
            'soal'    => new Question(['no' => ($asesmen->questions()->max('no') ?? 0) + 1, 'aktif' => true]),
            'mode'    => 'tambah',
        ]);
    }

    /** Simpan soal baru. */
    public function store(Request $request, Assessment $asesmen)
    {
        $data = $this->validasiSoal($request, $asesmen);

        $asesmen->questions()->create($data);

        return redirect()
            ->route('spmb.bank-soal.soal', $asesmen)
            ->with('sukses', 'Soal baru ditambahkan.');
    }

    /** Form edit soal. */
    public function editSoal(Assessment $asesmen, Question $soal)
    {
        abort_unless($soal->assessment_id === $asesmen->id, 404);

        return view('admin.spmb.bank-soal.form', [
            'asesmen' => $asesmen,
            'soal'    => $soal,
            'mode'    => 'edit',
        ]);
    }

    /** Perbarui soal. */
    public function updateSoal(Request $request, Assessment $asesmen, Question $soal)
    {
        abort_unless($soal->assessment_id === $asesmen->id, 404);

        $soal->update($this->validasiSoal($request, $asesmen, $soal->id));

        return redirect()
            ->route('spmb.bank-soal.soal', $asesmen)
            ->with('sukses', "Soal nomor {$soal->no} diperbarui.");
    }

    /** Aktifkan / nonaktifkan soal tanpa menghapus. */
    public function toggle(Assessment $asesmen, Question $soal)
    {
        abort_unless($soal->assessment_id === $asesmen->id, 404);

        $soal->update(['aktif' => ! $soal->aktif]);

        return back()->with('sukses', $soal->aktif
            ? "Soal nomor {$soal->no} diaktifkan."
            : "Soal nomor {$soal->no} dinonaktifkan — tidak akan muncul di ujian berikutnya.");
    }

    /** Hapus soal, dengan peringatan bila sudah pernah dijawab peserta. */
    public function destroy(Assessment $asesmen, Question $soal)
    {
        abort_unless($soal->assessment_id === $asesmen->id, 404);

        $no = $soal->no;
        $soal->delete();

        return redirect()
            ->route('spmb.bank-soal.soal', $asesmen)
            ->with('sukses', "Soal nomor {$no} dihapus.");
    }

    /**
     * Berapa banyak peserta yang jawabannya merujuk soal ini.
     * Dipakai tombol hapus untuk menampilkan peringatan lebih dulu.
     */
    public function dipakai(Assessment $asesmen, Question $soal)
    {
        abort_unless($soal->assessment_id === $asesmen->id, 404);

        $jumlah = \App\Models\Attempt::query()
            ->whereNotNull('soal_ids')
            ->get()
            ->filter(fn ($a) => in_array($soal->id, $a->soal_ids ?? [], true))
            ->count();

        return response()->json([
            'no'      => $soal->no,
            'dipakai' => $jumlah,
        ]);
    }

    /** Validasi bersama untuk tambah & edit soal. */
    private function validasiSoal(Request $request, Assessment $asesmen, ?int $abaikanId = null): array
    {
        $aturan = [
            'no'    => [
                'required', 'integer', 'min:1',
                Rule::unique('questions', 'no')
                    ->where('assessment_id', $asesmen->id)
                    ->ignore($abaikanId),
            ],
            'teks'  => ['required', 'string', 'max:2000'],
            'aktif' => ['nullable', 'boolean'],
        ];

        if ($asesmen->jenis === 'skala') {
            // Minat bakat: tidak ada jawaban benar, cukup dimensi.
            $aturan['opsi']    = ['required', 'array', 'min:2'];
            $aturan['opsi.*']  = ['required', 'string', 'max:255'];
            $aturan['jawaban'] = ['nullable', 'string', 'max:2000'];
            $aturan['dimensi'] = ['required', 'string', 'max:10'];
        } else {
            $aturan['opsi']    = ['required', 'array', 'min:2', 'max:6'];
            $aturan['opsi.*']  = ['required', 'string', 'max:500'];
            $aturan['jawaban'] = ['required', 'string', 'max:10'];
            $aturan['dimensi'] = ['nullable', 'string', 'max:10'];
        }

        $pesan = [
            'no.unique'  => 'Nomor soal itu sudah dipakai di asesmen ini.',
            'teks.required' => 'Teks soal wajib diisi.',
            'opsi.min'   => 'Minimal harus ada 2 pilihan jawaban.',
            'jawaban.required' => 'Kunci jawaban wajib dipilih.',
        ];

        $data = $request->validate($aturan, $pesan);

        // Buang opsi kosong, lalu rapikan kunci agar menunjuk opsi yang ada.
        $data['opsi'] = array_values(array_filter(
            array_map('trim', $data['opsi']),
            fn ($o) => $o !== ''
        ));

        if (! in_array($data['jawaban'] ?? null, $data['opsi'], true)) {
            $data['jawaban'] = null;
        }

        $data['aktif'] = $request->boolean('aktif');

        return $data;
    }
}
