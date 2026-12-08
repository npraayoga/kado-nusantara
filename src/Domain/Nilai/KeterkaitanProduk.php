<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Nilai;

/** co(asal, terkait): jumlah pesanan valid yang memuat kedua produk, plus total terjual produk terkait untuk pemecah seri. */
final class KeterkaitanProduk
{
    public function __construct(
        public readonly int $produkAsalId,
        public readonly int $produkTerkaitId,
        public readonly int $jumlahPesanan,
        public readonly int $totalTerjualTerkait,
    ) {
    }
}
