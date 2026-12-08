# PRD — Kado Nusantara (E-Commerce UMKM dengan Rekomendasi Produk)

> Dokumen ini dipakai sebagai acuan implementasi bersama Claude Code.
> Tugas Akhir Pemrograman Web Lanjut, Gasal 2026/2027 — Soal No. 2 (bobot 20%).
> Stack: HTML, CSS, JavaScript, PHP 8.3, MySQL. Hosting: InfinityFree.
> Dokumen pendamping: `Analisis_dan_Perancangan_Sistem_Kado_Nusantara.docx` (analisis kebutuhan, UML, ERD) dan `CLAUDE.md` (aturan penulisan kode).

---

## 1. Ringkasan

**Kado Nusantara** adalah toko online hampers dan kue UMKM lokal untuk musim akhir tahun (Natal, Tahun Baru, Harbolnas 12.12). Pelanggan menelusuri katalog, memasukkan produk ke keranjang, checkout, dan mensimulasikan pembayaran. Sistem merekomendasikan produk berdasarkan perilaku pembelian (histori pesanan). Admin mengelola produk, stok, dan pesanan.

**Alasan tema:** hampers adalah produk gabungan beberapa item, sehingga pola "produk yang dibeli bersama" alami muncul dan rekomendasi berbasis histori pembelian terlihat bermakna saat didemokan. Riset tren akhir tahun 2026 ada di dokumen analisis (Bab 1).

**Tujuan produk (untuk penilaian tugas):**
1. Memenuhi 5 butir requirement soal (a–e) secara lengkap dan bisa didemokan online.
2. Logika rekomendasi sederhana, transparan, dan bisa dijelaskan secara tertulis.
3. Kode terstruktur (Clean Architecture, SRP), diunggah ke GitHub, berjalan di InfinityFree.

## 2. Keterlacakan Requirement Soal

| Butir soal | Isi | Requirement di PRD |
|---|---|---|
| a | Katalog produk dengan pencarian dan filter | FR-01 s.d. FR-05 |
| b | Keranjang belanja, checkout, simulasi pembayaran | FR-06 s.d. FR-10 (prasyarat: FR-11, FR-12) |
| c | Rekomendasi sederhana berbasis perilaku (histori pembelian) | FR-13 s.d. FR-15 |
| d | Manajemen produk, stok, pesanan (Admin) | FR-16 s.d. FR-19 |
| e | Tampilan responsif (CSS) dan user-friendly | NFR-01, NFR-02 |
| Output | Aplikasi online, kode sumber, desain UI/UX, penjelasan logika rekomendasi | Bagian 14 (deployment), Bagian 10 (UI), Bagian 6 (logika rekomendasi) |

## 3. Lingkup

**Masuk lingkup (wajib):** semua FR-01 s.d. FR-19 dan NFR.

**Fitur pendukung (sengaja dibatasi, hanya 4):**
1. Dashboard admin ringkas (FR-16): jumlah pesanan per status, total penjualan pesanan valid, daftar stok menipis.
2. Lencana kecil di kartu produk: "Terlaris" dan "Stok menipis".
3. Kartu ucapan: satu kolom teks opsional pada checkout (sesuai tema hampers).
4. Ongkos kirim flat per metode pengiriman (Reguler/Ekspres) agar total pesanan realistis.

**Di luar lingkup (jangan dikerjakan):** payment gateway nyata, pengiriman email/WhatsApp, kupon/voucher, ulasan/rating, wishlist, multi-bahasa, multi-admin dengan hak akses berlapis, laporan ekspor, integrasi kurir, pembatalan otomatis pesanan kedaluwarsa (butuh cron), refund, mode gelap, PWA.

## 4. Pengguna dan Peran

| Aktor | Deskripsi | Hak akses |
|---|---|---|
| Pengunjung | Belum login | Lihat beranda, katalog, detail, rekomendasi; kelola keranjang (sesi); daftar; login |
| Pelanggan | Pengunjung yang sudah login (mewarisi hak Pengunjung) | + checkout, simulasi pembayaran, riwayat dan detail pesanan miliknya, batalkan pesanan miliknya yang masih menunggu pembayaran |
| Admin | Pengelola toko | Semua area `/admin`: dashboard, produk, stok, pesanan |

Hanya dua nilai `peran` di basis data: `pelanggan` dan `admin`. Akun admin dibuat lewat seeder, bukan lewat pendaftaran.

## 5. Kebutuhan Fungsional

### 5.1 Katalog (butir a)

| ID | Kebutuhan | Kriteria penerimaan |
|---|---|---|
| FR-01 | Beranda | Menampilkan hero singkat, daftar kategori, produk terbaru (8), dan blok rekomendasi (FR-14). |
| FR-02 | Daftar produk | Grid produk aktif, 12 per halaman dengan paginasi; kartu memuat gambar, nama, harga, lencana. Produk stok 0 tampil dengan label "Habis" dan tombol tambah nonaktif. |
| FR-03 | Pencarian | Kolom pencarian di header; mencari pada nama dan deskripsi (`LIKE` dengan parameter terikat). Hasil kosong menampilkan saran bermanfaat. |
| FR-04 | Filter dan urutan | Filter kategori (satu pilihan), rentang harga (min/maks), urutan: terbaru, harga terendah, harga tertinggi, terlaris. Filter dan pencarian bisa dikombinasikan; status filter tampil sebagai chip yang bisa dihapus; tersimpan di query string. |
| FR-05 | Detail produk | Gambar, nama, kategori, harga, deskripsi, stok, jumlah (stepper), tombol tambah ke keranjang, blok "Sering dibeli bersama" (FR-13). Produk nonaktif atau slug tidak ada → halaman 404. |

