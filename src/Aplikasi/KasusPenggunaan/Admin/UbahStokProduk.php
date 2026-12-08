<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Admin;

use KadoNusantara\Domain\Entitas\Produk;
use KadoNusantara\Domain\Pengecualian\DataTidakValid;
use KadoNusantara\Domain\Pengecualian\ProdukTidakDitemukan;
use KadoNusantara\Domain\Repositori\RepositoriProduk;

/** FR-18: ubah stok cepat; stok tidak boleh negatif. */
final class UbahStokProduk
{
    private const STOK_MAKSIMAL = 100000;

    public function __construct(private readonly RepositoriProduk $repositoriProduk)
    {
    }

    public function jalankan(int $id, int $stokBaru): Produk
    {
        if ($stokBaru < 0) {
            throw new DataTidakValid(['stok' => 'Stok tidak boleh kurang dari 0.']);
        }
        if ($stokBaru > self::STOK_MAKSIMAL) {
            throw new DataTidakValid(['stok' => 'Stok terlalu besar (maksimal ' . self::STOK_MAKSIMAL . ').']);
        }
        $produk = $this->repositoriProduk->cariBerdasarkanId($id) ?? throw new ProdukTidakDitemukan();
        $this->repositoriProduk->ubahStok($id, $stokBaru);

        return $produk;
    }
}
