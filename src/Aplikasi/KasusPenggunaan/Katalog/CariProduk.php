<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Katalog;

use KadoNusantara\Domain\Nilai\FilterProduk;
use KadoNusantara\Domain\Nilai\HalamanProduk;
use KadoNusantara\Domain\Repositori\RepositoriProduk;

final class CariProduk
{
    public function __construct(
        private readonly RepositoriProduk $repositoriProduk,
        private readonly int $ukuranHalaman,
    ) {
    }

    public function jalankan(FilterProduk $filter, int $halaman): HalamanProduk
    {
        return $this->repositoriProduk->cari($filter, max(1, $halaman), $this->ukuranHalaman);
    }
}