### 5.2 Keranjang, checkout, pembayaran (butir b)

| ID | Kebutuhan | Kriteria penerimaan |
|---|---|---|
| FR-06 | Kelola keranjang | Tambah, ubah jumlah, hapus, kosongkan; keranjang disimpan di sesi PHP; jumlah tidak boleh melebihi stok; subtotal per item dan total tampil; angka di ikon keranjang ikut berubah. Tambah ke keranjang dari katalog memakai AJAX dan menampilkan notifikasi (toast); tanpa JavaScript tetap berfungsi lewat form biasa. |
| FR-07 | Checkout | Wajib login (pengunjung diarahkan ke login lalu kembali). Form: nama penerima, telepon, alamat, metode pengiriman (Reguler/Ekspres), metode pembayaran (Transfer Bank/Dompet Digital), kartu ucapan (opsional, maks 200 karakter). Ringkasan pesanan di samping form. Validasi sisi server dengan pesan Indonesia di tiap kolom. |
| FR-08 | Pembuatan pesanan | Dalam satu transaksi basis data: kunci baris stok (`SELECT ... FOR UPDATE`), cek stok, kurangi stok, simpan pesanan (status `menunggu_pembayaran`), simpan item dengan snapshot nama dan harga, buat data pembayaran (status `menunggu`), kosongkan keranjang. Stok kurang → batal total, pesan menyebut produk yang bermasalah. Kode pesanan unik `KN-YYYYMMDD-XXXX` (4 karakter alfanumerik huruf besar). |
| FR-09 | Simulasi pembayaran | Halaman `/pembayaran/{kode}` menampilkan total, instruksi (nomor VA palsu atau QR placeholder) sesuai metode, dan tombol "Simulasikan Pembayaran". Setelah ditekan: pembayaran → `berhasil` (waktu dicatat), pesanan → `dibayar`. Penekanan ulang tidak mengubah apa pun (idempoten). Halaman jelas menyatakan ini simulasi. |
| FR-10 | Pesanan pelanggan | `/pesanan` daftar milik pelanggan (terbaru dulu) dan `/pesanan/{kode}` detail (item, alamat, status, riwayat singkat). Tombol "Batalkan pesanan" hanya muncul saat `menunggu_pembayaran`; membatalkan mengembalikan stok. Pelanggan lain atau pengunjung yang membuka pesanan bukan miliknya → 404. |

### 5.3 Autentikasi (prasyarat)

| ID | Kebutuhan | Kriteria penerimaan |
|---|---|---|
| FR-11 | Registrasi | Nama, email (unik), telepon, kata sandi (min 8 karakter) + konfirmasi. Kata sandi di-hash (`password_hash`). Otomatis login setelah daftar. |
| FR-12 | Login dan logout | Login dengan email dan kata sandi; pesan galat generik ("Email atau kata sandi salah"); `session_regenerate_id` setelah login; logout lewat POST + CSRF. Admin diarahkan ke `/admin`, pelanggan ke halaman asal atau beranda. |

### 5.4 Rekomendasi (butir c)

Rincian algoritma ada di Bagian 6.

| ID | Kebutuhan | Kriteria penerimaan |
|---|---|---|
| FR-13 | Produk terkait ("Sering dibeli bersama") | Di detail produk, tampil sampai 4 produk yang paling sering muncul satu pesanan dengan produk ini. |
| FR-14 | "Pilihan untuk Anda" | Di beranda. Pelanggan login dengan histori: rekomendasi personal. Selain itu: produk terlaris. Judul blok menyesuaikan ("Pilihan untuk Anda" vs "Paling banyak dipesan"). |
| FR-15 | Aturan umum rekomendasi | Hanya produk aktif dengan stok > 0; tidak pernah merekomendasikan produk yang sedang dilihat atau (pada FR-14) yang sudah pernah dibeli pelanggan; jumlah tetap 4 (dilengkapi fallback bila kurang); hasil deterministik untuk data yang sama. |

### 5.5 Admin (butir d)

| ID | Kebutuhan | Kriteria penerimaan |
|---|---|---|
| FR-16 | Dashboard ringkas (pendukung) | Jumlah pesanan per status, total penjualan dari pesanan valid, daftar produk stok menipis (≤ 5). |
| FR-17 | Kelola produk | Daftar (cari nama, filter kategori/status), tambah, ubah, aktifkan/nonaktifkan. Kolom: nama, kategori, harga, stok, deskripsi, gambar. Unggah gambar: JPG/PNG/WebP, maks 2 MB, dicek MIME sebenarnya, nama file diacak, disimpan di `publik/unggahan/produk/`. Tidak ada hapus permanen. |
| FR-18 | Kelola stok | Ubah stok cepat langsung dari daftar produk; baris stok ≤ 5 diberi penanda teks "Menipis" (bukan hanya warna). Stok tidak boleh negatif. |
| FR-19 | Kelola pesanan | Daftar dengan filter status dan pencarian kode; detail pesanan; ubah status sesuai tabel transisi (Bagian 7); nomor resi (opsional) saat status `dikirim`; pembatalan oleh admin mengembalikan stok. Transisi tidak sah ditolak dengan pesan jelas. |

