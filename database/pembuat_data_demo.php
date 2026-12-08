<?php

declare(strict_types=1);

/**
 * Membangkitkan database/data_awal.sql secara deterministik (seed tetap).
 * Jalankan: php database/pembuat_data_demo.php
 *
 * Satu-satunya yang tidak identik antar-jalankan adalah hash kata sandi (bcrypt memakai garam acak),
 * jadi berkas hasil biasanya cukup dibuat sekali lalu di-commit.
 */

const KATA_SANDI_DEMO = 'Demo12345';
const JUMLAH_PESANAN_VALID = 84;
const SEED = 20261209;

mt_srand(SEED);

function kutip(string|int|null $nilai): string
{
    if ($nilai === null) {
        return 'NULL';
    }
    if (is_int($nilai)) {
        return (string) $nilai;
    }

    return "'" . str_replace(["\\", "'"], ["\\\\", "''"], $nilai) . "'";
}

function buatSlug(string $teks): string
{
    $teks = strtolower($teks);
    $teks = (string) preg_replace('/[^a-z0-9]+/', '-', $teks);

    return trim($teks, '-');
}

/** @param list<list<string|int|null>> $baris */
function sisipkan(string $tabel, array $kolom, array $baris): string
{
    $nilai = array_map(
        static fn (array $b): string => '(' . implode(', ', array_map('kutip', $b)) . ')',
        $baris,
    );

    return "INSERT INTO $tabel (" . implode(', ', $kolom) . ") VALUES\n    " . implode(",\n    ", $nilai) . ";\n\n";
}

// ---------------------------------------------------------------- kategori
$kategori = [
    1 => 'Kue dan Camilan',
    2 => 'Minuman dan Racikan',
    3 => 'Perawatan Diri',
    4 => 'Dekorasi dan Kriya',
    5 => 'Paket Hampers',
];

