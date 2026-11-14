<script>
(function () {
    var lb = document.getElementById('berkasLightbox');
    if (!lb) return;

    var img     = document.getElementById('lbImg');
    var pdf     = document.getElementById('lbPdf');
    var lbTitle = document.getElementById('lbTitle');
    var lbName  = document.getElementById('lbName');
    var lbOpen  = document.getElementById('lbOpen');
    var counter = document.getElementById('lbCounter');

    var data = [];
    var idx  = 0;

    document.querySelectorAll('.js-berkas-open').forEach(function (btn) {
        data.push({
            url:   btn.dataset.url,
            label: btn.dataset.label,
            name:  btn.dataset.name,
            isImg: btn.dataset.img === '1'
        });
    });

    function render(i) {
        if (!data.length) return;
        idx = (i + data.length) % data.length;

        var d = data[idx];
        lbTitle.textContent = d.label;
        lbName.textContent  = d.name;
        lbOpen.href         = d.url;
        counter.textContent = (idx + 1) + ' / ' + data.length;

        if (d.isImg) {
            img.hidden = false;
            pdf.hidden = true;
            img.src = d.url;
            img.alt = d.label;
            pdf.src = '';
        } else {
            img.hidden = true;
            img.src = '';
            pdf.hidden = false;
            pdf.src = d.url;
        }
    }

    function open(i) {
        render(i);
        lb.hidden = false;
        document.body.style.overflow = 'hidden';
        document.addEventListener('keydown', onKey);
    }

    function close() {
        lb.hidden = true;
        img.src = '';
        pdf.src = '';
        document.body.style.overflow = '';
        document.removeEventListener('keydown', onKey);
    }

    function onKey(e) {
        if (e.key === 'Escape')     { close(); }
        if (e.key === 'ArrowLeft')  { render(idx - 1); }
        if (e.key === 'ArrowRight') { render(idx + 1); }
    }

    document.querySelectorAll('.js-berkas-open').forEach(function (btn) {
        btn.addEventListener('click', function () {
            open(parseInt(btn.dataset.index || '0', 10));
        });
    });

    lb.querySelectorAll('[data-lb-close]').forEach(function (el) {
        el.addEventListener('click', close);
    });

    var prev = lb.querySelector('[data-lb-prev]');
    var next = lb.querySelector('[data-lb-next]');
    if (prev) prev.addEventListener('click', function () { render(idx - 1); });
    if (next) next.addEventListener('click', function () { render(idx + 1); });

    // klik area gelap di luar frame
    lb.addEventListener('click', function (e) {
        if (e.target === lb || e.target.classList.contains('lightbox__stage')) close();
    });

    // geser (mobile)
    var sx = 0;
    var stage = lb.querySelector('.lightbox__stage');
    if (stage) {
        stage.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, {passive:true});
        stage.addEventListener('touchend', function (e) {
            var dx = e.changedTouches[0].clientX - sx;
            if (Math.abs(dx) > 60) render(idx + (dx < 0 ? 1 : -1));
        }, {passive:true});
    }
})();
</script>