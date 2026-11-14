<?php

/**
 * Pesan validasi dalam Bahasa Indonesia.
 * Dipakai Laravel saat aturan tertentu gagal.
 */
return [

    'required'  => 'Kolom :attribute wajib diisi.',
    'email'     => 'Kolom :attribute harus berupa alamat email yang valid.',
    'unique'    => 'Nilai :attribute sudah dipakai.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'date'      => 'Kolom :attribute bukan tanggal yang valid.',
    'url'       => 'Kolom :attribute harus berupa URL yang valid (contoh: https://…).',

    'string'   => 'Kolom :attribute harus berupa teks.',
    'integer'  => 'Kolom :attribute harus berupa angka.',
    'boolean'  => 'Kolom :attribute harus bernilai ya atau tidak.',

    'min' => [
        'numeric' => 'Kolom :attribute minimal :min.',
        'string'  => 'Kolom :attribute minimal :min karakter.',
        'file'    => 'Ukuran :attribute minimal :min kilobyte.',
        'array'   => 'Kolom :attribute minimal berisi :min item.',
    ],

    'max' => [
        'numeric' => 'Kolom :attribute maksimal :max.',
        'string'  => 'Kolom :attribute maksimal :max karakter.',
        'file'    => 'Ukuran :attribute maksimal :max kilobyte.',
        'array'   => 'Kolom :attribute maksimal berisi :max item.',
    ],

    'digits' => 'Kolom :attribute harus terdiri dari :digits angka.',

    'in'   => 'Pilihan :attribute tidak valid.',
    'file' => 'Kolom :attribute harus berupa berkas.',
    'image' => 'Kolom :attribute harus berupa gambar.',
    'mimes' => 'Kolom :attribute harus berformat: :values.',

    'attributes' => [
        'nama'          => 'nama lengkap',
        'nisn'          => 'NISN',
        'email'         => 'email',
        'telepon'       => 'nomor telepon',
        'jenis_kelamin' => 'jenis kelamin',
        'sekolah_asal'  => 'sekolah asal',
        'alamat'        => 'alamat',
        'jurusan'       => 'jurusan',
        'jalur'         => 'jalur pendaftaran',
        'berkas_raport' => 'berkas raport',
        'berkas_kk'     => 'berkas kartu keluarga',
        'berkas_akta'   => 'berkas akta kelahiran',
        'berkas_foto'   => 'pas foto',
        'title'         => 'judul',
        'category'      => 'kategori',
        'excerpt'       => 'ringkasan',
        'body'          => 'isi',
        'tone'          => 'warna kartu',
        'password'      => 'kata sandi',
        'image'         => 'gambar',
        'link_url'      => 'tautan',
        'published_at'  => 'tanggal terbit',
    ],

];
