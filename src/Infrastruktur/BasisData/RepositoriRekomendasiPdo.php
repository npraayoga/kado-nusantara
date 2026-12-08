<?php

declare(strict_types=1);

namespace KadoNusantara\Infrastruktur\BasisData;

use KadoNusantara\Domain\Nilai\KeterkaitanProduk;
use KadoNusantara\Domain\Nilai\ProdukTerlaris;
use KadoNusantara\Domain\Repositori\RepositoriRekomendasi;
use PDO;

final class RepositoriRekomendasiPdo implements RepositoriRekomendasi
{
    public function __construct(private readonly KoneksiBasisData $koneksi)
    {
    }

    public function ambilKeterkaitan(array $daftarProdukId): array
    {
        if ($daftarProdukId === []) {
            return [];
        }
        $tandaTanya = implode(',', array_fill(0, count($daftarProdukId), '?'));

        // Self-join item_pesanan pada pesanan_id: pasangan produk yang muncul dalam satu pesanan valid.
        $sql = 'SELECT a.produk_id AS asal, b.produk_id AS terkait,
                       COUNT(DISTINCT a.pesanan_id) AS jumlah, COALESCE(t.terjual, 0) AS terjual
                FROM item_pesanan a
                JOIN pesanan o ON o.id = a.pesanan_id AND o.status IN (' . KuerPenjualan::daftarStatusValid() . ')
                JOIN item_pesanan b ON b.pesanan_id = a.pesanan_id AND b.produk_id <> a.produk_id
                JOIN produk p ON p.id = b.produk_id AND p.aktif = 1 AND p.stok > 0
                LEFT JOIN (' . KuerPenjualan::subkuerTerjual() . ') t ON t.produk_id = b.produk_id
                WHERE a.produk_id IN (' . $tandaTanya . ')
                GROUP BY a.produk_id, b.produk_id, t.terjual';
        $pernyataan = $this->koneksi->ambil()->prepare($sql);
        $pernyataan->execute(array_values($daftarProdukId));

        return array_map(
            static fn (array $b): KeterkaitanProduk => new KeterkaitanProduk((int) $b['asal'], (int) $b['terkait'], (int) $b['jumlah'], (int) $b['terjual']),
            $pernyataan->fetchAll(),
        );
    }

    public function ambilRiwayatProduk(int $penggunaId): array
    {
        $pernyataan = $this->koneksi->ambil()->prepare(
            'SELECT DISTINCT ip.produk_id
             FROM item_pesanan ip
             JOIN pesanan o ON o.id = ip.pesanan_id
             WHERE o.pengguna_id = :pengguna AND o.status IN (' . KuerPenjualan::daftarStatusValid() . ')
             ORDER BY ip.produk_id ASC',
        );
        $pernyataan->execute(['pengguna' => $penggunaId]);

        return array_map('intval', $pernyataan->fetchAll(PDO::FETCH_COLUMN));
    }

    public function ambilTerlaris(int $batas, ?int $kategoriId = null): array
    {
        $sql = 'SELECT p.id, COALESCE(t.terjual, 0) AS terjual
                FROM produk p
                LEFT JOIN (' . KuerPenjualan::subkuerTerjual() . ') t ON t.produk_id = p.id
                WHERE p.aktif = 1 AND p.stok > 0'
            . ($kategoriId !== null ? ' AND p.kategori_id = :kategori' : '') . '
                ORDER BY terjual DESC, CASE WHEN COALESCE(t.terjual, 0) = 0 THEN p.dibuat_pada END DESC, p.id ASC
                LIMIT :batas';
        $pernyataan = $this->koneksi->ambil()->prepare($sql);
        if ($kategoriId !== null) {
            $pernyataan->bindValue(':kategori', $kategoriId, PDO::PARAM_INT);
        }
        $pernyataan->bindValue(':batas', $batas, PDO::PARAM_INT);
        $pernyataan->execute();

        return array_map(
            static fn (array $b): ProdukTerlaris => new ProdukTerlaris((int) $b['id'], (int) $b['terjual']),
            $pernyataan->fetchAll(),
        );
    }
}
