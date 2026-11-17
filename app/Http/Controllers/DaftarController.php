<?php

namespace App\Http\Controllers;

use App\Models\Pendaftar;
use App\Models\User;
use App\Support\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DaftarController extends Controller
{
    public function create()
    {
        return view('daftar');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'          => ['required', 'string', 'max:120'],
            'nisn'          => ['required', 'digits:10'],
            'email'         => ['required', 'email', 'max:120'],
            'telepon'       => ['required', 'string', 'max:20'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'jurusan'       => ['required', 'in:tjkt,manajemen'],
            // Gelombang diperiksa lebih ketat: kode harus ada pada periode
            // berjalan DAN sedang dibuka. Form sudah menonaktifkan pilihan lain,
            // tetapi validasi ini yang menghentikan pengiriman POST langsung.
            'jalur'         => [
                'required',
                Rule::exists('gelombangs', 'kode')
                    ->where('tahun_ajaran', \App\Support\PeriodeSpmb::tahunAjaran()),
                function ($atribut, $nilai, $gagal) {
                    if (! \App\Models\Gelombang::kodeSedangDibuka((string) $nilai)) {
                        $gagal('Gelombang yang dipilih sedang tidak dibuka. '
                            . 'Silakan pilih gelombang yang masih aktif.');
                    }
                },
            ],
            'alamat'        => ['required', 'string', 'max:500'],
            'sekolah_asal'  => ['required', 'string', 'max:150'],
            'berkas_raport' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'berkas_kk'     => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'berkas_akta'   => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'berkas_foto'   => ['nullable', 'image', 'max:2048'],
            'password'      => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nisn.digits'   => 'NISN harus terdiri dari 10 angka.',
            'email.unique'  => 'Email ini sudah pernah dipakai untuk mendaftar.',
            'berkas_*.max'  => 'Ukuran berkas maksimal 2 MB.',
            'berkas_*.mimes' => 'Berkas harus berupa PDF, JPG, atau PNG.',
            'password.required'  => 'Kata sandi wajib dibuat untuk masuk ke dashboard peserta.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Ulangi kata sandi tidak cocok.',
        ]);

        // Cegah pendaftaran ganda
        $sudah = Pendaftar::where('nisn', $data['nisn'])
            ->orWhere('email', $data['email'])
            ->first();

        if ($sudah) {
            return back()
                ->withInput()
                ->withErrors([
                    'nisn' => "NISN/email ini sudah terdaftar dengan nomor {$sudah->nomor}.",
                ]);
        }

        // Simpan berkas
        $berkas = [];
        foreach (array_keys(Pendaftar::BERKAS) as $field) {
            if ($request->hasFile($field)) {
                $berkas[$field] = $request->file($field)->store('berkas', 'public');
            }
        }

        $pendaftar = DB::transaction(function () use ($data, $berkas) {
            $tahun = Sekolah::tahunAjaran();   // 2027/2028

            // Buat akun peserta agar bisa masuk dashboard
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name'     => $data['nama'],
                    'role'     => User::ROLE_PESERTA,
                    'password' => Hash::make($data['password']),
                ]
            );

            return Pendaftar::create([
                'nomor'         => Pendaftar::nomorBaru($tahun),
                'tahun_ajaran'  => $tahun,
                'nama'          => $data['nama'],
                'nisn'          => $data['nisn'],
                'email'         => $data['email'],
                'telepon'       => $data['telepon'],
                'jenis_kelamin' => $data['jenis_kelamin'],
                'sekolah_asal'  => $data['sekolah_asal'],
                'alamat'        => $data['alamat'],
                'jurusan'       => $data['jurusan'],
                'jalur'         => $data['jalur'],
                'status'        => 'menunggu',
                'user_id'       => $user->id,
            ] + $berkas);
        });

        return redirect()
            ->route('daftar.sukses', $pendaftar->nomor)
            ->with('success', 'Pendaftaran berhasil dikirim.');
    }

    /** Halaman bukti pendaftaran */
    public function sukses(string $nomor)
    {
        $pendaftar = Pendaftar::where('nomor', $nomor)->firstOrFail();

        return view('daftar-sukses', ['pendaftar' => $pendaftar]);
    }
}
