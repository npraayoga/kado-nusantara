// Menu kategori: di layar sempit disembunyikan di balik tombol "Menu".
// Tanpa JavaScript, daftar kategori tetap tampil penuh.
(function () {
    var tombol = document.querySelector('.nav-kategori__tombol');
    var daftar = document.getElementById('daftar-kategori');
    if (!tombol || !daftar) { return; }

    var layarSempit = window.matchMedia('(max-width: 767px)');

    function atur() {
        if (layarSempit.matches) {
            tombol.hidden = false;
            var terbuka = tombol.getAttribute('aria-expanded') === 'true';
            daftar.hidden = !terbuka;
        } else {
            tombol.hidden = true;
            daftar.hidden = false;
        }
    }

    tombol.addEventListener('click', function () {
        var terbuka = tombol.getAttribute('aria-expanded') === 'true';
        tombol.setAttribute('aria-expanded', terbuka ? 'false' : 'true');
        atur();
    });

    layarSempit.addEventListener('change', atur);
    atur();
}());
