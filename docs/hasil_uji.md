# Hasil Uji Penerimaan (PRD Bagian 15)

Diuji pada: 9 Desember 2026, lokal (PHP 8.3.29, MySQL 8.0.30, `php -S`), memakai basis data uji `kado_uji` berisi data demo.
Cara mengulang: [`tools/uji/README.md`](../tools/uji/README.md).

**Yang BELUM diuji:** penerapan di URL publik InfinityFree dan perilaku `.htaccess` pada Apache (lokal memakai `router_dev.php`).
Langkah deploy ada di README; skenario berikut perlu dijalankan ulang di URL publik setelah deploy.

| No | Skenario | Hasil | Cara membuktikan |
|---|---|---|---|
| T-01 | Beranda sebagai pengunjung | Lolos. Tampil blok "Paling banyak dipesan" dan "Produk Terbaru" | HTTP |
| T-02 | Cari "nastar" + kategori + harga maks | Lolos. 1 produk; tiga chip aktif, tiap chip punya tautan hapus yang menyisakan dua filter lain; hasil kosong menampilkan saran | HTTP, browser |
| T-03 | Detail produk | Lolos. "Sering dibeli bersama" berisi 4 produk valid (aktif, berstok), bukan produk itu sendiri | HTTP, `uji_rekomendasi.php` |
| T-04 | Tambah ke keranjang dari katalog | Lolos. Toast + tautan "Lihat keranjang", angka keranjang naik, halaman tidak dimuat ulang, toast hilang sekitar 4 detik | Chrome DevTools Protocol |
| T-05 | Jumlah melebihi stok | Lolos. Stepper berhenti di stok; permintaan melebihi stok ditolak dengan pesan jelas (toast galat / pesan kilat) | browser, HTTP |
| T-06 | Checkout tanpa login | Lolos. Dialihkan ke `/masuk?lanjut=/checkout`, kembali ke checkout setelah login, isi keranjang tamu tetap ada | HTTP |
| T-07 | Checkout lengkap | Lolos. Pesanan `menunggu_pembayaran`, stok berkurang, pembayaran `menunggu`, keranjang kosong, halaman pembayaran tampil | HTTP + SQL |
| T-08 | Simulasi bayar dua kali | Lolos. Waktu bayar tidak berubah pada klik kedua, tanpa galat | HTTP + SQL |
| T-09 | Batalkan pesanan menunggu bayar | Lolos. Status `dibatalkan`, stok kembali. Pesanan yang sudah dibayar tidak bisa dibatalkan pelanggan | HTTP + SQL |
| T-10 | Dua sesi berebut stok terakhir | Lolos. Stok 4, masing-masing meminta 3: satu pesanan terbentuk, stok akhir 1 (tidak negatif), sesi yang kalah mendapat pesan stok | dua permintaan paralel |
| T-11 | Pelanggan membuka pesanan orang lain | Lolos. 404 untuk detail, pembayaran, pembatalan, dan kode yang tidak ada; tamu dialihkan ke login | HTTP |
| T-12 | Admin menambah produk dengan gambar | Lolos. Produk muncul di katalog, gambar tersimpan dengan nama acak dan dapat diakses | HTTP |
| T-13 | Ubah stok jadi 3 | Lolos. Penanda teks "Menipis" di admin, lencana "Stok menipis" di katalog dan detail. Stok negatif ditolak | HTTP |
| T-14 | Admin memproses hingga `selesai`; coba lompat status | Lolos. Transisi sah berhasil (resi tersimpan); lompat ditolak dengan pesan "Pilihan yang sah: ..."; status final tidak bisa diubah; batal saat diproses mengembalikan stok; batal saat dikirim ditolak | HTTP + SQL |
| T-15 | Pelanggan berhistori membuka beranda | Lolos. "Pilihan untuk Anda" tidak memuat produk yang pernah dibeli | HTTP, `uji_rekomendasi.php` |
| T-16 | Pelanggan baru membuka beranda | Lolos. Fallback "Paling banyak dipesan" | HTTP |
| T-17 | Layar 360 px dan zoom 200% | Lolos. Tanpa scroll horizontal pada 360, 768, 1024, 1440 px untuk 8 halaman publik, 3 halaman pelanggan, dan 4 halaman admin; lebar 640 px dipakai sebagai setara zoom 200% pada 1280 px. Tabel admin menjadi kartu bertumpuk di 360 px | Chrome DevTools Protocol (emulasi lebar, bukan zoom bawaan peramban) |
| T-18 | Navigasi hanya dengan keyboard | **Sebagian.** Terbukti: tautan "Lompat ke konten" muncul pada Tab pertama; urutan fokus melewati pencarian, akun, kategori, dan tombol tambah ke keranjang; semua elemen terfokus punya cincin fokus >= 2 px; Enter pada tombol memicu aksi; seluruh kolom checkout dan tombol "Buat Pesanan" terjangkau dengan Tab; target sentuh >= 44 px. **Belum dilakukan:** satu kali penyelesaian checkout murni dengan keyboard dari awal sampai akhir oleh manusia | CDP |
| T-19 | Injeksi (`' OR 1=1`, `<script>`) | Lolos. Tidak ada galat SQL, tabel utuh; skrip tampil sebagai teks (pencarian, nama akun, kartu ucapan); login dengan `' OR '1'='1` ditolak dengan pesan generik | HTTP |
| T-20 | `/admin` sebagai pelanggan dan tamu | Lolos. Tamu dialihkan ke login, pelanggan mendapat 403 (juga untuk aksi POST admin) | HTTP |

## Pemeriksaan lain

- `php -l` untuk seluruh berkas PHP: bersih.
- `php tools/cek_arsitektur.php`: lolos (Domain dan Aplikasi tidak mengimpor lapisan luar, tidak ada SQL di luar `Infrastruktur/BasisData`, `strict_types` di semua kelas).
- `tools/uji_rekomendasi.php`: 14 pemeriksaan lolos. Memuat reproduksi contoh perhitungan PRD (Nastar: Kastengel 3, Teh 2, Lilin 1, Madu 1; H={Nastar, Madu}: Kastengel 5, Teh 2, Lilin 1), aturan fallback, determinisme, dan perbandingan hasil SQL dengan perhitungan brute-force independen untuk ke-30 produk.
- Unggahan berbahaya ditolak: skrip PHP berekstensi `.png`, berkas `.php` berisi gambar asli, isi teks berpura-pura GIF, dan berkas 3 MB. Tidak ada berkas yatim tertinggal.
- Kontras warna dihitung ulang: seluruh pasangan teks >= 4,5:1 (terendah 5,14:1); batas kolom isian 3,9:1 (syarat komponen UI 3:1).
- Cookie sesi: `HttpOnly; SameSite=Lax` (atribut `Secure` ditambahkan otomatis saat HTTPS).
