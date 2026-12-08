// Tombol (-) dan (+) untuk kolom jumlah; membatasi nilai pada min/maks (stok).
// Pada form ubah-jumlah di keranjang, perubahan dikirim otomatis setelah jeda singkat.
(function () {
    document.querySelectorAll('[data-stepper]').forEach(function (stepper) {
        var angka = stepper.querySelector('input');
        var kurang = stepper.querySelector('[data-stepper-kurang]');
        var tambah = stepper.querySelector('[data-stepper-tambah]');
        if (!angka || !kurang || !tambah) { return; }

        kurang.hidden = false;
        tambah.hidden = false;

        var min = parseInt(angka.min, 10) || 0;
        var maks = parseInt(angka.max, 10) || 99;
        var form = stepper.closest('[data-ubah-otomatis]');
        var timer = null;

        function jepit() {
            var nilai = parseInt(angka.value, 10);
            if (isNaN(nilai)) { nilai = min; }
            angka.value = Math.min(Math.max(nilai, min), maks);
            kurang.disabled = parseInt(angka.value, 10) <= min;
            tambah.disabled = parseInt(angka.value, 10) >= maks;
        }

        function kirimBilaPerlu() {
            if (!form) { return; }
            clearTimeout(timer);
            timer = setTimeout(function () { form.submit(); }, 700);
        }

        kurang.addEventListener('click', function () {
            angka.value = (parseInt(angka.value, 10) || min) - 1;
            jepit();
            kirimBilaPerlu();
        });
        tambah.addEventListener('click', function () {
            angka.value = (parseInt(angka.value, 10) || min) + 1;
            jepit();
            kirimBilaPerlu();
        });
        angka.addEventListener('change', function () { jepit(); kirimBilaPerlu(); });
        jepit();
    });
}());
