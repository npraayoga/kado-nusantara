<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Katalog;

use KadoNusantara\Domain\Entitas\Produk;
use KadoNusantara\Domain\Pengecualian\ProdukTidakDitemukan;
use KadoNusantara\Domain\Repositori\RepositoriProduk;

final class AmbilDetailProduk
{
    public function __construct(private readonly RepositoriProduk $repositoriProduk)
    {
    }

    public function jalankan(string $slug): Produk
    {
        return $this->repositoriProduk->cariAktifBerdasarkanSlug($slug) ?? throw new ProdukTidakDitemukan();
    }
}
