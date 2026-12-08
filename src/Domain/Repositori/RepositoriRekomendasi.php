<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Repositori;

use KadoNusantara\Domain\Nilai\KeterkaitanProduk;
use KadoNusantara\Domain\Nilai\ProdukTerlaris;

/**
 * Sumber data mentah rekomendasi. Semua hasil hanya memuat produk aktif dengan stok > 0 (FR-15)
 * dan hanya menghitung pesanan valid (BR-08).
 */
interface RepositoriRekomendasi
{
    /**
     * Untuk setiap pasangan (P dalam $daftarProdukId, Q lain yang pernah sepesanan dengan P): co(P, Q).
     *
     * @param list<int> $daftarProdukId
     * @return list<KeterkaitanProduk>
     */
    public function ambilKeterkaitan(array $daftarProdukId): array;

    /**
     * Produk yang pernah dibeli pelanggan pada pesanan valid (himpunan H).
     *
     * @return list<int>
     */
    public function ambilRiwayatProduk(int $penggunaId): array;

    /**
     * Terlaris menurun (seri: id menaik). Bila belum ada penjualan sama sekali, urut produk terbaru.
     *
     * @return list<ProdukTerlaris>
     */
    public function ambilTerlaris(int $batas, ?int $kategoriId = null): array;
}
