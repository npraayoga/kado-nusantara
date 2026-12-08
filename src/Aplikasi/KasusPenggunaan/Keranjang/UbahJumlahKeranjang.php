<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang;

use KadoNusantara\Aplikasi\Kontrak\PenyimpanKeranjang;
use KadoNusantara\Domain\Pengecualian\ProdukTidakDitemukan;
use KadoNusantara\Domain\Pengecualian\StokTidakCukup;
use KadoNusantara\Domain\Repositori\RepositoriProduk;

final class UbahJumlahKeranjang
{
    public function __construct(
        private readonly PenyimpanKeranjang $penyimpan,
        private readonly RepositoriProduk $repositoriProduk,
    ) {
    }

    public function jalankan(int $produkId, int $jumlah): HasilKeranjang
    {
        $produk = $this->repositoriProduk->cariBerdasarkanDaftarId([$produkId])[$produkId] ?? null;
        if ($produk === null) {
            throw new ProdukTidakDitemukan();
        }
        // BR-02: jumlah di keranjang tidak boleh melebihi stok saat ini.
        if ($jumlah > $produk->stok()) {
            throw new StokTidakCukup($produk->nama, $produk->stok());
        }

        $keranjang = $this->penyimpan->ambil();
        $keranjang->ubahJumlah($produkId, $jumlah);
        $this->penyimpan->simpan($keranjang);

        return new HasilKeranjang($produk->nama, $keranjang->jumlahItem());
    }
}
