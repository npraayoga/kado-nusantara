<?php

declare(strict_types=1);

/**
 * Uji skrip logika rekomendasi (PRD Bagian 6 dan 13/F3).
 *
 * Jalankan: php tools/uji_rekomendasi.php
 * Bagian 1 murni (tanpa basis data): mereproduksi contoh perhitungan di PRD dan aturan fallback.
 * Bagian 2 opsional: bila basis data tersedia (KADO_NAMA_DB boleh diatur), hasil SQL dibandingkan
 * dengan perhitungan brute-force independen dari tabel mentah.
 */

require __DIR__ . '/../src/Bootstrap/Pemuat.php';

use KadoNusantara\Bootstrap\Pemuat;
use KadoNusantara\Domain\Layanan\PenyusunRekomendasi;
use KadoNusantara\Domain\Nilai\KeterkaitanProduk;
use KadoNusantara\Domain\Nilai\ProdukTerlaris;
use KadoNusantara\Infrastruktur\BasisData\KoneksiBasisData;
use KadoNusantara\Infrastruktur\BasisData\RepositoriRekomendasiPdo;

Pemuat::daftarkan(__DIR__ . '/../src');

$gagal = 0;
$total = 0;

function periksa(string $nama, mixed $diharapkan, mixed $hasil): void
{
    global $gagal, $total;
    $total++;
    if ($diharapkan === $hasil) {
        echo "  [lolos] $nama\n";

        return;
    }
    $gagal++;
    echo "  [GAGAL] $nama\n    diharapkan: " . json_encode($diharapkan) . "\n    hasil     : " . json_encode($hasil) . "\n";
}

/**
 * Hitung keterkaitan dari daftar pesanan (id pesanan => daftar id produk), meniru kueri SQL.
 *
 * @param array<int, list<int>> $pesanan
 * @param list<int> $asal
 * @param array<int, int> $terjual
 * @return list<KeterkaitanProduk>
 */
function hitungKeterkaitan(array $pesanan, array $asal, array $terjual): array
{
    $jumlah = [];
    foreach ($pesanan as $isi) {
        foreach ($isi as $p) {
            if (!in_array($p, $asal, true)) {
                continue;
            }
            foreach ($isi as $q) {
                if ($q !== $p) {
                    $jumlah[$p][$q] = ($jumlah[$p][$q] ?? 0) + 1;
                }
            }
        }
    }
    $hasil = [];
    foreach ($jumlah as $p => $baris) {
        foreach ($baris as $q => $n) {
            $hasil[] = new KeterkaitanProduk($p, $q, $n, $terjual[$q] ?? 0);
        }
    }

    return $hasil;
}

echo "== Bagian 1: contoh perhitungan PRD (Nastar=1, Kastengel=2, Teh=3, Lilin=4, Madu=5)\n";
$pesananContoh = [
    1 => [1, 2, 3],
    2 => [1, 2],
    3 => [1, 3, 4],
    4 => [2, 5],
    5 => [1, 2, 5],
];
$terjualContoh = [];
foreach ($pesananContoh as $isi) {
    foreach ($isi as $p) {
        $terjualContoh[$p] = ($terjualContoh[$p] ?? 0) + 1;
    }
}
$penyusun = new PenyusunRekomendasi();
$tanpaFallback = [];

$keterkaitanNastar = hitungKeterkaitan($pesananContoh, [1], $terjualContoh);
$skorNastar = [];
foreach ($keterkaitanNastar as $k) {
    $skorNastar[$k->produkTerkaitId] = $k->jumlahPesanan;
}
ksort($skorNastar);
periksa('co(Nastar, ...): Kastengel 3, Teh 2, Lilin 1, Madu 1', [2 => 3, 3 => 2, 4 => 1, 5 => 1], $skorNastar);
periksa('produk terkait Nastar: Kastengel, Teh, lalu seri Lilin/Madu dipecah total terjual (Madu 2 > Lilin 1)',
    [2, 3, 5, 4], $penyusun->susunTerkait(1, $keterkaitanNastar, $tanpaFallback, $tanpaFallback));

$keterkaitanH = hitungKeterkaitan($pesananContoh, [1, 5], $terjualContoh);
$personal = $penyusun->susunPersonal([1, 5], $keterkaitanH, []);
periksa('H={Nastar, Madu}: Kastengel(5) lalu Teh(2) lalu Lilin(1)', [2, 3, 4], $personal);

echo "== Aturan umum\n";
$terlaris = array_map(
    static fn (int $id, int $n): ProdukTerlaris => new ProdukTerlaris($id, $n),
    [10, 11, 12, 13, 14, 15],
    [9, 8, 7, 6, 5, 4],
);
periksa('tanpa keterkaitan: lengkapi dari terlaris, jumlah tepat 4',
    [10, 11, 12, 13], $penyusun->susunTerkait(99, [], [], $terlaris));
periksa('terlaris kategori didahulukan sebelum global',
    [20, 21, 10, 11], $penyusun->susunTerkait(99, [], [new ProdukTerlaris(20, 5), new ProdukTerlaris(21, 3)], $terlaris));
