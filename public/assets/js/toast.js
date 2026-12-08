// Notifikasi kecil di pojok bawah (aria-live="polite"), hilang sendiri setelah 4 detik.
// Berhenti menghitung mundur saat disorot kursor atau difokus, agar sempat dibaca/ditekan.
window.Toast = (function () {
    var DURASI = 4000;

    function tampil(pesan, opsi) {
        var wadah = document.getElementById('wadah-toast');
        if (!wadah) { return; }
        opsi = opsi || {};

        var toast = document.createElement('div');
        toast.className = 'toast' + (opsi.galat ? ' toast--galat' : '');

        var teks = document.createElement('span');
        teks.textContent = pesan;
        toast.appendChild(teks);

        if (opsi.tautan) {
            var a = document.createElement('a');
            a.href = opsi.tautan.href;
            a.textContent = opsi.tautan.teks;
            toast.appendChild(a);
        }

        var timer = null;
        function mulai() { timer = setTimeout(tutup, DURASI); }
        function henti() { clearTimeout(timer); }
        function tutup() { toast.remove(); }

        toast.addEventListener('mouseenter', henti);
        toast.addEventListener('mouseleave', mulai);
        toast.addEventListener('focusin', henti);
        toast.addEventListener('focusout', mulai);

        wadah.appendChild(toast);
        mulai();
    }

    return { tampil: tampil };
}());
