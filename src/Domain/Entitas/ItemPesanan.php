<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Entitas;

/** Baris pesanan; nama dan harga adalah salinan saat checkout (BR-03). */
final class ItemPesanan
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $produkId,
        public readonly string $namaProduk,
        public readonly int $hargaSatuan,
        public readonly int $jumlah,
    ) {
    }

    public function hitungSubtotal(): int
    {
        return $this->hargaSatuan * $this->jumlah;
    }
}
