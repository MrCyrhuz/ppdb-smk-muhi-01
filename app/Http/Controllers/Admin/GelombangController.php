<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gelombang;
use App\Models\Pendaftar;
use App\Support\PeriodeSpmb;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Gelombang SPMB — diatur panitia lewat panel SPMB.
 *
 * Tanggalnya diisi manual tiap tahun. Halaman ini menampilkan periode
 * berjalan dan periode berikutnya agar panitia bisa menyiapkan lebih awal.
 */
class GelombangController extends Controller
{
    /** Daftar gelombang untuk periode berjalan. */
    public function index(Request $request)
    {
        $periode = $request->query('periode', PeriodeSpmb::tahunAjaran());

        $daftar = Gelombang::query()
            ->where('tahun_ajaran', $periode)
            ->urut()
            ->get();

        $jumlahPendaftar = Pendaftar::query()
            ->where('tahun_ajaran', $periode)
            ->selectRaw('jalur, count(*) as jumlah')
            ->groupBy('jalur')
            ->pluck('jumlah', 'jalur');

        return view('admin.spmb.gelombang', [
            'daftar'          => $daftar,
            'periode'         => $periode,
            'periodeTersedia' => PeriodeSpmb::daftarTahun(3),
            'jumlahPendaftar' => $jumlahPendaftar,
        ]);
    }

    /** Form tambah gelombang. */
    public function create(Request $request)
    {
        $periode = $request->query('periode', PeriodeSpmb::tahunAjaran());

        // Kode berikutnya: gelombang1, gelombang2, ...
        $terpakai = Gelombang::where('tahun_ajaran', $periode)->pluck('kode')->all();
        $berikut = 1;
        while (in_array('gelombang' . $berikut, $terpakai, true)) {
            $berikut++;
        }

        return view('admin.spmb.gelombang-form', [
            'g'       => new Gelombang([
                'tahun_ajaran' => $periode,
                'kode'         => 'gelombang' . $berikut,
                'nama'         => 'Gelombang ' . $berikut,
                'urutan'       => $berikut,
                'dibuka'       => true,
            ]),
            'mode'    => 'tambah',
            'periode' => $periode,
        ]);
    }

    /** Simpan gelombang baru. */
    public function store(Request $request)
    {
        $data = $this->validasi($request);

        Gelombang::create($data);

        return redirect()
            ->route('spmb.gelombang', ['periode' => $data['tahun_ajaran']])
            ->with('sukses', "Gelombang \"{$data['nama']}\" ditambahkan.");
    }

    /** Form edit gelombang. */
    public function edit(Gelombang $gelombang)
    {
        return view('admin.spmb.gelombang-form', [
            'g'       => $gelombang,
            'mode'    => 'edit',
            'periode' => $gelombang->tahun_ajaran,
        ]);
    }

    /** Perbarui gelombang. */
    public function update(Request $request, Gelombang $gelombang)
    {
        $data = $this->validasi($request, $gelombang->id);

        $gelombang->update($data);

        return redirect()
            ->route('spmb.gelombang', ['periode' => $data['tahun_ajaran']])
            ->with('sukses', "Gelombang \"{$gelombang->nama}\" diperbarui.");
    }

    /** Buka / tutup paksa tanpa mengubah tanggal. */
    public function toggle(Gelombang $gelombang)
    {
        $gelombang->update(['dibuka' => ! $gelombang->dibuka]);

        return back()->with('sukses', $gelombang->dibuka
            ? "Gelombang \"{$gelombang->nama}\" dibuka."
            : "Gelombang \"{$gelombang->nama}\" ditutup.");
    }

    /** Hapus gelombang. */
    public function destroy(Gelombang $gelombang)
    {
        // Tolak bila sudah ada pendaftar yang memakainya — data mereka akan
        // kehilangan rujukan gelombang.
        $dipakai = Pendaftar::where('tahun_ajaran', $gelombang->tahun_ajaran)
            ->where('jalur', $gelombang->kode)
            ->count();

        if ($dipakai > 0) {
            return back()->with('error',
                "Gelombang \"{$gelombang->nama}\" tidak dapat dihapus karena sudah dipakai "
                . "{$dipakai} pendaftar. Tutup saja gelombangnya.");
        }

        $nama = $gelombang->nama;
        $periode = $gelombang->tahun_ajaran;
        $gelombang->delete();

        return redirect()
            ->route('spmb.gelombang', ['periode' => $periode])
            ->with('sukses', "Gelombang \"{$nama}\" dihapus.");
    }

    /** Salin gelombang dari satu periode ke periode lain. */
    public function salin(Request $request)
    {
        $data = $request->validate([
            'dari'  => ['required', 'string', 'size:9'],
            'ke'    => ['required', 'string', 'size:9', 'different:dari'],
        ], [], ['dari' => 'periode asal', 'ke' => 'periode tujuan']);

        $asal = Gelombang::where('tahun_ajaran', $data['dari'])->urut()->get();

        if ($asal->isEmpty()) {
            return back()->with('error', "Periode {$data['dari']} belum punya gelombang untuk disalin.");
        }

        // Geser tahun pada tanggal: dari 2027/2028 ke 2028/2029 = +1 tahun.
        $selisih = (int) explode('/', $data['ke'])[0] - (int) explode('/', $data['dari'])[0];

        $dibuat = 0;
        foreach ($asal as $g) {
            $baru = Gelombang::firstOrNew([
                'tahun_ajaran' => $data['ke'],
                'kode'         => $g->kode,
            ]);

            if ($baru->exists) {
                continue;
            }

            $baru->fill([
                'nama'    => $g->nama,
                'sub'     => $g->sub,
                'benefit' => $g->benefit,
                'mulai'   => $g->mulai->copy()->addYears($selisih),
                'selesai' => $g->selesai->copy()->addYears($selisih),
                'dibuka'  => false,   // sengaja nonaktif sampai panitia siap
                'urutan'  => $g->urutan,
            ])->save();

            $dibuat++;
        }

        return redirect()
            ->route('spmb.gelombang', ['periode' => $data['ke']])
            ->with('sukses', "{$dibuat} gelombang disalin ke periode {$data['ke']}. "
                . 'Semuanya masih ditutup — buka bila sudah siap.');
    }

    /** Validasi bersama tambah & edit. */
    private function validasi(Request $request, ?int $abaikanId = null): array
    {
        $aturan = [
            'tahun_ajaran' => ['required', 'string', 'regex:/^\d{4}\/\d{4}$/'],
            'kode'         => [
                'required', 'string', 'max:20', 'regex:/^[a-z0-9]+$/',
                Rule::unique('gelombangs', 'kode')
                    ->where('tahun_ajaran', $request->input('tahun_ajaran'))
                    ->ignore($abaikanId),
            ],
            'nama'    => ['required', 'string', 'max:60'],
            'sub'     => ['nullable', 'string', 'max:60'],
            'benefit' => ['nullable', 'string', 'max:120'],
            'mulai'   => ['required', 'date'],
            'selesai' => ['required', 'date', 'after_or_equal:mulai'],
            'urutan'  => ['required', 'integer', 'min:1', 'max:20'],
        ];

        $pesan = [
            'kode.unique'      => 'Kode gelombang itu sudah dipakai pada periode ini.',
            'kode.regex'       => 'Kode hanya boleh huruf kecil dan angka, tanpa spasi.',
            'selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'tahun_ajaran.regex'     => 'Format periode harus seperti 2027/2028.',
        ];

        $data = $request->validate($aturan, $pesan);
        $data['dibuka'] = $request->boolean('dibuka');

        return $data;
    }
}
