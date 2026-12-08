<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Katalog;

use KadoNusantara\Domain\Entitas\Kategori;
use KadoNusantara\Domain\Entitas\Produk;

final class DataBeranda
{
    /**
     * @param list<Kategori> $kategori
     * @param list<Produk> $produkTerbaru
     */
    public function __construct(
        public readonly array $kategori,
        public readonly array $produkTerbaru,
    ) {
    }
}