// ---------------------------------------------------------------- produk
// [kategori_id, nama, harga, stok, deskripsi]
$daftarProduk = [
    [1, 'Nastar Keju', 65000, 40, 'Nastar isi selai nanas buatan sendiri dengan taburan keju cheddar. Toples 250 g, renyah di luar dan lembut di dalam.'],
    [1, 'Kastengel Premium', 75000, 32, 'Kastengel keju gurih dari keju edam dan cheddar pilihan. Toples 250 g, cocok untuk suguhan tamu.'],
    [1, 'Putri Salju', 55000, 28, 'Kue kering lembut berselimut gula halus yang lumer di mulut. Toples 250 g.'],
    [1, 'Semprit Cokelat', 58000, 22, 'Kue semprit mentega dengan hiasan cokelat leleh. Toples 250 g.'],
    [1, 'Lapis Legit Mini', 90000, 4, 'Lapis legit 10 lapis dengan rempah hangat, dipotong kecil dalam satu kotak. Stok terbatas karena dipanggang per pesanan.'],
    [1, 'Brownies Panggang', 70000, 18, 'Brownies cokelat panggang dengan bagian tengah yang fudgy. Satu kotak isi 12 potong.'],
    [1, 'Keripik Pisang Madu', 32000, 45, 'Keripik pisang kepok tipis dilapis madu. Kemasan 200 g.'],
    [1, 'Rempeyek Kacang', 30000, 0, 'Rempeyek kacang tanah gurih dan renyah dengan bumbu daun jeruk. Kemasan 200 g. Sedang habis, produksi berikutnya minggu depan.'],
    [2, 'Teh Melati Kemasan', 45000, 50, 'Daun teh hijau dengan bunga melati asli, diseduh wangi dan menenangkan. Isi 20 kantong celup.'],
    [2, 'Kopi Gayo Bubuk', 55000, 35, 'Kopi arabika Gayo sangrai medium, digiling halus untuk seduh tubruk atau saring. Kemasan 100 g.'],
    [2, 'Wedang Jahe Instan', 38000, 30, 'Racikan jahe merah, serai, dan gula aren dalam bentuk serbuk siap seduh. Isi 10 sachet.'],
    [2, 'Madu Hutan Murni', 85000, 20, 'Madu hutan murni dari peternak lebah lokal tanpa campuran gula. Botol kaca 250 ml.'],
    [2, 'Sirup Markisa', 60000, 5, 'Sirup markisa asam-manis dari buah segar, tinggal ditambah air dingin atau soda. Botol 500 ml.'],
    [2, 'Cokelat Bubuk Dairi', 48000, 26, 'Bubuk cokelat murni dari biji kakao Sumatera Utara untuk minuman cokelat panas. Kemasan 150 g.'],
    [3, 'Sabun Kelapa dan Kopi', 35000, 38, 'Sabun batang buatan tangan dari minyak kelapa dan ampas kopi. Lembut untuk kulit, berat 100 g.'],
    [3, 'Lilin Aromaterapi Lavender', 68000, 24, 'Lilin soya beraroma lavender dalam gelas kaca, menyala sekitar 30 jam.'],
    [3, 'Lulur Kopi Gayo', 52000, 19, 'Lulur tubuh kopi Gayo dan gula untuk mengangkat sel kulit mati. Pot 150 g.'],
    [3, 'Minyak Kayu Putih Roll-on', 28000, 3, 'Minyak kayu putih dalam kemasan roll-on praktis untuk dibawa bepergian. Isi 10 ml.'],
    [3, 'Lip Balm Madu', 25000, 42, 'Pelembap bibir dari lilin lebah dan madu, tanpa pewangi buatan. Isi 8 g.'],
    [4, 'Karangan Pintu Natal Anyaman', 95000, 10, 'Karangan pintu dari rotan anyaman dengan hiasan buah pinus dan pita merah. Diameter 30 cm.'],
    [4, 'Hiasan Pohon Natal Rotan', 45000, 36, 'Satu set 6 hiasan pohon Natal berbentuk bintang dan lonceng dari rotan anyaman.'],
    [4, 'Kotak Kado Anyaman Bambu', 40000, 27, 'Kotak kado dari anyaman bambu yang bisa dipakai ulang sebagai wadah serbaguna. Ukuran 20 x 15 cm.'],
    [4, 'Taplak Tenun Mini', 85000, 14, 'Taplak meja kecil dari kain tenun tangan dengan motif tradisional. Ukuran 60 x 60 cm.'],
    [4, 'Gantungan Kunci Batik', 30000, 48, 'Satu set 3 gantungan kunci dari kain batik tulis dengan motif berbeda.'],
    [5, 'Hampers Natal Klasik', 195000, 15, 'Berisi nastar keju, kastengel premium, dan teh melati dalam kotak anyaman bambu. Pilihan paling banyak dikirim untuk keluarga.'],
    [5, 'Hampers Manis Keluarga', 260000, 12, 'Berisi nastar keju, putri salju, brownies panggang, dan madu hutan murni. Cukup untuk dibagi satu keluarga besar.'],
    [5, 'Hampers Hangat Malam', 175000, 17, 'Berisi kopi Gayo, cokelat bubuk Dairi, dan lilin aromaterapi lavender untuk malam yang tenang.'],
    [5, 'Hampers Perawatan Diri', 210000, 11, 'Berisi lilin aromaterapi lavender, sabun kelapa dan kopi, lulur kopi Gayo, serta lip balm madu.'],
    [5, 'Hampers Nusantara Mini', 120000, 25, 'Berisi keripik pisang madu, putri salju, dan wedang jahe instan. Ukuran ringkas untuk kolega atau tetangga.'],
    [5, 'Hampers Tahun Baru Premium', 350000, 6, 'Berisi lapis legit mini, kastengel premium, madu hutan murni, kopi Gayo, dan karangan pintu kecil. Kemasan kotak premium.'],
];

$produk = [];
$idProduk = [];
foreach ($daftarProduk as $indeks => [$idKategori, $nama, $harga, $stok, $deskripsi]) {
    $id = $indeks + 1;
    $slug = buatSlug($nama);
    $idProduk[$nama] = $id;
    $dibuat = date('Y-m-d H:i:s', strtotime('2026-09-15 09:00:00') + $id * 3600 * 7);
    $produk[$id] = ['harga' => $harga, 'nama' => $nama];
    $barisProduk[] = [$id, $idKategori, $nama, $slug, $deskripsi, $harga, $stok, "assets/images/produk/$slug.jpg", 1, $dibuat, $dibuat];
}