## 6. Logika Rekomendasi (output soal)

Pendekatan: **item-based co-purchase** (kemunculan bersama dalam satu pesanan), sebuah bentuk sederhana dari item-to-item collaborative filtering. Tanpa pustaka eksternal.

**Definisi.** Pesanan valid = status ∈ {`dibayar`, `diproses`, `dikirim`, `selesai`}. Untuk dua produk P dan Q, `co(P,Q)` = jumlah pesanan valid yang memuat keduanya.

**A. Produk terkait untuk produk P (FR-13).**
1. Skor setiap produk Q ≠ P adalah `co(P,Q)`.
2. Urutkan skor menurun; seri diurutkan berdasarkan total terjual menurun lalu id menaik.
3. Ambil 4 teratas yang aktif dan stok > 0.
4. Kurang dari 4 → lengkapi dengan produk terlaris pada kategori yang sama, lalu terlaris global (tanpa duplikat, tanpa P). Bila belum ada data penjualan sama sekali, gunakan produk terbaru.

**B. Pilihan untuk pelanggan U (FR-14).**
1. H = himpunan produk yang pernah dibeli U pada pesanan valid.
2. H kosong atau U belum login → terlaris global (4 teratas, aktif, stok > 0).
3. Selain itu, untuk setiap Q ∉ H: `skor(Q) = Σ co(P,Q)` untuk semua P ∈ H.
4. Urutkan skor menurun, seri seperti di A, ambil 4 teratas yang aktif dan stok > 0.
5. Kurang dari 4 → lengkapi dengan terlaris global (atau produk terbaru bila belum ada data penjualan).

**Terlaris** = total `jumlah` pada item pesanan valid, menurun.

**Contoh perhitungan (sudah diverifikasi).** Lima pesanan: O1 {Nastar, Kastengel, Teh}, O2 {Nastar, Kastengel}, O3 {Nastar, Teh, Lilin}, O4 {Kastengel, Madu}, O5 {Nastar, Kastengel, Madu}.
- Produk terkait Nastar: Kastengel 3, Teh 2, Lilin 1, Madu 1.
- Pelanggan yang pernah membeli Nastar dan Madu (H = {Nastar, Madu}): Kastengel = 3 + 2 = 5, Teh = 2 + 0 = 2, Lilin = 1 + 0 = 1 → urutan Kastengel, Teh, Lilin.

**Implementasi.**
- Perhitungan `co(P,Q)` dilakukan di SQL (self-join `item_pesanan` pada `pesanan_id`, `COUNT(DISTINCT pesanan_id)`), di lapisan Infrastruktur (`RepositoriRekomendasiPdo`).
- Penggabungan skor, pengurutan, penyingkiran H, dan pelengkapan fallback adalah logika murni PHP di Domain (`PenyusunRekomendasi`), tanpa akses basis data, sehingga mudah diuji.
- Indeks wajib: `item_pesanan(produk_id)`, `item_pesanan(pesanan_id)`, `pesanan(status)`.
- Tanpa cache pada versi tugas ini (data kecil). Boleh dicatat sebagai pengembangan lanjutan.

**Keterbatasan yang harus tertulis di dokumentasi:** cold start (produk/pelanggan baru), bias ke produk populer, tidak memperhitungkan waktu dan kuantitas, tidak mempelajari bobot pengguna.

**Data demo wajib:** minimal 60 pesanan historis berstatus valid dengan pola pembelian yang disengaja (misal paket hampers sering memuat nastar + teh; lilin aromaterapi sering bersama sabun), plus beberapa pesanan `menunggu_pembayaran` dan `dibatalkan`, agar rekomendasi langsung terlihat saat demo di server.

## 7. Aturan Bisnis

| ID | Aturan |
|---|---|
| BR-01 | Stok dikurangi saat pesanan dibuat (checkout), dikembalikan saat pesanan dibatalkan. |
| BR-02 | Jumlah suatu produk di keranjang tidak boleh melebihi stok saat itu. Validasi ulang saat checkout. |
| BR-03 | Nama dan harga produk disalin (snapshot) ke `item_pesanan`; perubahan harga di kemudian hari tidak mengubah pesanan lama. |
| BR-04 | Ongkos kirim flat dari `konfigurasi/aplikasi.php`: Reguler Rp15.000, Ekspres Rp30.000. `total = subtotal + ongkos_kirim`. |
| BR-05 | Transisi status pesanan: `menunggu_pembayaran` → `dibayar` / `dibatalkan`; `dibayar` → `diproses` / `dibatalkan`; `diproses` → `dikirim` / `dibatalkan`; `dikirim` → `selesai`; `selesai` dan `dibatalkan` adalah status akhir. |
| BR-06 | Pelanggan hanya boleh membatalkan pesanan miliknya yang berstatus `menunggu_pembayaran`. Admin boleh membatalkan hingga status `diproses`. |
| BR-07 | Produk tidak dihapus permanen; hanya dinonaktifkan. Produk nonaktif tidak tampil di katalog, tidak direkomendasikan, tetapi tetap tampil di riwayat pesanan. |
| BR-08 | Rekomendasi dan "terlaris" hanya menghitung pesanan valid (Bagian 6). |
| BR-09 | Stok menipis = stok ≤ 5. |
| BR-10 | Kode pesanan: `KN-YYYYMMDD-XXXX`, unik; bila bentrok, bangkitkan ulang. |
| BR-11 | Pesanan hanya dapat dilihat pemiliknya dan admin. |
| BR-12 | Simulasi pembayaran bersifat idempoten dan hanya berlaku untuk pesanan `menunggu_pembayaran`. |
| BR-13 | Satu pesanan memiliki tepat satu pembayaran. |
| BR-14 | Kategori bersifat tetap (dari seeder): Kue dan Camilan, Minuman dan Racikan, Perawatan Diri, Dekorasi dan Kriya, Paket Hampers. Tidak ada UI kelola kategori. |
| BR-15 | Format harga selalu `Rp12.500` (pemisah ribuan titik, tanpa desimal); harga disimpan sebagai integer rupiah. |

