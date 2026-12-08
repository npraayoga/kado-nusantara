# Kado Nusantara

Toko online hampers dan kue UMKM lokal untuk musim akhir tahun, dengan rekomendasi produk berdasarkan histori pembelian.
Tugas Akhir Pemrograman Web Lanjut, Gasal 2026/2027 (soal no. 2). Acuan lengkap: [`docs/PRD_Kado_Nusantara.md`](docs/PRD_Kado_Nusantara.md).

Stack: HTML, CSS, JavaScript (tanpa framework), PHP 8.3, MySQL/MariaDB (PDO). Tanpa Composer dan tanpa pustaka pihak ketiga.

**URL aplikasi online:** _(isi setelah deploy)_

## Akun demo

Data demo sudah berisi 30 produk, 92 pesanan historis, dan akun berikut. **Kata sandi semua akun: `Demo12345`** (wajib diganti sebelum URL dibagikan secara luas).

| Peran | Email | Catatan |
|---|---|---|
| Admin | `admin@kadonusantara.test` | Membuka `/admin` setelah masuk |
| Pelanggan | `sari@contoh.test` | Pernah membeli nastar dan madu, jadi beranda menampilkan "Pilihan untuk Anda" |
| Pelanggan | `budi@contoh.test` | Pernah membeli kopi dan cokelat |

Mendaftar akun baru lewat `/daftar` menghasilkan pelanggan tanpa riwayat (beranda menampilkan "Paling banyak dipesan").

## Menjalankan di komputer sendiri

1. Aktifkan PHP 8.3 dan MySQL/MariaDB (misalnya lewat Laragon).
2. Buat basis data kosong `kado_nusantara` (charset `utf8mb4`), lalu impor berurutan:
   ```
   mysql -u root kado_nusantara < database/skema.sql
   mysql -u root kado_nusantara < database/data_awal.sql
   ```
3. Salin `config/basis_data.contoh.php` menjadi `config/basis_data.php`, isi kredensial.
4. Jalankan `php -S localhost:8000 router_dev.php`, lalu buka http://localhost:8000.

## Pemeriksaan

```
find . -name "*.php" -not -path "./.git/*" -print0 | xargs -0 -n1 php -l   # sintaks
php tools/cek_arsitektur.php                                               # aturan lapisan, SQL, strict_types
php tools/uji_rekomendasi.php                                              # uji logika rekomendasi
```

Hasil pengujian penerimaan (PRD Bagian 15): [`docs/hasil_uji.md`](docs/hasil_uji.md).

## Struktur proyek

Clean Architecture dengan arah ketergantungan ke dalam: **Presentasi → Aplikasi → Domain ← Infrastruktur**.

```
index.php, router_dev.php, .htaccess
config/        pengaturan aplikasi, rute, kredensial basis data (basis_data.php tidak masuk Git)
database/      skema.sql, data_awal.sql, pembuat_data_demo.php
tools/         cek_arsitektur.php, uji_rekomendasi.php, pembuat_gambar_bawaan.php
docs/          PRD, diagram, laporan, keputusan.md, hasil_uji.md
public/        aset (css, js, font, gambar) dan unggahan admin
src/
  Domain/         entitas, nilai (enum), layanan murni, antarmuka repositori
  Aplikasi/       kasus penggunaan (satu kelas satu metode jalankan) dan kontrak
  Infrastruktur/  PDO, sesi, berkas, hash, CSRF
  Presentasi/     pengendali, validasi permintaan, penjaga (CSRF/login/admin), templat
  Bootstrap/      autoload manual, kontainer dependensi, alur permintaan
```

## Logika rekomendasi

Pendekatan: **item-based co-purchase**, bentuk sederhana dari item-to-item collaborative filtering.
Pesanan valid = status `dibayar`, `diproses`, `dikirim`, `selesai`. Untuk dua produk P dan Q, `co(P,Q)` adalah jumlah pesanan valid yang memuat keduanya.

- **"Sering dibeli bersama"** (halaman detail produk P): skor tiap produk Q adalah `co(P,Q)`. Diurutkan menurun; seri diurutkan total terjual lalu id. Diambil 4 teratas yang aktif dan berstok; bila kurang, dilengkapi produk terlaris sekategori, lalu terlaris global.
- **"Pilihan untuk Anda"** (beranda): H = produk yang pernah dibeli pelanggan. Skor Q (Q tidak ada di H) = jumlah `co(P,Q)` untuk semua P di H. Pelanggan tanpa riwayat atau pengunjung melihat produk terlaris ("Paling banyak dipesan").
- Produk yang sedang dilihat atau sudah pernah dibeli tidak pernah direkomendasikan; hasil selalu 4 produk dan deterministik.

Perhitungan `co(P,Q)` dilakukan di SQL (self-join `item_pesanan`), sedangkan penggabungan skor, pengurutan, dan fallback adalah logika PHP murni di `src/Domain/Layanan/PenyusunRekomendasi.php`, sehingga bisa diuji tanpa basis data (`tools/uji_rekomendasi.php` mereproduksi contoh hitungan di PRD).

**Keterbatasan:** cold start (produk atau pelanggan baru belum punya data), bias ke produk populer, tidak memperhitungkan waktu maupun kuantitas, dan tidak mempelajari bobot pengguna. Tanpa cache pada versi ini; cache hasil rekomendasi adalah pengembangan lanjutan yang wajar.

## Deploy ke InfinityFree

Batasan hosting yang memengaruhi desain: tanpa SSH, berkas PHP/JS maksimal 1 MB, berkas lain maksimal 10 MB, semua berkas harus di dalam `htdocs`, host MySQL bukan `localhost`.

1. Buat akun hosting dan subdomain gratis; pilih PHP 8.3.
2. Di panel, buat basis data MySQL dan catat host, nama basis data, pengguna, dan kata sandinya.
3. Buka phpMyAdmin pada basis data itu, lalu impor `database/skema.sql`, kemudian `database/data_awal.sql`.
4. Unggah isi proyek ke `htdocs/` lewat FTP atau File Manager. **Cukup**: `index.php`, `.htaccess`, `config/`, `src/`, `public/`. Tidak perlu `.git`, `docs/`, `tools/`, `database/`, `router_dev.php`, dan `config/basis_data.php` lokal.
5. Di server, buat `config/basis_data.php` dari `basis_data.contoh.php` dan isi kredensial dari langkah 2.
6. Aktifkan SSL gratis dari panel. Cookie sesi otomatis memakai atribut `Secure` saat HTTPS.
7. Pastikan folder `public/uploads/produk/` dapat ditulis: masuk sebagai admin, tambah satu produk dengan foto.
8. Ganti kata sandi akun demo bila URL akan dibagikan lebih luas, lalu tulis URL aplikasi di bagian atas README ini.

Mode galat rinci hanya aktif pada server pengembangan bawaan PHP; di hosting pesan galat selalu disembunyikan dari pengunjung dan dicatat ke log galat server.

## Foto produk

Setiap produk memakai ilustrasi bawaan di `public/assets/images/produk/{slug}.svg` (dibuat oleh `tools/pembuat_gambar_bawaan.php`).
Untuk memakai foto sendiri, letakkan berkas `{slug}.jpg` dengan nama yang sama di folder itu; foto otomatis menggantikan ilustrasi tanpa mengubah kode. Foto yang diunggah lewat admin disimpan di `public/uploads/produk/`.
