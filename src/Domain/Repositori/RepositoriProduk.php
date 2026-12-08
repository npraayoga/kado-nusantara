<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Repositori;

use KadoNusantara\Domain\Entitas\Produk;
use KadoNusantara\Domain\Nilai\FilterProduk;
use KadoNusantara\Domain\Nilai\HalamanProduk;

interface RepositoriProduk
{
    public function cari(FilterProduk $filter, int $halaman, int $ukuranHalaman): HalamanProduk;

    /** Hanya produk aktif. */
    public function cariAktifBerdasarkanSlug(string $slug): ?Produk;

    /** @return list<Produk> produk aktif terbaru */
    public function terbaru(int $jumlah): array;
}
