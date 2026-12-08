// Menambahkan kotak centang "Tampilkan kata sandi" di bawah kolom kata sandi (membantu pengguna segala usia).
(function () {
    document.querySelectorAll('input[type="password"]').forEach(function (kolom) {
        var pembungkus = kolom.closest('.bidang');
        if (!pembungkus) { return; }

        var label = document.createElement('label');
        label.className = 'bidang__tampilkan';
        var kotak = document.createElement('input');
        kotak.type = 'checkbox';
        label.appendChild(kotak);
        label.appendChild(document.createTextNode(' Tampilkan kata sandi'));
        pembungkus.appendChild(label);

        kotak.addEventListener('change', function () {
            kolom.type = kotak.checked ? 'text' : 'password';
        });
    });
}());