## 8. Model Data

Skema lengkap ada di ERD (dokumen analisis, Bab 4). Ringkasan tabel: `pengguna`, `kategori`, `produk`, `pesanan`, `item_pesanan`, `pembayaran`.

Ketentuan: MySQL/MariaDB, engine InnoDB, charset `utf8mb4`; semua FK dengan `ON DELETE RESTRICT`; kolom `status`, `peran`, `metode` bertipe `ENUM`; harga dan stok `INT UNSIGNED`; keranjang **tidak** disimpan di basis data (sesi PHP). `item_pesanan` memiliki kendala `UNIQUE (pesanan_id, produk_id)` (satu produk satu baris per pesanan) dan indeks pada `produk_id`; `pesanan` memiliki indeks pada `status`, `pengguna_id`, dan `kode_pesanan` (unik).

Berkas: `basis_data/skema.sql` (DDL + indeks), `basis_data/data_awal.sql` (kategori, produk, akun demo, pesanan historis), `basis_data/pembuat_data_demo.php` (skrip PHP CLI yang membangkitkan data demo secara deterministik, dipakai untuk menghasilkan `data_awal.sql`).

Akun demo: satu admin dan dua pelanggan. Kata sandi demo ditulis di `README.md` dan **wajib diganti** sebelum URL dibagikan.

## 9. Sitemap dan Rute

| Rute | Metode | Akses | Fungsi |
|---|---|---|---|
| `/` | GET | Publik | Beranda |
| `/produk` | GET | Publik | Katalog (query: `q`, `kategori`, `harga_min`, `harga_maks`, `urut`, `halaman`) |
| `/produk/{slug}` | GET | Publik | Detail produk |
| `/keranjang` | GET | Publik | Lihat keranjang |
| `/keranjang/tambah`, `/ubah`, `/hapus` | POST | Publik | Aksi keranjang (JSON bila `Accept: application/json`) |
| `/daftar`, `/masuk` | GET, POST | Tamu | Registrasi, login |
| `/keluar` | POST | Login | Logout |
| `/checkout` | GET, POST | Pelanggan | Form dan proses checkout |
| `/pembayaran/{kode}` | GET | Pelanggan (pemilik) | Instruksi pembayaran simulasi |
| `/pembayaran/{kode}/simulasi` | POST | Pelanggan (pemilik) | Simulasikan pembayaran |
| `/pesanan`, `/pesanan/{kode}` | GET | Pelanggan | Riwayat, detail |
| `/pesanan/{kode}/batal` | POST | Pelanggan (pemilik) | Batalkan pesanan |
| `/admin` | GET | Admin | Dashboard |
| `/admin/produk` | GET | Admin | Daftar produk |
| `/admin/produk/tambah`, `/admin/produk/{id}/ubah` | GET, POST | Admin | Form produk |
| `/admin/produk/{id}/status`, `/admin/produk/{id}/stok` | POST | Admin | Aktifkan/nonaktifkan, ubah stok |
| `/admin/pesanan`, `/admin/pesanan/{kode}` | GET | Admin | Daftar, detail pesanan |
| `/admin/pesanan/{kode}/status` | POST | Admin | Ubah status |

Semua POST wajib token CSRF. Rute tidak ada → halaman 404 yang ramah; akses tanpa hak → arahkan ke login atau 403.

## 10. Spesifikasi UI/UX

**Karakter:** hangat, rapi, modern, tenang. Seperti toko kue yang tertata baik, bukan pameran dekorasi. Pink hanya sentuhan.

### 10.1 Token desain (CSS custom properties, nama Indonesia)

| Token | Nilai | Pemakaian |
|---|---|---|
| `--warna-latar` | `#FFFCFA` | Latar halaman (putih hangat) |
| `--warna-permukaan` | `#FFFFFF` | Kartu, form |
| `--warna-teks` | `#2A2325` | Teks utama (kontras 15:1) |
| `--warna-teks-redup` | `#6B5E62` | Teks sekunder (kontras 6:1) |
| `--warna-aksen` | `#B8416A` | Tombol utama, tautan aktif, garis aksen (putih di atasnya 5,2:1) |
| `--warna-aksen-tua` | `#9C3157` | Hover tombol utama (7:1) |
| `--warna-aksen-lembut` | `#FBE8EC` | Latar lencana, chip, sorotan (teks `#8F2C4F` di atasnya 6,8:1) |
| `--warna-garis` | `#E8E1DE` | Batas kartu, pemisah |
| `--warna-sukses` / `-peringatan` / `-bahaya` | hijau, ambar, merah tua | Status, selalu disertai teks/ikon |

Takaran: sekitar 60% latar putih hangat, 30% netral gelap/abu hangat (teks, garis), maksimal 10% pink. Kontras sudah dihitung dan memenuhi 4,5:1.