// ---------------------------------------------------------------- pengguna
$hash = password_hash(KATA_SANDI_DEMO, PASSWORD_BCRYPT);
$daftarPengguna = [
    // id, nama, email, telepon, peran
    [1, 'Admin Kado Nusantara', 'admin@kadonusantara.test', '081200000001', 'admin'],
    [2, 'Sari Wulandari', 'sari@contoh.test', '081200000002', 'pelanggan'],
    [3, 'Budi Santoso', 'budi@contoh.test', '081200000003', 'pelanggan'],
    // Pelanggan berikut hanya untuk membentuk riwayat pembelian yang bervariasi.
    [4, 'Dewi Lestari', 'dewi@contoh.test', '081200000004', 'pelanggan'],
    [5, 'Agus Pratama', 'agus@contoh.test', '081200000005', 'pelanggan'],
    [6, 'Rina Handayani', 'rina@contoh.test', '081200000006', 'pelanggan'],
    [7, 'Yoga Permana', 'yoga@contoh.test', '081200000007', 'pelanggan'],
    [8, 'Maya Anggraini', 'maya@contoh.test', '081200000008', 'pelanggan'],
    [9, 'Hendra Wijaya', 'hendra@contoh.test', '081200000009', 'pelanggan'],
    [10, 'Lina Marlina', 'lina@contoh.test', '081200000010', 'pelanggan'],
];
$barisPengguna = [];
foreach ($daftarPengguna as [$id, $nama, $email, $telepon, $peran]) {
    $barisPengguna[] = [$id, $nama, $email, $hash, $telepon, $peran, '2026-09-10 08:00:00'];
}

// ---------------------------------------------------------------- pola pembelian
// Pola disengaja agar rekomendasi "dibeli bersama" tampak bermakna saat demo.
$pola = [
    'camilan_teh' => [['Nastar Keju', 'Kastengel Premium', 'Teh Melati Kemasan'], 22],
    'ngopi_malam' => [['Kopi Gayo Bubuk', 'Cokelat Bubuk Dairi', 'Brownies Panggang'], 14],
    'perawatan' => [['Lilin Aromaterapi Lavender', 'Sabun Kelapa dan Kopi', 'Lulur Kopi Gayo'], 16],
    'hampers' => [['Hampers Natal Klasik', 'Keripik Pisang Madu', 'Kotak Kado Anyaman Bambu'], 12],
    'dekorasi' => [['Karangan Pintu Natal Anyaman', 'Hiasan Pohon Natal Rotan', 'Lilin Aromaterapi Lavender'], 10],
    'manis_madu' => [['Nastar Keju', 'Putri Salju', 'Madu Hutan Murni'], 10],
    'jahe_hangat' => [['Wedang Jahe Instan', 'Madu Hutan Murni', 'Minyak Kayu Putih Roll-on'], 8],
];
$bobotTotal = array_sum(array_column($pola, 1));

function pilihPola(array $pola, int $bobotTotal): array
{
    $acak = mt_rand(1, $bobotTotal);
    foreach ($pola as [$isi, $bobot]) {
        $acak -= $bobot;
        if ($acak <= 0) {
            return $isi;
        }
    }

    return array_key_first($pola) !== null ? $pola[array_key_first($pola)][0] : [];
}

$namaSemuaProduk = array_keys($idProduk);

// ---------------------------------------------------------------- pesanan
$ongkos = ['reguler' => 15000, 'ekspres' => 30000];
$alamat = [
    'Jl. Mawar No. 12, Kelurahan Rungkut, Surabaya 60293',
    'Jl. Dr. Soetomo No. 45, Wonokromo, Surabaya 60243',
    'Perumahan Griya Asri Blok C-7, Sidoarjo 61254',
    'Jl. Veteran No. 8, Kota Malang 65145',
    'Jl. Diponegoro No. 101, Gubeng, Surabaya 60265',
];
$ucapan = ['Selamat Natal dan Tahun Baru!', 'Semoga sehat dan bahagia selalu.', 'Terima kasih untuk tahun ini.', null, null, null];
$pelangganPesanan = [4, 5, 6, 7, 8, 9, 10, 2, 3]; // 2 dan 3 sengaja jarang agar riwayat demo pendek

$kodeTerpakai = [];
$pesananRekam = [];
$itemRekam = [];
$pembayaranRekam = [];
$idPesanan = 0;
$idItem = 0;
$idPembayaran = 0;

function kodePesanan(string $tanggal, array &$terpakai): string
{
    $huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    do {
        $akhir = '';
        for ($i = 0; $i < 4; $i++) {
            $akhir .= $huruf[mt_rand(0, strlen($huruf) - 1)];
        }
        $kode = 'KN-' . str_replace('-', '', $tanggal) . '-' . $akhir;
    } while (isset($terpakai[$kode]));
    $terpakai[$kode] = true;

    return $kode;
}

/**
 * @param array<string, int> $barisJumlah nama produk => jumlah
 */
