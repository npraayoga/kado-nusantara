<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Katalog;

use KadoNusantara\Domain\Repositori\RepositoriKategori;
use KadoNusantara\Domain\Repositori\RepositoriProduk;

final class TampilkanBeranda
{
    private const JUMLAH_PRODUK_TERBARU = 8;

    public function __construct(
        private readonly RepositoriKategori $repositoriKategori,
        private readonly RepositoriProduk $repositoriProduk,
    ) {
    }

    public function jalankan(): DataBeranda
    {
        return new DataBeranda(
            $this->repositoriKategori->semua(),
            $this->repositoriProduk->terbaru(self::JUMLAH_PRODUK_TERBARU),
        );
    }
}
