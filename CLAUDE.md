# CLAUDE.md — Kado Nusantara

Proyek tugas kuliah (Pemrograman Web Lanjut): toko online UMKM dengan rekomendasi produk.
Acuan utama: `docs/PRD_Kado_Nusantara.md`. Baca PRD sebelum mulai bekerja dan ikuti fase di Bagian 13 PRD.

Ini pedoman, bukan hukum mutlak. Bila ada alasan kuat untuk menyimpang, lakukan lalu catat satu-dua kalimat di `docs/keputusan.md`.

## Stack (tetap)
HTML, CSS, JavaScript (tanpa framework, tanpa build step), PHP 8.3 (`declare(strict_types=1)`), MySQL/MariaDB via PDO. Tanpa Composer dan tanpa pustaka pihak ketiga, karena target hosting InfinityFree (tanpa SSH, berkas PHP/JS maks 1 MB, semua berkas di dalam `htdocs`).

## Tiga aturan utama

### 1. SRP (Single Responsibility Principle)
- Satu kelas punya satu alasan untuk berubah. Satu kasus penggunaan = satu kelas dengan satu metode publik `jalankan`.
- Pengendali hanya menerjemahkan permintaan HTTP ke kasus penggunaan lalu memilih templat. Tidak ada aturan bisnis dan tidak ada SQL di pengendali.
- Aturan bisnis hidup di Domain (entitas, nilai, layanan domain). SQL hanya ada di `src/Infrastruktur/BasisData`. Templat tampilan tidak berisi logika bisnis maupun query.
- Metode yang membutuhkan komentar untuk menjelaskan "bagian pertama ... bagian kedua" biasanya perlu dipecah.

### 2. Struktur berkas mengikuti Clean Architecture
Ketergantungan hanya ke dalam: **Presentasi → Aplikasi → Domain ← Infrastruktur**.
- `Domain` tidak mengimpor apa pun dari lapisan lain dan tidak memakai PDO, `$_SESSION`, atau fungsi HTTP.
- `Aplikasi` hanya mengenal `Domain` dan kontrak (interface) miliknya sendiri.
- `Infrastruktur` mengimplementasikan interface dari `Domain`/`Aplikasi` (PDO, sesi, berkas, hash).
- `Presentasi` memanggil kasus penggunaan; perakitan objek (dependency injection manual) hanya di `src/Bootstrap/Kontainer.php`.
- Struktur folder lengkap ada di PRD Bagian 12. Tambahkan berkas ke folder yang sesuai perannya, jangan membuat folder baru tanpa alasan.

### 3. Penamaan memakai Bahasa Indonesia
Berlaku untuk **kelas, interface, enum, metode, properti, variabel, parameter, konstanta, folder, berkas, nama tabel, nama kolom, rute URL, dan teks antarmuka**.
- Kelas dan berkas: `PascalCase` (`BuatPesanan.php`, `RepositoriProdukPdo.php`). Nama berkas kelas sama persis dengan nama kelas.
- Metode, properti, variabel: `camelCase` (`hitungSubtotal`, `kodePesanan`). Konstanta dan kasus enum: `PascalCase` atau `HURUF_BESAR` sesuai kebiasaan PHP (`StatusPesanan::MenungguPembayaran`).
- Folder non-kode dan berkas aset: huruf kecil, nama folder mengikuti praktik umum web dan boleh Inggris (`src/`, `config/`, `database/`, `tools/`, `docs/`, `public/assets/css/`, `public/uploads/`). Folder namespace di dalam `src/` (mis. `Domain/Entitas`) tetap Indonesia.
- Tabel dan kolom basis data: `snake_case` Indonesia (`item_pesanan`, `kata_sandi_hash`).
- Penamaan kasus penggunaan memakai kata kerja (`BuatPesanan`, `SimulasiBayar`), repositori memakai awalan `Repositori`, implementasi PDO berakhiran `Pdo`, pengendali berawalan `Pengendali`.
- Boleh tetap Inggris untuk hal yang dipaksakan bahasa/server: kata kunci PHP/HTML/CSS/JS, nama fungsi bawaan, `index.php`, `.htaccess`, header HTTP, istilah teknis baku tanpa padanan yang lazim (PDO, CSRF, JSON, AJAX, URL, SQL). Kalau ragu, pakai Indonesia.
- Komentar kode dan pesan commit juga dalam Bahasa Indonesia. Komentar menjelaskan *mengapa*, bukan mengulang apa yang sudah jelas dari kode.