function tambahPesanan(
    int $idPengguna,
    string $tanggalWaktu,
    string $status,
    array $barisJumlah,
    string $statusPembayaran,
    array &$pesananRekam,
    array &$itemRekam,
    array &$pembayaranRekam,
    int &$idPesanan,
    int &$idItem,
    int &$idPembayaran,
    array &$kodeTerpakai,
    array $idProduk,
    array $produk,
    array $ongkos,
    array $alamat,
    array $ucapan,
    array $daftarPengguna,
): void {
    $idPesanan++;
    $kode = kodePesanan(substr($tanggalWaktu, 0, 10), $kodeTerpakai);
    $subtotal = 0;
    foreach ($barisJumlah as $nama => $jumlah) {
        $idItem++;
        $id = $idProduk[$nama];
        $harga = $produk[$id]['harga'];
        $subtotal += $harga * $jumlah;
        $itemRekam[] = [$idItem, $idPesanan, $id, $nama, $harga, $jumlah];
    }
    $metodePengiriman = mt_rand(1, 100) <= 70 ? 'reguler' : 'ekspres';
    $biayaKirim = $ongkos[$metodePengiriman];
    $pengguna = $daftarPengguna[$idPengguna - 1];
    $resi = in_array($status, ['dikirim', 'selesai'], true) ? 'JNE' . mt_rand(10000000, 99999999) : null;
    $pesananRekam[] = [
        $idPesanan, $kode, $idPengguna, $status, $pengguna[1], $pengguna[3],
        $alamat[mt_rand(0, count($alamat) - 1)], $metodePengiriman, $biayaKirim, $subtotal,
        $subtotal + $biayaKirim, $ucapan[mt_rand(0, count($ucapan) - 1)], $resi, $tanggalWaktu, $tanggalWaktu,
    ];

    $idPembayaran++;
    $metodeBayar = mt_rand(1, 100) <= 55 ? 'transfer_bank' : 'dompet_digital';
    $dibayarPada = $statusPembayaran === 'berhasil'
        ? date('Y-m-d H:i:s', strtotime($tanggalWaktu) + mt_rand(300, 7200))
        : null;
    $pembayaranRekam[] = [$idPembayaran, $idPesanan, $metodeBayar, $statusPembayaran, 'SIM-' . strtoupper(substr(md5($kode), 0, 10)), $dibayarPada];
}

$mulai = strtotime('2026-10-01 08:00:00');
$akhirRentang = strtotime('2026-12-07 20:00:00');

$rencanaPesanan = [];
for ($i = 0; $i < JUMLAH_PESANAN_VALID; $i++) {
    $rencanaPesanan[] = $mulai + (int) (($akhirRentang - $mulai) * $i / JUMLAH_PESANAN_VALID) + mt_rand(0, 3600 * 5);
}

// Riwayat khusus akun demo agar "Pilihan untuk Anda" langsung terlihat:
// Sari (id 2) pernah membeli nastar + madu; Budi (id 3) hanya kopi + cokelat.
$riwayatKhusus = [
    2 => [['Nastar Keju' => 2, 'Madu Hutan Murni' => 1]],
    3 => [['Kopi Gayo Bubuk' => 1, 'Cokelat Bubuk Dairi' => 1]],
];

foreach ($rencanaPesanan as $urutan => $waktu) {
    $idPengguna = $pelangganPesanan[$urutan % 7]; // hanya 4..10 untuk pesanan acak
    $isi = pilihPola($pola, $bobotTotal);
    // Ambil 2-3 item dari pola, lalu kadang tambah satu produk acak (kebisingan alami).
    shuffle($isi);
    $isi = array_slice($isi, 0, mt_rand(2, 3));
    if (mt_rand(1, 100) <= 25) {
        $isi[] = $namaSemuaProduk[mt_rand(0, count($namaSemuaProduk) - 1)];
    }
    $baris = [];
    foreach (array_unique($isi) as $nama) {
        $baris[$nama] = mt_rand(1, 100) <= 80 ? 1 : mt_rand(2, 3);
    }

    $hari = (int) (($waktu - $mulai) / 86400);
    $status = match (true) {
        $hari < 40 => 'selesai',
        $hari < 55 => mt_rand(0, 3) === 0 ? 'dikirim' : 'selesai',
        $hari < 63 => ['dikirim', 'diproses', 'selesai'][mt_rand(0, 2)],
        default => ['diproses', 'dibayar', 'dikirim'][mt_rand(0, 2)],
    };

    tambahPesanan(
        $idPengguna, date('Y-m-d H:i:s', $waktu), $status, $baris, 'berhasil',
        $pesananRekam, $itemRekam, $pembayaranRekam, $idPesanan, $idItem, $idPembayaran,
        $kodeTerpakai, $idProduk, $produk, $ongkos, $alamat, $ucapan, $daftarPengguna,
    );
}

