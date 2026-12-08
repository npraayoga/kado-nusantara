<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang;

use KadoNusantara\Domain\Entitas\Produk;

final class BarisKeranjang
{
    public function __construct(
        public readonly Produk $produk,
        public readonly int $jumlah,
    ) {
    }

    public function subtotal(): int
    {
        return $this->produk->harga * $this->jumlah;
    }
}
