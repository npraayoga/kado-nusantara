# Kado Nusantara

Toko online hampers dan kue UMKM dengan rekomendasi produk. Tugas Akhir Pemrograman Web Lanjut (soal no. 2). Acuan lengkap: `docs/PRD_Kado_Nusantara.md`.

## Menjalankan lokal
1. PHP 8.3 dan MySQL/MariaDB aktif (Laragon).
2. Buat basis data `kado_nusantara` (utf8mb4), lalu impor: `mysql -u root kado_nusantara < database/skema.sql`.
3. Salin `config/basis_data.contoh.php` menjadi `config/basis_data.php` dan sesuaikan kredensial.
4. `php -S localhost:8000 router_dev.php` lalu buka http://localhost:8000.

## Pemeriksaan
- Sintaks: `find . -name "*.php" -not -path "./.git/*" -print0 | xargs -0 -n1 php -l`
- Arsitektur: `php tools/cek_arsitektur.php`

Bagian deploy InfinityFree dan akun demo akan dilengkapi pada fase F5.