### 10.2 Tipografi dan ruang
- Judul: **Fraunces** (serif lembut) 600; isi dan UI: **DM Sans** 400/500/700. Cadangan: Georgia dan `system-ui`. Maksimal dua keluarga huruf. Pakai `font-display: swap`.
- Ukuran dasar 17px (`1.0625rem`), tinggi baris 1,65; skala: 0.875 / 1 / 1.25 / 1.5 / 2 / 2.5 rem. Semua dalam `rem` agar mengikuti pengaturan ukuran huruf pengguna.
- Ritme spasi kelipatan 4/8px; kontainer maks 1200px; grid produk 2 kolom (mobile), 3 (tablet), 4 (desktop).
- Radius 10px untuk kartu dan input, 999px untuk chip. Bayangan hanya satu tingkat tipis pada elemen melayang (toast, dropdown).

### 10.3 Gambar
- Dilarang menyisipkan gambar sebagai base64. Semua gambar dirujuk lewat path, misal `publik/aset/gambar/produk/nastar-keju.jpg`, `publik/aset/gambar/hero/beranda.jpg`.
- Penempatan, ukuran, rasio (kartu produk 4:3 dengan `object-fit: cover`), dan animasi masuk dikendalikan CSS, sehingga berkas gambar bisa dimasukkan belakangan tanpa mengubah kode. Gambar hero dipasang lewat CSS `background-image`.
- Bila berkas gambar belum ada, wadah gambar tetap tampil rapi dengan latar `--warna-aksen-lembut` dan teks alternatif.
- Atribut `alt` bermakna, `width` dan `height` ditetapkan untuk mencegah layout bergeser, `loading="lazy"` untuk gambar di bawah lipatan.

### 10.4 Komponen dan pola
- **Header:** wordmark teks "Kado Nusantara", kolom pencarian lebar, ikon keranjang dengan jumlah, tautan Masuk/Akun. Navigasi kategori di bawahnya; di mobile menjadi menu yang dibuka tombol berlabel teks "Menu".
- **Kartu produk:** gambar, nama (maks 2 baris), harga tebal, lencana kecil, tombol "Tambah ke keranjang" (gaya sekunder berbingkai agar pink tidak membanjiri grid). Seluruh kartu bisa diklik ke detail.
- **Tombol:** utama (isi `--warna-aksen`, teks putih) hanya untuk aksi kunci per halaman (Checkout, Bayar, Simpan); sekunder berbingkai; tinggi minimum 44px.
- **Form:** label selalu terlihat (bukan hanya placeholder), pesan galat di bawah kolom dengan teks jelas, indikator kolom wajib berupa tulisan "(wajib)" bukan hanya tanda bintang.
- **Checkout:** indikator langkah (Keranjang → Pengiriman dan Pembayaran → Bayar → Selesai); ringkasan pesanan menempel (sticky) di desktop.
- **Status pesanan:** lencana berisi teks ("Menunggu Pembayaran", "Dibayar", dst.), tidak mengandalkan warna saja.
- **Notifikasi (toast):** muncul di pojok bawah, `aria-live="polite"`, hilang otomatis 4 detik, memuat tautan "Lihat keranjang".
- **Keadaan kosong:** keranjang kosong, hasil cari kosong, belum ada pesanan; masing-masing dengan kalimat menolong dan satu tindakan lanjutan.
- **Admin:** tata letak lebih padat tetapi memakai token yang sama; tabel berubah menjadi kartu bertumpuk di layar sempit; aksi merusak (nonaktifkan, batalkan) memakai dialog konfirmasi.

### 10.5 Interaktivitas (secukupnya)
Tambah ke keranjang via AJAX plus toast; stepper jumlah (+/−) dengan batas stok; filter katalog diterapkan otomatis saat pilihan berubah (dengan tombol "Terapkan" sebagai cadangan tanpa JS); pratinjau gambar sebelum unggah di admin; transisi 150–200 ms pada hover/fokus; menghormati `prefers-reduced-motion`. Tidak ada animasi dekoratif besar.

### 10.6 Ramah semua usia dan aksesibilitas
Acuan: WCAG 2.1 AA. Tautan "Lompat ke konten", HTML semantik (`header`, `nav`, `main`, `footer`), fokus keyboard terlihat jelas (cincin 3px kontras tinggi), target sentuh ≥ 44px, kontras ≥ 4,5:1, teks bisa diperbesar 200% tanpa kehilangan fungsi, tidak ada informasi yang hanya disampaikan lewat warna, bahasa antarmuka Indonesia yang lugas (hindari istilah teknis dan singkatan asing di sisi pelanggan).

### 10.7 Hal yang harus dihindari
Emoji sebagai ikon antarmuka, gradien mencolok, efek kaca (glassmorphism), bayangan berlapis tebal, pola "hero tengah + tiga kartu fitur" generik, teks sambutan berbunga-bunga, huruf kapital semua untuk kalimat, lebih dari dua keluarga huruf, animasi memantul, dan pink sebagai warna latar luas.

### 10.8 Halaman dan blok utama (bahan wireframe)

