// Filter katalog: terapkan otomatis saat pilihan berubah; tombol "Terapkan" tetap ada sebagai cadangan.
// Di layar sempit panel filter dilipat agar daftar produk lebih cepat terlihat.
(function () {
    var form = document.querySelector('[data-filter-otomatis]');
    if (!form) { return; }

    var waktu = null;
    function kirim() { form.submit(); }

    form.querySelectorAll('select').forEach(function (pilihan) {
        pilihan.addEventListener('change', kirim);
    });
    form.querySelectorAll('input[type="number"]').forEach(function (kolom) {
        kolom.addEventListener('input', function () {
            clearTimeout(waktu);
            waktu = setTimeout(kirim, 900); // beri waktu mengetik angka sebelum dikirim
        });
    });

    var panel = form.closest('details');
    if (panel && window.matchMedia('(max-width: 767px)').matches && !window.location.search.match(/(kategori|harga_|urut)=/)) {
        panel.open = false;
    }
}());
