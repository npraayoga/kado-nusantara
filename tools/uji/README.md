# Skrip uji

Skrip ini dipakai untuk membuktikan skenario penerimaan PRD Bagian 15 (lihat `docs/hasil_uji.md`).
Semuanya dijalankan pada **basis data uji terpisah** agar data demo asli tidak berubah:

```
mysql -u root -e "CREATE DATABASE kado_uji CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u root kado_uji < database/skema.sql
mysql -u root kado_uji < database/data_awal.sql
KADO_NAMA_DB=kado_uji php -S localhost:8001 router_dev.php     # terminal terpisah
```

| Skrip | Isi |
|---|---|
| `uji_alur_pelanggan.sh` | keranjang, batas stok, checkout, bayar dua kali, batal, akses pesanan orang lain |
| `uji_stok_bersamaan.sh` | dua sesi berebut stok terakhir (T-10) |
| `uji_alur_admin.sh` | akses admin, unggah gambar (termasuk yang berbahaya), stok, nonaktif, siklus status pesanan |
| `uji_keamanan_dan_akun.sh` | filter gabungan, redirect setelah login, pelanggan baru, injeksi SQL/XSS |
| `uji_browser.js` | perilaku browser nyata lewat Chrome DevTools Protocol: AJAX + toast, stepper, filter otomatis, menu, lebar layar, keyboard (butuh Node 22+ dan Chrome) |

Skrip menambah data (pesanan, produk uji) di `kado_uji`; buat ulang basis data uji bila ingin mengulang dari awal.
Uji logika rekomendasi (tanpa server): `KADO_NAMA_DB=kado_uji php tools/uji_rekomendasi.php`.