| Halaman | Blok dari atas ke bawah |
|---|---|
| Beranda | Header; hero ringkas (judul, satu kalimat, satu tombol "Lihat Katalog"); kategori (5 tautan); "Pilihan untuk Anda" (4 kartu); "Produk Terbaru" (8 kartu); footer |
| Katalog | Header; judul + jumlah hasil; panel filter (kategori, harga, urutan) + chip aktif; grid; paginasi |
| Detail | Breadcrumb; galeri gambar (1 gambar) + info (nama, harga, stok, stepper, tombol); deskripsi; "Sering dibeli bersama" |
| Keranjang | Daftar item (gambar kecil, nama, stepper, subtotal, hapus); ringkasan + tombol "Lanjut ke Checkout" |
| Checkout | Indikator langkah; form (penerima, alamat, pengiriman, pembayaran, kartu ucapan); ringkasan sticky |
| Pembayaran | Banner "Mode simulasi"; total; instruksi per metode; tombol "Simulasikan Pembayaran" |
| Riwayat/Detail pesanan | Tabel/kartu pesanan; detail dengan item, alamat, status, tombol batal |
| Masuk/Daftar | Form tunggal di tengah, tautan silang |
| Admin | Sidebar (Dashboard, Produk, Pesanan); konten tabel dan form |

Wireframe dan mockup visual dibuat terpisah sebagai bagian deliverable "desain antarmuka" soal; PRD ini hanya memberi acuan isi dan gaya.

## 11. Kebutuhan Non-Fungsional

| ID | Kebutuhan |
|---|---|
| NFR-01 | **Responsif** (butir e): tata letak mobile-first; diuji pada lebar 360, 768, 1024, dan 1440 px; tanpa scroll horizontal. |
| NFR-02 | **User-friendly** (butir e): sesuai Bagian 10.6; tiap alur utama dapat diselesaikan dalam ≤ 5 langkah dari katalog hingga pembayaran simulasi. |
| NFR-03 | **Keamanan:** `password_hash`/`password_verify`; PDO prepared statements di semua query; escape keluaran (`htmlspecialchars`) di semua templat; token CSRF untuk semua POST; `session_regenerate_id` saat login; cookie sesi `HttpOnly` dan `SameSite=Lax` (+`Secure` bila HTTPS); validasi unggahan (ekstensi, MIME via `finfo`, ukuran, nama acak); kontrol akses per rute dan per kepemilikan pesanan; kredensial basis data tidak masuk repositori. |
| NFR-04 | **Kinerja:** halaman utama dimuat < 3 detik pada koneksi 4G; paginasi; indeks basis data (Bagian 6); CSS/JS dalam satu berkas per jenis dan tidak memakai pustaka besar. |
| NFR-05 | **Keterpeliharaan:** Clean Architecture, SRP, penamaan Indonesia (lihat `CLAUDE.md`). |
| NFR-06 | **Kompatibilitas hosting:** PHP 8.3 tanpa ekstensi aneh, MySQL/MariaDB; tanpa Composer, tanpa SSH, tanpa cron; berkas PHP/JS ≤ 1 MB, berkas lain ≤ 10 MB; semua berkas di dalam `htdocs`. |
| NFR-07 | **Integritas data:** transaksi untuk pembuatan dan pembatalan pesanan; FK RESTRICT; stok tak pernah negatif; tidak ada hard delete data transaksional. |
| NFR-08 | **Demonstrabilitas:** data demo siap pakai agar semua fitur (termasuk rekomendasi) terlihat tanpa input manual. |

## 12. Arsitektur dan Struktur Folder

Clean Architecture dengan aturan ketergantungan ke dalam: **Presentasi → Aplikasi → Domain ← Infrastruktur**. Domain tidak mengenal siapa pun. Aplikasi hanya mengenal Domain dan kontrak (interface). Infrastruktur mengimplementasikan kontrak. Presentasi memanggil kasus penggunaan.

