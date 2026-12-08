# Catatan Keputusan

## 2026-12-09 — Penamaan folder
Folder tingkat atas dan folder aset memakai nama Inggris sesuai praktik web umum, agar lebih lazim bagi pembaca luar. Pemetaan dari PRD Bagian 12:

| PRD | Dipakai |
|---|---|
| `sumber/` | `src/` |
| `konfigurasi/` | `config/` |
| `basis_data/` | `database/` |
| `alat/` | `tools/` |
| `dokumentasi/` | `docs/` |
| `publik/` | `public/` |
| `publik/aset/{css,js,font,gambar}` | `public/assets/{css,js,fonts,images}` |
| `publik/unggahan/produk/` | `public/uploads/produk/` |

Folder namespace di dalam `src/` (`Domain/Entitas`, `Aplikasi/KasusPenggunaan`, dst.) tetap Indonesia karena harus sama dengan namespace kelas. Nama berkas, kelas, tabel, kolom, dan rute URL tetap Indonesia. Berkas PRD dipindah ke `docs/`.

## 2026-12-09 — Tambahan kecil di F0
- `src/Presentasi/Http/` (PermintaanHttp, ResponsHttp) ditambahkan agar pengendali tidak menyentuh superglobal. Folder ini tidak ada di PRD.
- Akar web = akar proyek (seperti `htdocs` InfinityFree), jadi URL aset berbentuk `/public/assets/...`.
- Templat tampilan dikecualikan dari kewajiban `declare(strict_types=1)` di cek arsitektur.
- Font DM Sans dan Fraunces (subset latin) di-host sendiri di `public/assets/fonts/`.

## 2026-12-09 — Keputusan selama F1 sampai F5

- **Alur kerja git:** setiap fitur dikerjakan di branch `fitur/...`, digabung ke `main` lokal dengan `--no-ff`. Commit tanpa baris co-author. Push dilakukan pengguna.
- **Alur UI/UX:** tidak menunggu desain terpisah. UI dikerjakan langsung dengan token PRD Bagian 10; pengguna menangkap layar (Figma extension) untuk laporan. Fokus ramah usia 18-60: ukuran huruf dasar 17px, label selalu terlihat, penanda "(wajib)" berupa teks, pesan galat berawalan "Perhatian:", tombol/tautan >= 44px, kotak "Tampilkan kata sandi".
- **Data demo:** `database/data_awal.sql` dibangkitkan oleh `pembuat_data_demo.php` (seed tetap). Berisi 30 produk, 10 akun (1 admin, 2 akun demo, 7 pelanggan pembentuk riwayat), 89 pesanan valid, 3 menunggu pembayaran, 3 dibatalkan. PRD menyebut "satu admin dan dua pelanggan"; tujuh pelanggan tambahan diperlukan agar pola "dibeli bersama" tidak terkumpul di dua akun saja. Kata sandi demo `Demo12345` ditulis di README.
- **Kunci stok:** `SELECT ... FOR UPDATE` dilakukan tanpa JOIN agar hanya baris produk yang terkunci (kunci berurutan menurut id untuk mencegah deadlock), lalu pengurangan memakai `UPDATE ... WHERE stok >= jumlah` sebagai pengaman kedua.
- **Admin menandai "Dibayar":** BR-05 mengizinkan transisi `menunggu_pembayaran` -> `dibayar` oleh admin. Agar data konsisten, pembayaran ikut ditandai `berhasil` pada transisi itu.
- **Pembatalan oleh admin** memakai kasus penggunaan `BatalkanPesanan` yang sama dengan pelanggan (dengan hak admin), sehingga pengembalian stok hanya ada di satu tempat.
- **Rute tambahan di luar tabel PRD Bagian 9:** `POST /keranjang/kosongkan` (FR-06 mensyaratkan "kosongkan keranjang").
- **Folder tambahan:** `src/Presentasi/Http/` (permintaan/respons HTTP dan `PenggunaMasuk`), `tools/uji/` (skrip uji).
- **Gambar bawaan:** foto produk belum tersedia, jadi dibuat ilustrasi SVG (`tools/pembuat_gambar_bawaan.php`). `PenyajiTampilan::urlGambar` memakai foto `.jpg` bila ada, lalu ilustrasi `.svg` dengan nama yang sama. Jalur di basis data tetap `.jpg` sesuai PRD, sehingga foto asli cukup diletakkan di folder tanpa mengubah data.
- **Mode debug:** `mode_debug` aktif otomatis hanya pada server bawaan PHP (`PHP_SAPI === 'cli-server'`), sehingga tidak ada pengaturan yang perlu diubah saat deploy.
- **Pengujian:** `KADO_NAMA_DB` (variabel lingkungan) menimpa nama basis data agar uji berjalan pada `kado_uji` tanpa menyentuh data demo.
- **`.htaccess` unggahan** hanya memakai `FilesMatch` + `Require all denied` (tanpa `RemoveHandler`/`Options`) karena dua direktif terakhir bisa menyebabkan galat 500 di hosting yang membatasi `AllowOverride`.
