// Pembantu formulir: konfirmasi aksi merusak, total checkout dinamis, dan penghitung huruf kartu ucapan.
(function () {
    document.addEventListener('submit', function (event) {
        var pesan = event.target.getAttribute && event.target.getAttribute('data-konfirmasi');
        if (pesan && !window.confirm(pesan)) {
            event.preventDefault();
        }
    });

    var rupiah = function (angka) {
        return 'Rp' + String(angka).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    };

    var total = document.querySelector('[data-ringkasan-total]');
    var ongkos = document.querySelector('[data-ringkasan-ongkos]');
    if (total && ongkos) {
        var subtotal = parseInt(total.getAttribute('data-subtotal'), 10) || 0;
        document.querySelectorAll('input[name="metode_pengiriman"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                var biaya = parseInt(radio.getAttribute('data-ongkos'), 10) || 0;
                ongkos.textContent = rupiah(biaya);
                total.textContent = rupiah(subtotal + biaya);
            });
        });
    }

    var ucapan = document.getElementById('kartu_ucapan');
    if (ucapan && ucapan.maxLength > 0) {
        var penghitung = document.createElement('p');
        penghitung.className = 'bidang__bantuan';
        penghitung.setAttribute('aria-live', 'polite');
        ucapan.parentNode.appendChild(penghitung);
        var perbarui = function () {
            penghitung.textContent = ucapan.value.length + ' dari ' + ucapan.maxLength + ' karakter';
        };
        ucapan.addEventListener('input', perbarui);
        perbarui();
    }
}());