```
kado-nusantara/
├── index.php                  # titik masuk tunggal (front controller), tipis
├── .htaccess                  # rewrite ke index.php, blokir folder internal
├── .gitignore
├── README.md                  # cara menjalankan lokal + deploy InfinityFree + akun demo
├── CLAUDE.md                  # aturan untuk Claude Code
├── router_dev.php             # router untuk `php -S` saat pengembangan lokal
├── konfigurasi/
│   ├── aplikasi.php           # nama toko, ongkos kirim, batas stok menipis, ukuran halaman
│   ├── basis_data.contoh.php  # contoh; basis_data.php asli di-.gitignore
│   └── rute.php               # daftar rute -> pengendali
├── basis_data/
│   ├── skema.sql
│   ├── data_awal.sql
│   └── pembuat_data_demo.php
├── alat/
│   └── cek_arsitektur.php     # skrip CLI: Domain tidak boleh mengimpor lapisan lain, tidak ada SQL di luar Infrastruktur
├── dokumentasi/               # PRD, analisis, diagram, keputusan.md
├── publik/
│   ├── aset/
│   │   ├── css/               # token.css, dasar.css, komponen.css, halaman/*.css
│   │   ├── js/                # keranjang.js, filter.js, toast.js, pratinjau-gambar.js
│   │   ├── font/
│   │   └── gambar/            # produk/, hero/, ikon/ (dirujuk lewat path)
│   └── unggahan/produk/       # gambar unggahan admin
└── sumber/                    # namespace KadoNusantara\
    ├── Bootstrap/             # Pemuat (autoload PSR-4 manual), Kontainer (perakitan dependensi), Aplikasi
    ├── Domain/
    │   ├── Entitas/           # Pengguna, Kategori, Produk, Pesanan, ItemPesanan, Pembayaran, Keranjang, ItemKeranjang
    │   ├── Nilai/             # PeranPengguna, StatusPesanan, MetodePembayaran, StatusPembayaran, MetodePengiriman (enum)
    │   ├── Repositori/        # interface: RepositoriPengguna, RepositoriKategori, RepositoriProduk, RepositoriPesanan, RepositoriPembayaran, RepositoriRekomendasi
    │   ├── Layanan/           # PenyusunRekomendasi, PembuatKodePesanan (murni, tanpa I/O)
    │   └── Pengecualian/      # StokTidakCukup, TransisiStatusTidakSah, DataTidakValid, ...
    ├── Aplikasi/
    │   ├── Kontrak/           # interface non-repositori: PenyimpanKeranjang, PenghashKataSandi, PenyimpanBerkas, PengelolaTransaksi
    │   └── KasusPenggunaan/
    │       ├── Autentikasi/   # DaftarAkun, MasukAkun
    │       ├── Katalog/       # TampilkanBeranda, CariProduk, AmbilDetailProduk
    │       ├── Keranjang/     # TambahKeKeranjang, UbahJumlahKeranjang, HapusDariKeranjang, LihatKeranjang
    │       ├── Pesanan/       # BuatPesanan, SimulasiBayar, BatalkanPesanan, DaftarPesananPelanggan, AmbilDetailPesanan
    │       ├── Rekomendasi/   # AmbilRekomendasiTerkait, AmbilRekomendasiBeranda
    │       └── Admin/         # RingkasanDashboard, SimpanProduk, UbahStokProduk, UbahStatusProduk, DaftarPesananAdmin, UbahStatusPesanan
    ├── Infrastruktur/
    │   ├── BasisData/         # KoneksiBasisData, PengelolaTransaksiPdo, Repositori*Pdo
    │   ├── Sesi/              # SesiPengguna, PenyimpanKeranjangSesi
    │   ├── Berkas/            # PenyimpanBerkasLokal
    │   └── Keamanan/          # PenghashKataSandiBawaan, PenjagaCsrf
    └── Presentasi/
        ├── Pengendali/        # PengendaliBeranda, PengendaliProduk, PengendaliKeranjang, PengendaliCheckout, PengendaliPesanan, PengendaliAutentikasi, Admin/…
        ├── Permintaan/        # validasi input: PermintaanDaftar, PermintaanCheckout, PermintaanProduk, ...
        ├── Penjaga/           # PenjagaMasuk, PenjagaAdmin, PenjagaCsrf (middleware sederhana)
        ├── Rute/              # Perute
        ├── Penyaji/           # PenyajiTampilan, format harga/tanggal, escape
        └── Tampilan/          # templat PHP: tata_letak/, halaman/, komponen/, admin/
```

Catatan peran: Domain berisi aturan bisnis (mis. `Pesanan::ubahStatus` memeriksa transisi, `Produk::kurangiStok` menolak stok negatif). Kasus penggunaan mengorkestrasi (satu kelas = satu kasus, satu metode publik `jalankan`). Pengendali hanya menerjemahkan HTTP ↔ kasus penggunaan dan memilih templat. SQL hanya ada di `Infrastruktur/BasisData`. Templat tidak berisi logika bisnis.

## 13. Fase Implementasi (untuk Claude Code)

Kerjakan berurutan. Setiap fase selesai bila *Definition of Done*-nya terpenuhi dan bisa didemokan lokal.

| Fase | Isi | Definition of Done |
|---|---|---|
| F0 Fondasi | Struktur folder, autoload, perute, kontainer, koneksi PDO, `skema.sql`, token CSS + tata letak dasar, halaman 404, `router_dev.php`, `.htaccess` | `php -S` menjalankan beranda kosong; skema terimpor tanpa galat; cek arsitektur (skrip sederhana) lolos |
| F1 Autentikasi dan katalog | FR-11, FR-12, FR-01 s.d. FR-05, seeder kategori dan produk | Daftar, login, logout bekerja; cari + filter + urut + paginasi benar pada kombinasi |
| F2 Keranjang, checkout, pembayaran | FR-06 s.d. FR-10 | Alur katalog → keranjang → checkout → bayar simulasi → riwayat berjalan; stok berkurang dan kembali saat batal; uji dua tab pada stok terakhir tidak membuat stok negatif |
| F3 Rekomendasi | FR-13 s.d. FR-15, `pembuat_data_demo.php` (≥ 60 pesanan) | Contoh perhitungan Bagian 6 direproduksi oleh uji skrip untuk `PenyusunRekomendasi`; rekomendasi tampil di detail dan beranda |
| F4 Admin | FR-16 s.d. FR-19 | Admin dapat tambah/ubah/nonaktifkan produk dengan gambar, ubah stok, memproses pesanan hingga selesai; transisi tidak sah ditolak |
| F5 Poles dan rilis | Aksesibilitas, responsif, 404/403, README, dokumentasi keputusan, deploy InfinityFree | Semua skenario uji (Bagian 15) lulus di URL publik |

Prinsip kerja: perubahan struktural besar (menambah lapisan, mengubah skema) diajukan dulu sebagai rencana singkat; keputusan penting dan penyimpangan dicatat di `dokumentasi/keputusan.md`.

## 14. Deployment ke InfinityFree

