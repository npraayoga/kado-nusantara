// Pratinjau gambar sebelum diunggah (admin). Tanpa JavaScript, unggahan tetap berfungsi.
(function () {
    document.querySelectorAll('input[type="file"][data-pratinjau]').forEach(function (kolom) {
        var wadah = document.getElementById(kolom.getAttribute('data-pratinjau'));
        if (!wadah) { return; }

        kolom.addEventListener('change', function () {
            var berkas = kolom.files && kolom.files[0];
            wadah.textContent = '';
            if (!berkas || berkas.type.indexOf('image/') !== 0) { return; }

            var img = document.createElement('img');
            img.alt = 'Pratinjau foto yang akan diunggah';
            img.width = 240;
            img.height = 180;
            img.src = URL.createObjectURL(berkas);
            img.onload = function () { URL.revokeObjectURL(img.src); };

            var teks = document.createElement('span');
            teks.className = 'teks-redup';
            teks.textContent = 'Pratinjau (' + Math.round(berkas.size / 1024) + ' KB)';
            wadah.appendChild(img);
            wadah.appendChild(teks);
        });
    });
}());
