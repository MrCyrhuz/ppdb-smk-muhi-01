<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $a->nama }} — SPMB SMK Muhammadiyah 01</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="exam-body">

{{-- ==================== HEADER ==================== --}}
<header class="exam-head">
    <div class="exam-head__inner">
        <div class="exam-head__left">
            <span class="exam-head__logo">
                <img src="{{ asset('images/logo.png') }}" alt="">
            </span>
            <span>
                <span class="exam-head__title">{{ $a->nama }}</span>
                <span class="exam-head__sub">
                    {{ $a->deskripsi }}
                    @if ($a->acak_soal)
                        &middot; {{ $soal->count() }} soal acak dari {{ $a->questions()->count() }}
                    @endif
                </span>
            </span>
        </div>

        <div class="exam-head__right">
            <div class="exam-timer" data-sisa="{{ $attempt->sisaDetik() }}" id="timerBox">
                <span class="exam-timer__label">Sisa waktu</span>
                <span class="exam-timer__value" id="timer">{{ $sisa }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="exam-head__exit"
                  onsubmit="return confirm('Keluar dari ujian? Jawaban yang sudah disimpan tetap tersimpan.')">
                @csrf
                <button type="submit" class="btn btn--outline-soft btn--sm">Keluar</button>
            </form>
        </div>
    </div>

    <div class="exam-progress">
        <div class="exam-progress__bar">
            <span id="progressBar" style="width:{{ $progress }}%"></span>
        </div>
        <span class="exam-progress__text">
            Soal <strong id="curNo">{{ $pos }}</strong> dari {{ $soal->count() }}
            &bull; <span id="answeredCount">{{ $terjawab }}</span> terjawab
        </span>
    </div>
</header>

{{-- ==================== SOAL ==================== --}}
<main class="exam-main">
    <div class="exam-main__inner">
        <div class="exam-layout">

            <section class="exam-card">
                <div class="exam-card__head">
                    <span class="exam-card__no">Soal {{ $pos }}</span>
                    <span class="exam-card__of">/ {{ $soal->count() }}</span>
                </div>

                <h1 class="exam-question">{{ $q->teks }}</h1>

                <form class="exam-options" id="examForm" data-qid="{{ $q->id }}"
                      data-terpilih="{{ $jawab[$q->id] ?? '' }}">
                    @if ($a->is_skala)
                        @foreach ($skala as [$val, $label])
                            <label class="exam-option exam-option--scale">
                                <input type="radio" name="jawaban" value="{{ $val }}"
                                       @checked(($jawab[$q->id] ?? null) === $val)>
                                <span class="exam-option__key">{{ $val }}</span>
                                <span class="exam-option__label">{{ $label }}</span>
                            </label>
                        @endforeach
                    @else
                        @foreach ($opsi as $o)
                            <label class="exam-option">
                                <input type="radio" name="jawaban" value="{{ $o['asli'] }}"
                                       @checked(($jawab[$q->id] ?? null) === $o['asli'])>
                                <span class="exam-option__key">{{ $o['kode'] }}</span>
                                <span class="exam-option__label">{{ $o['teks'] }}</span>
                            </label>
                        @endforeach
                    @endif
                </form>

                <div class="exam-card__actions">
                    @if ($pos > 1)
                        <a href="?no={{ $pos - 1 }}" class="btn btn--outline-soft">&larr; Sebelumnya</a>
                    @else
                        <span class="btn btn--outline-soft is-disabled" aria-disabled="true">&larr; Sebelumnya</span>
                    @endif

                    @if ($pos < $soal->count())
                        <a href="?no={{ $pos + 1 }}" class="btn btn--teal">Berikutnya &rarr;</a>
                    @else
                        <button type="button" class="btn btn--teal js-selesai">Selesai &amp; kirim</button>
                    @endif
                </div>

                <p class="exam-saved" id="savedNote" aria-live="polite"></p>
            </section>

            {{-- Peta soal --}}
            <aside class="exam-map">
                <div class="exam-map__head">
                    <h2 class="exam-map__title">Navigasi soal</h2>
                    <span class="exam-map__legend">
                        <span class="exam-map__dot exam-map__dot--done"></span> Terjawab
                        <span class="exam-map__dot"></span> Belum
                    </span>
                </div>

                <div class="exam-map__grid">
                    @foreach ($soal as $i => $s)
                        <a href="?no={{ $i + 1 }}"
                           class="exam-map__cell
                                  {{ ! empty($jawab[$s->id]) ? 'is-done' : '' }}
                                  {{ ($i + 1) === $pos ? 'is-current' : '' }}">{{ $i + 1 }}</a>
                    @endforeach
                </div>

                <button type="button" class="btn btn--primary btn--block btn--sm mt-4 js-selesai">
                    Selesai &amp; kirim
                </button>
            </aside>

        </div>
    </div>
</main>

{{-- ==================== MODAL SELESAI ==================== --}}
<div class="exam-modal" id="modalSelesai" hidden>
    <div class="exam-modal__backdrop" data-modal-close></div>

    <div class="exam-modal__box" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div class="exam-modal__icon" id="modalIcon">
            <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path d="M9 11l3 3L22 4" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" stroke-linecap="round"/>
            </svg>
        </div>

        <h2 class="exam-modal__title" id="modalTitle">Selesaikan asesmen?</h2>
        <p class="exam-modal__desc" id="modalDesc">Periksa ringkasan jawabanmu sebelum dikirim.</p>

        <div class="exam-modal__stat">
            <div class="exam-modal__stat-row">
                <span>Terjawab</span>
                <strong id="mTerjawab">{{ $terjawab }} dari {{ $soal->count() }}</strong>
            </div>
            <div class="exam-modal__stat-row">
                <span>Belum dijawab</span>
                <strong id="mKosong">{{ count($kosong) }} soal</strong>
            </div>
            <div class="exam-modal__stat-row">
                <span>Sisa waktu</span>
                <strong id="mSisa">{{ $sisa }}</strong>
            </div>
        </div>

        <div class="exam-modal__empty" id="mEmptyBox" @if (! count($kosong)) hidden @endif>
            <p class="exam-modal__empty-title">Soal yang belum dijawab:</p>
            <div class="exam-modal__empty-list" id="mEmptyList"></div>
            <p class="exam-modal__note">Klik nomor untuk kembali mengerjakan.</p>
        </div>

        <div class="exam-modal__warn" id="mWarn" @if (! count($kosong)) hidden @endif>
            Jawaban yang belum diisi akan dihitung <strong>salah</strong>.
        </div>

        <div class="exam-modal__actions">
            <button type="button" class="btn btn--outline-soft" id="mPeriksaLagi" data-modal-close>Periksa lagi</button>
            <form method="POST" action="{{ route('asesmen.selesai', $a->kode) }}" id="formSelesai">
                @csrf
                <button type="submit" class="btn btn--teal" id="btnKirim">Ya, kirim jawaban</button>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    var form  = document.getElementById('examForm');
    var bar   = document.getElementById('progressBar');
    var cnt   = document.getElementById('answeredCount');
    var note  = document.getElementById('savedNote');
    var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    var url   = "{{ route('asesmen.simpan', $a->kode) }}";

    var prevAnswer = form.getAttribute('data-terpilih') || '';
    var saving = false;

    /* ---------- reaksi visual ---------- */
    function tandaiReaksi(label, jenis) {
        label.classList.remove('is-picked', 'is-changed', 'is-failed');
        void label.offsetWidth;
        label.classList.add(jenis === 'gagal' ? 'is-failed'
                          : jenis === 'ubah' ? 'is-changed'
                          : 'is-picked');
        setTimeout(function () {
            label.classList.remove('is-picked', 'is-changed', 'is-failed');
        }, 900);
    }

    function tandaiTerpilih(nilai) {
        form.querySelectorAll('.exam-option').forEach(function (opt) {
            var inp = opt.querySelector('input');
            opt.classList.toggle('is-selected', !!inp && inp.value === nilai);
        });
    }
    tandaiTerpilih(prevAnswer);

    function pesan(teks, jenis) {
        if (!note) return;
        note.className = 'exam-saved' + (jenis ? ' exam-saved--' + jenis : '');
        note.textContent = teks;
        clearTimeout(pesan._t);
        pesan._t = setTimeout(function () {
            note.textContent = '';
            note.className = 'exam-saved';
        }, 2000);
    }

    /* ---------- simpan jawaban ---------- */
    form.querySelectorAll('input[type=radio]').forEach(function (inp) {
        inp.addEventListener('change', function () {
            var label  = inp.closest('.exam-option');
            var diubah = prevAnswer !== '' && prevAnswer !== inp.value;

            if (label) tandaiReaksi(label, diubah ? 'ubah' : 'baru');
            pesan(diubah ? 'Jawaban diubah' : 'Jawaban dipilih', diubah ? 'ubah' : 'baru');

            var body = new URLSearchParams();
            body.append('question_id', form.dataset.qid);
            body.append('jawaban', inp.value);
            body.append('_token', token);

            saving = true;

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: body.toString()
            })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                saving = false;
                if (!d.ok) {
                    if (d.habis) location.reload();
                    if (label) tandaiReaksi(label, 'gagal');
                    tandaiTerpilih(prevAnswer);
                    pesan('Gagal menyimpan', 'gagal');
                    return;
                }
                prevAnswer = inp.value;
                form.setAttribute('data-terpilih', inp.value);
                tandaiTerpilih(inp.value);
                if (bar) bar.style.width = d.progress + '%';
                if (cnt) cnt.textContent = d.terjawab;

                document.querySelectorAll('.exam-map__cell.is-current').forEach(function (c) {
                    c.classList.add('is-done');
                });
            })
            .catch(function () {
                saving = false;
                if (label) tandaiReaksi(label, 'gagal');
                pesan('Gagal menyimpan — periksa koneksi', 'gagal');
            });
        });
    });

    /* ---------- modal selesai ---------- */
    var modal = document.getElementById('modalSelesai');

    function bukaModal() {
        if (!modal) return;
        var cells   = Array.prototype.slice.call(document.querySelectorAll('.exam-map__cell'));
        var belum   = cells.filter(function (c) { return !c.classList.contains('is-done'); });
        var dijawab = cells.length - belum.length;

        var elT = document.getElementById('mTerjawab');
        if (elT) elT.textContent = dijawab + ' dari ' + cells.length;

        var elK = document.getElementById('mKosong');
        if (elK) {
            elK.textContent = belum.length + ' soal';
            elK.classList.toggle('is-warn', belum.length > 0);
        }

        var list = document.getElementById('mEmptyList');
        if (list) {
            list.innerHTML = '';
            belum.forEach(function (c) {
                var a = document.createElement('a');
                a.href = '?no=' + c.textContent.trim();
                a.className = 'exam-modal__chip';
                a.textContent = c.textContent.trim();
                a.addEventListener('click', tutupModal);
                list.appendChild(a);
            });
        }

        var box  = document.getElementById('mEmptyBox');
        var warn = document.getElementById('mWarn');
        if (box)  box.hidden  = belum.length === 0;
        if (warn) warn.hidden = belum.length === 0;

        var ic = document.getElementById('modalIcon');
        if (ic) ic.classList.toggle('is-warn', belum.length > 0);

        var judul = document.getElementById('modalTitle');
        var desc  = document.getElementById('modalDesc');
        if (judul) judul.textContent = belum.length === 0 ? 'Semua soal sudah dijawab!' : 'Selesaikan asesmen?';
        if (desc)  desc.textContent  = belum.length === 0
            ? 'Jawabanmu akan dikirim dan langsung dinilai.'
            : 'Periksa ringkasan jawabanmu sebelum dikirim.';

        modal.hidden = false;
        document.body.style.overflow = 'hidden';
        document.addEventListener('keydown', escTutup);
        var b = document.getElementById('mPeriksaLagi');
        if (b) b.focus();
    }

    function tutupModal() {
        if (!modal) return;
        modal.hidden = true;
        document.body.style.overflow = '';
        document.removeEventListener('keydown', escTutup);
    }

    function escTutup(e) { if (e.key === 'Escape') tutupModal(); }

    document.querySelectorAll('.js-selesai').forEach(function (b) {
        b.addEventListener('click', bukaModal);
    });

    if (modal) {
        modal.querySelectorAll('[data-modal-close]').forEach(function (el) {
            el.addEventListener('click', tutupModal);
        });
    }

    /* ---------- overlay kirim ---------- */
    var formSelesai = document.getElementById('formSelesai');
    if (formSelesai) {
        formSelesai.addEventListener('submit', function () {
            var btn = document.getElementById('btnKirim');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner"></span> Mengirim…';
            }
            var ov = document.createElement('div');
            ov.className = 'exam-sending';
            ov.innerHTML = '<div class="exam-sending__box">'
                         + '<span class="spinner spinner--lg"></span>'
                         + '<p class="exam-sending__title">Mengirim jawaban…</p>'
                         + '<p class="exam-sending__desc">Mohon jangan tutup halaman ini.</p>'
                         + '</div>';
            document.body.appendChild(ov);
        });
    }

    /* ---------- timer ---------- */
    var box = document.getElementById('timerBox');
    var el  = document.getElementById('timer');
    if (!box || !el) return;

    var left = parseInt(box.getAttribute('data-sisa'), 10);
    if (isNaN(left)) left = 0;

    function paint() {
        var m = Math.floor(left / 60), s = left % 60;
        el.textContent = (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
        box.classList.toggle('is-low', left <= 300);
    }
    paint();

    var t = setInterval(function () {
        left--;
        if (left <= 0) {
            clearInterval(t);
            el.textContent = '00:00';
            var ov = document.createElement('div');
            ov.className = 'exam-sending';
            ov.innerHTML = '<div class="exam-sending__box">'
                         + '<span class="spinner spinner--lg"></span>'
                         + '<p class="exam-sending__title">Waktu habis</p>'
                         + '<p class="exam-sending__desc">Jawaban dikirim otomatis…</p>'
                         + '</div>';
            document.body.appendChild(ov);
            setTimeout(function () {
                var f = document.getElementById('formSelesai');
                if (f) f.submit();
            }, 900);
            return;
        }
        paint();
    }, 1000);
})();
</script>
</body>
</html>