periksa('produk yang sedang dilihat tidak pernah muncul',
    [11, 12, 13, 14], $penyusun->susunTerkait(10, [], [], $terlaris));
periksa('personal: produk di H tidak muncul, fallback dari terlaris',
    [12, 13, 14, 15], $penyusun->susunPersonal([10, 11], [], $terlaris));
periksa('tanpa riwayat: terlaris global 4 teratas', [10, 11, 12, 13], $penyusun->susunTerlaris($terlaris));
periksa('data kurang dari 4: hasil apa adanya tanpa duplikat',
    [10, 11], $penyusun->susunTerlaris([new ProdukTerlaris(10, 1), new ProdukTerlaris(11, 1), new ProdukTerlaris(10, 1)]));

$kk = [new KeterkaitanProduk(1, 7, 2, 5), new KeterkaitanProduk(1, 8, 2, 9), new KeterkaitanProduk(1, 6, 2, 9)];
periksa('seri skor: total terjual menurun, lalu id menaik', [6, 8, 7], $penyusun->susunTerkait(1, $kk, [], []));
periksa('deterministik: urutan masukan acak menghasilkan hasil sama',
    $penyusun->susunTerkait(1, $kk, [], []), $penyusun->susunTerkait(1, array_reverse($kk), [], []));

echo "== Bagian 2: SQL dibandingkan dengan brute-force dari tabel mentah\n";
try {
    $konfigurasi = require __DIR__ . '/../config/basis_data.php';
    $uji = getenv('KADO_NAMA_DB');
    if (is_string($uji) && $uji !== '') {
        $konfigurasi['nama_basis_data'] = $uji;
    }
    $koneksi = new KoneksiBasisData($konfigurasi);
    $pdo = $koneksi->ambil();
    $repo = new RepositoriRekomendasiPdo($koneksi);

    $valid = "'dibayar','diproses','dikirim','selesai'";
    $pesananDb = [];
    foreach ($pdo->query("SELECT i.pesanan_id, i.produk_id FROM item_pesanan i JOIN pesanan o ON o.id=i.pesanan_id WHERE o.status IN ($valid)") as $b) {
        $pesananDb[(int) $b['pesanan_id']][] = (int) $b['produk_id'];
    }
    $terjualDb = [];
    foreach ($pdo->query("SELECT i.produk_id, SUM(i.jumlah) n FROM item_pesanan i JOIN pesanan o ON o.id=i.pesanan_id WHERE o.status IN ($valid) GROUP BY i.produk_id") as $b) {
        $terjualDb[(int) $b['produk_id']] = (int) $b['n'];
    }
    $layak = [];
    foreach ($pdo->query('SELECT id FROM produk WHERE aktif = 1 AND stok > 0') as $b) {
        $layak[(int) $b['id']] = true;
    }
    $semuaId = array_map('intval', $pdo->query('SELECT id FROM produk ORDER BY id')->fetchAll(PDO::FETCH_COLUMN));

    $sama = 0;
    foreach ($semuaId as $id) {
        $sql = $repo->ambilKeterkaitan([$id]);
        $brute = array_values(array_filter(
            hitungKeterkaitan($pesananDb, [$id], $terjualDb),
            static fn (KeterkaitanProduk $k): bool => isset($layak[$k->produkTerkaitId]),
        ));
        $normal = static function (array $daftar): array {
            $hasil = array_map(static fn (KeterkaitanProduk $k): array => [$k->produkAsalId, $k->produkTerkaitId, $k->jumlahPesanan, $k->totalTerjualTerkait], $daftar);
            sort($hasil);

            return $hasil;
        };
        if ($normal($sql) === $normal($brute)) {
            $sama++;
        } else {
            periksa("keterkaitan produk #$id sama dengan brute-force", $normal($brute), $normal($sql));
        }
    }
    periksa('keterkaitan semua produk (' . count($semuaId) . ') identik antara SQL dan brute-force', count($semuaId), $sama);

    $riwayatSari = $repo->ambilRiwayatProduk(2);
    $personalSari = $penyusun->susunPersonal($riwayatSari, $repo->ambilKeterkaitan($riwayatSari), $repo->ambilTerlaris(4 + count($riwayatSari)));
    periksa('personal akun demo Sari: tidak memuat produk yang pernah dibeli', [], array_values(array_intersect($personalSari, $riwayatSari)));
    periksa('personal akun demo Sari: tepat 4 produk, semuanya aktif dan berstok', 4, count(array_filter($personalSari, static fn (int $id): bool => isset($layak[$id]))));
    echo '  (riwayat Sari: ' . implode(',', $riwayatSari) . ' -> rekomendasi: ' . implode(',', $personalSari) . ")\n";
} catch (Throwable $galat) {
    echo '  (dilewati: ' . $galat->getMessage() . ")\n";
}

echo "\n$total pemeriksaan, $gagal gagal.\n";
exit($gagal === 0 ? 0 : 1);
