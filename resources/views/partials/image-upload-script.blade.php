<script>
(function () {
    document.querySelectorAll('[data-imgfield]').forEach(function (field) {
        var drop    = field.querySelector('[data-imgdrop]');
        var input   = field.querySelector('[data-imginput]');
        var empty   = field.querySelector('[data-imgempty]');
        var preview = field.querySelector('[data-imgpreview]');
        var img     = field.querySelector('[data-imgpreview-img]');
        var nameEl  = field.querySelector('[data-imgname]');
        var sizeEl  = field.querySelector('[data-imgsize]');
        var browse  = field.querySelector('[data-imgbrowse]');
        var removeChk = field.querySelector('input[name="remove_image"]');

        if (!drop || !input) return;

        function human(b) {
            if (b < 1024) return b + ' B';
            if (b < 1048576) return (b / 1024).toFixed(0) + ' KB';
            return (b / 1048576).toFixed(1) + ' MB';
        }

        function show(file) {
            if (!file || !/^image\//.test(file.type)) return;
            var r = new FileReader();
            r.onload = function (e) {
                img.src = e.target.result;
                if (nameEl) nameEl.textContent = file.name;
                if (sizeEl) sizeEl.textContent = human(file.size);
                if (empty)   empty.hidden = true;
                if (preview) preview.hidden = false;
                if (browse)  browse.textContent = 'Ganti gambar';
            };
            r.readAsDataURL(file);
            if (removeChk) removeChk.checked = false;
        }

        input.addEventListener('change', function () {
            if (input.files && input.files[0]) show(input.files[0]);
        });

        ['dragenter', 'dragover'].forEach(function (ev) {
            drop.addEventListener(ev, function (e) {
                e.preventDefault();
                drop.classList.add('is-over');
            });
        });
        ['dragleave', 'drop'].forEach(function (ev) {
            drop.addEventListener(ev, function (e) {
                e.preventDefault();
                drop.classList.remove('is-over');
            });
        });
        drop.addEventListener('drop', function (e) {
            var f = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
            if (f) { input.files = e.dataTransfer.files; show(f); }
        });

        if (browse) {
            browse.addEventListener('click', function (e) {
                e.preventDefault();
                input.click();
            });
        }

        if (removeChk) {
            removeChk.addEventListener('change', function () {
                if (removeChk.checked) {
                    if (img) img.src = '';
                    if (preview) preview.hidden = true;
                    if (empty) empty.hidden = false;
                    input.value = '';
                    if (browse) browse.textContent = 'Pilih gambar';
                }
            });
        }
    });
})();
</script>
