<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Admin;

use KadoNusantara\Domain\Entitas\Produk;
use KadoNusantara\Domain\Pengecualian\ProdukTidakDitemukan;
use KadoNusantara\Domain\Repositori\RepositoriProduk;

final class AmbilProdukAdmin
{
    public function __construct(private readonly RepositoriProduk $repositoriProduk)
    {
    }

    public function jalankan(int $id): Produk
    {
        return $this->repositoriProduk->cariBerdasarkanId($id) ?? throw new ProdukTidakDitemukan();
    }
}