## Standar secukupnya
- **Keamanan** (wajib): PDO prepared statements di semua query; `htmlspecialchars` untuk semua keluaran; token CSRF di semua POST; `password_hash`/`password_verify`; `session_regenerate_id` saat login; validasi unggahan (MIME lewat `finfo`, ukuran, nama acak); cek kepemilikan pada pesanan; kredensial tidak pernah masuk Git.
- **Integritas data:** pembuatan dan pembatalan pesanan dalam transaksi; stok dikunci dengan `SELECT ... FOR UPDATE`; tidak ada hard delete produk atau transaksi.
- **Validasi input** di server lewat kelas di `Presentasi/Permintaan`; pesan galat dalam Bahasa Indonesia yang jelas bagi pengguna awam.
- **Frontend:** ikuti Bagian 10 PRD (token warna, tipografi, aksesibilitas). Pink hanya sentuhan (tombol utama, aksen, lencana). Mobile-first, `rem` untuk ukuran huruf, target sentuh ≥ 44px, fokus keyboard terlihat. Hindari tampilan "templat AI": tanpa emoji sebagai ikon, tanpa gradien mencolok, tanpa teks sambutan berbunga-bunga.
- **Gambar:** jangan pernah menanam gambar sebagai base64. Rujuk berkas lewat path (`public/assets/images/...`), atur penempatan dan animasi lewat CSS agar gambar bisa dimasukkan belakangan.
- **JavaScript:** peningkatan progresif. Fitur inti harus tetap jalan tanpa JS; JS dipakai untuk AJAX keranjang, toast, stepper, dan filter otomatis. Satu berkas per tujuan, tanpa pustaka.
- **PHP:** gunakan fitur 8.3 secara wajar (enum, `readonly`, constructor promotion, tipe lengkap pada parameter dan return).

## Cara bekerja
- Kerjakan per fase PRD (F0 → F5). Selesaikan satu fase sebelum membuka fase berikutnya.
- Jangan menambah fitur di luar PRD (lihat "Di luar lingkup"). Fitur pendukung yang sah hanya empat yang tertulis di PRD Bagian 3.
- Untuk perubahan struktural besar (lapisan baru, perubahan skema, perubahan alur utama), ajukan rencana singkat dulu dan tunggu persetujuan. Perubahan kecil dan perbaikan bug langsung kerjakan.
- Bila kode nyata tidak cocok dengan PRD atau ada trade-off, berhenti dan tanyakan dengan pilihan A/B beserta akibatnya, jangan menebak diam-diam.
- Jangan mengklaim sesuatu "sudah berjalan" tanpa menjalankannya. Sebutkan perintah dan hasil uji yang benar-benar dijalankan.
- Commit kecil dan bermakna per unit kerja (pesan dalam Bahasa Indonesia). Jangan `git push`; push ke GitHub dilakukan pengguna.
- Jangan menyentuh data produksi: reset/impor ulang basis data hanya atas permintaan eksplisit.

## Perintah yang dipakai
- Jalankan lokal: `php -S localhost:8000 router_dev.php` (basis data MySQL lokal dari `config/basis_data.php`).
- Impor skema dan data: `mysql -u USER -p NAMA_DB < database/skema.sql` lalu `database/data_awal.sql`.
- Cek sintaks seluruh PHP: `find . -name "*.php" -not -path "./.git/*" -print0 | xargs -0 -n1 php -l`
- Cek arsitektur: jalankan skrip `tools/cek_arsitektur.php` (memastikan Domain tidak mengimpor lapisan lain dan tidak ada SQL di luar Infrastruktur).

## Definition of Done tiap fase
1. Fitur berjalan di lokal dan bisa diperagakan.
2. Semua `php -l` bersih; tidak ada peringatan PHP saat alur utama dijalankan.
3. Skenario uji penerimaan terkait (PRD Bagian 15) dicoba manual dan hasilnya dilaporkan ringkas.
4. Tidak ada pelanggaran tiga aturan utama (SRP, arsitektur, penamaan) pada berkas yang disentuh.
5. Keputusan penting dicatat di `docs/keputusan.md`.