Fakta hosting yang menjadi batasan desain (hasil penelusuran dokumentasi dan forum resmi InfinityFree; verifikasi ulang di panel saat deploy):
- PHP 8.3 dan MySQL tersedia; tidak ada SSH; surel dari `mail()` tidak tersedia pada paket gratis; ada batas sekitar 50.000 hits per hari.
- Batas ukuran berkas: PHP/HTML/JS 1 MB, `.htaccess` 10 KB, berkas lain 10 MB. Berkas yang melebihi batas dihapus otomatis.
- Semua berkas harus berada di dalam folder `htdocs`; berkas di luarnya dihapus otomatis.
- Host MySQL bukan `localhost` (tampil di panel basis data).

Langkah:
1. Buat akun hosting dan subdomain gratis; pilih PHP 8.3.
2. Buat basis data MySQL di panel; catat host, nama basis data, pengguna, kata sandi.
3. Impor `skema.sql` lalu `data_awal.sql` lewat phpMyAdmin (bila berkas terlalu besar, pecah).
4. Unggah isi proyek ke `htdocs/` lewat FTP atau File Manager (tanpa `.git`, tanpa `basis_data/basis_data.php` lokal).
5. Buat `konfigurasi/basis_data.php` di server dari contoh, isi kredensial hosting.
6. Pasang SSL gratis dari panel, aktifkan `Secure` pada cookie sesi.
7. Uji folder `publik/unggahan/produk/` dapat ditulis (unggah satu gambar dari admin).
8. Jalankan Bagian 15 pada URL publik. Ganti kata sandi akun demo.
9. Catat URL aktif di `README.md` dan laporan.

`.htaccess` (≤ 10 KB): arahkan semua permintaan yang bukan berkas/folder nyata ke `index.php`; tolak akses langsung ke `sumber/`, `konfigurasi/`, `basis_data/`, `alat/`, `dokumentasi/`; matikan listing direktori.

## 15. Skenario Uji Penerimaan (manual)

| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| T-01 | Buka beranda sebagai pengunjung | Terlihat produk terbaru dan blok "Paling banyak dipesan" |
| T-02 | Cari "nastar", lalu filter kategori dan harga maks | Hasil sesuai, chip filter tampil, bisa dihapus satu per satu |
| T-03 | Buka detail produk | Blok "Sering dibeli bersama" berisi 4 produk valid dan bukan produk itu sendiri |
| T-04 | Tambah ke keranjang dari katalog | Toast muncul, angka keranjang naik, tanpa reload |
| T-05 | Ubah jumlah melebihi stok | Ditolak dengan pesan jelas |
| T-06 | Checkout tanpa login | Diarahkan ke login, kembali ke checkout setelah masuk |
| T-07 | Checkout lengkap | Pesanan `menunggu_pembayaran`, stok berkurang, halaman pembayaran tampil |
| T-08 | Simulasikan pembayaran dua kali | Hanya sekali berubah, tanpa galat |
| T-09 | Batalkan pesanan menunggu bayar | Status `dibatalkan`, stok kembali |
| T-10 | Dua tab berebut stok terakhir | Salah satu gagal dengan pesan stok; stok tidak negatif |
| T-11 | Pelanggan membuka pesanan milik orang lain | 404 |
| T-12 | Login admin; tambah produk dengan gambar | Produk muncul di katalog |
| T-13 | Ubah stok produk menjadi 3 | Penanda "Menipis" tampil di admin dan lencana di katalog |
| T-14 | Admin menjalankan pesanan hingga `selesai`; coba lompat status | Transisi sah berhasil, lompat ditolak |
| T-15 | Pelanggan dengan histori membuka beranda | "Pilihan untuk Anda" tidak memuat produk yang pernah dibeli |
| T-16 | Pelanggan baru membuka beranda | Fallback terlaris |
| T-17 | Layar 360 px dan zoom 200% | Tidak ada scroll horizontal, semua fungsi terjangkau |
| T-18 | Navigasi hanya dengan keyboard | Fokus terlihat, seluruh alur checkout dapat diselesaikan |
| T-19 | Cobaan injeksi (`' OR 1=1`, `<script>`) pada pencarian dan form | Tidak ada galat SQL, skrip tampil sebagai teks |
| T-20 | Akses `/admin` sebagai pelanggan dan sebagai tamu | Ditolak / diarahkan ke login |

## 16. Risiko dan Mitigasi

| Risiko | Mitigasi |
|---|---|
| Batas sumber daya InfinityFree | Paginasi, indeks, tanpa pustaka berat, tanpa pekerjaan latar |
| Berkas PHP/JS > 1 MB dihapus | Pecah per kelas; tidak memuat pustaka pihak ketiga besar |
| Galat saat impor SQL | Skema dan data dipisah; uji impor ke basis data kosong secara lokal sebelum deploy |
| Rekomendasi kosong saat demo | Data demo ≥ 60 pesanan dengan pola disengaja + fallback |
| Penyimpangan arsitektur oleh pintasan | Cek arsitektur sederhana (skrip yang memastikan `Domain` tidak mengimpor lapisan lain dan tidak ada SQL di luar `Infrastruktur`) dijalankan tiap fase |

## 17. Pertanyaan Terbuka (bisa diputuskan belakangan)
- Nama dan logo final toko (sementara wordmark teks "Kado Nusantara").
- Foto produk: dipakai foto sendiri atau gambar bebas lisensi; berkas diletakkan manual di `publik/aset/gambar/produk/`.
- Format laporan akhir yang diminta dosen untuk dokumentasi (sementara memakai dokumen analisis dan perancangan terlampir).