foreach ($riwayatKhusus as $idPengguna => $daftar) {
    foreach ($daftar as $baris) {
        tambahPesanan(
            $idPengguna, '2026-11-20 10:15:00', 'selesai', $baris, 'berhasil',
            $pesananRekam, $itemRekam, $pembayaranRekam, $idPesanan, $idItem, $idPembayaran,
            $kodeTerpakai, $idProduk, $produk, $ongkos, $alamat, $ucapan, $daftarPengguna,
        );
    }
}

// Pesanan yang belum dibayar dan yang dibatalkan: tidak dihitung dalam rekomendasi (bukan pesanan valid).
$tidakValid = [
    [6, '2026-12-08 09:30:00', 'menunggu_pembayaran', ['Hampers Hangat Malam' => 1], 'menunggu'],
    [7, '2026-12-08 14:05:00', 'menunggu_pembayaran', ['Nastar Keju' => 2, 'Teh Melati Kemasan' => 1], 'menunggu'],
    [8, '2026-12-08 19:40:00', 'menunggu_pembayaran', ['Lilin Aromaterapi Lavender' => 1], 'menunggu'],
    [9, '2026-11-12 11:00:00', 'dibatalkan', ['Hampers Perawatan Diri' => 1], 'menunggu'],
    [10, '2026-11-18 16:20:00', 'dibatalkan', ['Karangan Pintu Natal Anyaman' => 1, 'Hiasan Pohon Natal Rotan' => 1], 'menunggu'],
    [5, '2026-11-27 13:10:00', 'dibatalkan', ['Kopi Gayo Bubuk' => 2], 'menunggu'],
];
foreach ($tidakValid as [$idPengguna, $waktu, $status, $baris, $statusBayar]) {
    tambahPesanan(
        $idPengguna, $waktu, $status, $baris, $statusBayar,
        $pesananRekam, $itemRekam, $pembayaranRekam, $idPesanan, $idItem, $idPembayaran,
        $kodeTerpakai, $idProduk, $produk, $ongkos, $alamat, $ucapan, $daftarPengguna,
    );
}

// ---------------------------------------------------------------- tulis berkas
$sql = "-- Data demo Kado Nusantara. DIBUAT OTOMATIS oleh database/pembuat_data_demo.php; jangan sunting manual.\n"
    . "-- Impor SETELAH skema.sql ke basis data yang masih kosong.\n"
    . "-- Akun demo (kata sandi semua akun: " . KATA_SANDI_DEMO . "):\n"
    . "--   admin     admin@kadonusantara.test\n"
    . "--   pelanggan sari@contoh.test (riwayat: nastar + madu), budi@contoh.test (riwayat: kopi + cokelat)\n\n"
    . "SET NAMES utf8mb4;\n\nSTART TRANSACTION;\n\n";

$sql .= sisipkan('kategori', ['id', 'nama', 'slug'], array_map(
    static fn (int $id, string $nama): array => [$id, $nama, buatSlug($nama)],
    array_keys($kategori),
    array_values($kategori),
));
$sql .= sisipkan('pengguna', ['id', 'nama', 'email', 'kata_sandi_hash', 'telepon', 'peran', 'dibuat_pada'], $barisPengguna);
$sql .= sisipkan('produk', ['id', 'kategori_id', 'nama', 'slug', 'deskripsi', 'harga', 'stok', 'gambar', 'aktif', 'dibuat_pada', 'diperbarui_pada'], $barisProduk);
$sql .= sisipkan('pesanan', [
    'id', 'kode_pesanan', 'pengguna_id', 'status', 'nama_penerima', 'telepon_penerima', 'alamat_pengiriman',
    'metode_pengiriman', 'ongkos_kirim', 'subtotal', 'total', 'kartu_ucapan', 'nomor_resi', 'dibuat_pada', 'diperbarui_pada',
], $pesananRekam);
$sql .= sisipkan('item_pesanan', ['id', 'pesanan_id', 'produk_id', 'nama_produk', 'harga_satuan', 'jumlah'], $itemRekam);
$sql .= sisipkan('pembayaran', ['id', 'pesanan_id', 'metode', 'status', 'kode_referensi', 'dibayar_pada'], $pembayaranRekam);
$sql .= "COMMIT;\n";

file_put_contents(__DIR__ . '/data_awal.sql', $sql);

echo 'Selesai: ' . count($barisProduk) . ' produk, ' . count($daftarPengguna) . ' pengguna, '
    . count($pesananRekam) . " pesanan, " . count($itemRekam) . " item.\n";
