<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Attempt extends Model
{
    protected $fillable = [
        'user_id', 'assessment_id', 'mulai_at', 'selesai_at',
        'status', 'skor', 'benar', 'total_soal', 'soal_ids', 'opsi_seed', 'profil',
    ];

    protected $casts = [
        'mulai_at'   => 'datetime',
        'selesai_at' => 'datetime',
        'profil'     => 'array',
        'soal_ids'   => 'array',
        'opsi_seed'  => 'array',
    ];

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    /* ---------------- Pengacakan ---------------- */

    /**
     * Undi soal & urutan opsi untuk percobaan ini.
     * Disimpan agar urutannya tetap sama setiap kali peserta kembali.
     */
    public function undi(): void
    {
        $a = $this->assessment;

        // Sudah pernah diundi -> jangan undi ulang.
        // CATATAN: jangan ikut memeriksa opsi_seed, karena asesmen skala
        // (Minat & Bakat) memang tidak mengacak opsi sehingga nilainya null.
        // Kalau opsi_seed ikut dicek, soal akan diundi ulang setiap request.
        if (is_array($this->soal_ids) && count($this->soal_ids) > 0) {
            return;
        }

        // 1. pilih soal — HANYA yang aktif, agar soal yang dinonaktifkan
        //    panitia tidak ikut terundi ke peserta baru.
        $semua = $a->soalAktif()->pluck('id')->all();

        if (empty($semua)) {
            return;
        }

        if ($a->acak_soal) {
            shuffle($semua);
        }

        $soalIds = array_slice($semua, 0, $a->jumlah_soal);

        // 2. tentukan urutan opsi tiap soal (hanya asesmen pilihan ganda)
        $seed = [];
        if ($a->acak_opsi && ! $a->is_skala) {
            foreach ($soalIds as $qid) {
                $q = Question::find($qid);
                if (! $q || ! is_array($q->opsi) || count($q->opsi) < 2) {
                    continue;
                }

                $kunci = range(0, count($q->opsi) - 1);
                shuffle($kunci);
                $seed[$qid] = $kunci;   // urutan indeks opsi
            }
        }

        $this->update([
            'soal_ids'   => array_values($soalIds),
            'opsi_seed'  => $seed ?: null,
            'total_soal' => count($soalIds),
        ]);
    }

    /** Soal yang ditampilkan, sesuai urutan undian */
    public function soalTerpilih(): Collection
    {
        $ids = $this->soal_ids ?: $this->assessment->questions()->pluck('id')->all();

        $soal = Question::whereIn('id', $ids)->get()->keyBy('id');

        return collect($ids)->map(fn ($id) => $soal->get($id))->filter()->values();
    }

    /**
     * Opsi sebuah soal dalam urutan teracak, dilabeli ulang A/B/C/D.
     * Mengembalikan [['kode'=>'A','teks'=>...,'asli'=>'C'], ...]
     */
    public function opsiTampil(Question $q): array
    {
        $opsi = $q->opsiList();

        if (! $opsi) {
            return [];
        }

        $urutan = $this->opsi_seed[$q->id] ?? null;

        if (is_array($urutan)) {
            $diurut = [];
            foreach ($urutan as $idx) {
                if (isset($opsi[$idx])) {
                    $diurut[] = $opsi[$idx];
                }
            }
            // jaga-jaga bila data berubah
            if (count($diurut) === count($opsi)) {
                $opsi = $diurut;
            }
        }

        $hasil = [];
        foreach ($opsi as $i => $o) {
            // Opsi disimpan sebagai daftar teks sederhana:
            //   ['Rp6.000', 'Rp8.000', ...]      (soal pilihan ganda)
            //   [['kode'=>'A','teks'=>'...'], ..] (bentuk lama, tetap didukung)
            //
            // Sebelumnya fungsi ini selalu memperlakukan opsi sebagai array
            // [kode, teks], sehingga string seperti "Rp8.000" diambil
            // huruf pertama saja -> opsi tampil sebagai "R".
            if (is_array($o)) {
                $teks = $o['teks'] ?? $o[1] ?? '';
                $asli = $o['asli'] ?? $o[0] ?? $teks;
            } else {
                $teks = (string) $o;
                $asli = (string) $o;
            }

            $hasil[] = [
                'kode' => chr(65 + $i),   // label tampil: A/B/C/D
                'teks' => $teks,
                'asli' => $asli,          // dipakai saat menyimpan jawaban
            ];
        }

        return $hasil;
    }

    /* ---------------- Waktu ---------------- */

    public function sisaDetik(): int
    {
        $batas = $this->mulai_at->copy()->addMinutes($this->assessment->durasi_menit);
        return max(0, (int) now()->diffInSeconds($batas, false));
    }

    public function getSisaFormatAttribute(): string
    {
        $s = $this->sisaDetik();
        return sprintf('%02d:%02d', intdiv($s, 60), $s % 60);
    }

    public function getTerjawabAttribute(): int
    {
        return $this->answers()->whereNotNull('jawaban')->count();
    }
}
