// Tambah ke keranjang tanpa memuat ulang halaman (AJAX). Tanpa JavaScript, form tetap dikirim biasa.
(function () {
    function perbaruiAngka(jumlah) {
        document.querySelectorAll('[data-jumlah-keranjang]').forEach(function (el) {
            el.textContent = jumlah;
        });
    }

    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!form.matches || !form.matches('[data-ajax-keranjang]')) { return; }
        event.preventDefault();

        var tombol = form.querySelector('button[type="submit"]');
        if (tombol) { tombol.disabled = true; }

        fetch(form.action, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'fetch' },
            body: new FormData(form),
            credentials: 'same-origin'
        }).then(function (respons) {
            return respons.json().catch(function () { return { berhasil: false, pesan: 'Terjadi kesalahan. Coba lagi.' }; });
        }).then(function (data) {
            if (data.berhasil) {
                perbaruiAngka(data.jumlahKeranjang);
                window.Toast.tampil(data.pesan, { tautan: { href: '/keranjang', teks: 'Lihat keranjang' } });
            } else {
                window.Toast.tampil(data.pesan, { galat: true });
            }
        }).catch(function () {
            window.Toast.tampil('Tidak bisa terhubung. Periksa koneksi internet Anda.', { galat: true });
        }).then(function () {
            if (tombol) { tombol.disabled = false; }
        });
    });
}());
