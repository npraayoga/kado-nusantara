<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Admin;

use KadoNusantara\Domain\Entitas\Produk;
use KadoNusantara\Domain\Pengecualian\ProdukTidakDitemukan;
use KadoNusantara\Domain\Repositori\RepositoriProduk;

/** BR-07: produk tidak pernah dihapus, hanya diaktifkan atau dinonaktifkan. */
final class UbahStatusProduk
{
    public function __construct(private readonly RepositoriProduk $repositoriProduk)
    {
    }

    public function jalankan(int $id, bool $aktif): Produk
    {
        $produk = $this->repositoriProduk->cariBerdasarkanId($id) ?? throw new ProdukTidakDitemukan();
        $this->repositoriProduk->ubahStatusAktif($id, $aktif);

        return $produk;
    }
}
