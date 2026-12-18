document.addEventListener('DOMContentLoaded', function () {
    // Konfirmasi sebelum submit (form dengan data-confirm)
    document.querySelectorAll('form[data-confirm]').forEach(function (f) {
        f.addEventListener('submit', function (ev) {
            if (!confirm(f.dataset.confirm)) ev.preventDefault();
        });
    });

    // Penghitung karakter (input dengan data-counter="idTarget")
    document.querySelectorAll('[data-counter]').forEach(function (el) {
        var target = document.getElementById(el.dataset.counter);
        if (!target) return;
        var update = function () { target.textContent = el.value.length + ' / ' + el.maxLength; };
        el.addEventListener('input', update);
        update();
    });

    // Filter cepat di tabel admin (input #cariTabel)
    var cari = document.getElementById('cariTabel');
    if (cari) {
        cari.addEventListener('input', function () {
            var q = cari.value.toLowerCase();
            document.querySelectorAll('#tabelData tbody tr').forEach(function (tr) {
                tr.style.display = tr.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none';
            });
        });
    }

    // Pratinjau gambar sebelum upload (form admin)
    var inputGambar = document.getElementById('inputGambar');
    var previewGambar = document.getElementById('previewGambar');
    if (inputGambar && previewGambar) {
        inputGambar.addEventListener('change', function () {
            var f = inputGambar.files[0];
            if (!f) { previewGambar.classList.add('d-none'); return; }
            if (f.size > 2 * 1024 * 1024) {
                alert('Ukuran gambar maksimal 2 MB.');
                inputGambar.value = '';
                previewGambar.classList.add('d-none');
                return;
            }
            previewGambar.src = URL.createObjectURL(f);
            previewGambar.classList.remove('d-none');
        });
    }

    // Alert hilang otomatis
    setTimeout(function () {
        document.querySelectorAll('.alert-dismissible').forEach(function (a) {
            if (window.bootstrap) bootstrap.Alert.getOrCreateInstance(a).close();
        });
    }, 5000);
});
