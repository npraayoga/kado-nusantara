<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang;

use KadoNusantara\Aplikasi\Kontrak\PenyimpanKeranjang;
use KadoNusantara\Domain\Pengecualian\ProdukTidakDitemukan;
use KadoNusantara\Domain\Pengecualian\StokTidakCukup;
use KadoNusantara\Domain\Repositori\RepositoriProduk;

final class TambahKeKeranjang
{
    public function __construct(
        private readonly PenyimpanKeranjang $penyimpan,
        private readonly RepositoriProduk $repositoriProduk,
    ) {
    }

    public function jalankan(int $produkId, int $jumlah): HasilKeranjang
    {
        $produk = $this->repositoriProduk->cariBerdasarkanDaftarId([$produkId])[$produkId] ?? null;
        if ($produk === null || !$produk->aktif) {
            throw new ProdukTidakDitemukan();
        }

        $keranjang = $this->penyimpan->ambil();
        $jumlahBaru = $keranjang->jumlahUntuk($produkId) + max(1, $jumlah);
        if ($jumlahBaru > $produk->stok()) {
            throw new StokTidakCukup($produk->nama, $produk->stok());
        }

        $keranjang->tambah($produkId, max(1, $jumlah));
        $this->penyimpan->simpan($keranjang);

        return new HasilKeranjang($produk->nama, $keranjang->jumlahItem());
    }
}
