<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Nilai;

use KadoNusantara\Domain\Entitas\Produk;

/** Satu halaman hasil katalog beserta informasi paginasi. */
final class HalamanProduk
{
    /** @param list<Produk> $daftarProduk */
    public function __construct(
        public readonly array $daftarProduk,
        public readonly int $totalProduk,
        public readonly int $halaman,
        public readonly int $ukuranHalaman,
    ) {
    }

    public function totalHalaman(): int
    {
        return max(1, (int) ceil($this->totalProduk / max(1, $this->ukuranHalaman)));
    }
}
