<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang;

use KadoNusantara\Aplikasi\Kontrak\PenyimpanKeranjang;
use KadoNusantara\Domain\Repositori\RepositoriProduk;

/**
 * Menyusun isi keranjang dengan data produk terkini. Item yang produknya sudah nonaktif atau
 * stoknya menyusut disesuaikan otomatis, dan pengguna diberi tahu lewat catatan.
 */
final class LihatKeranjang
{
    public function __construct(
        private readonly PenyimpanKeranjang $penyimpan,
        private readonly RepositoriProduk $repositoriProduk,
    ) {
    }

    public function jalankan(): RingkasanKeranjang
    {
        $keranjang = $this->penyimpan->ambil();
        $daftarId = array_map(static fn ($item): int => $item->produkId, $keranjang->daftarItem());
        $produkTerkini = $daftarId === [] ? [] : $this->repositoriProduk->cariBerdasarkanDaftarId($daftarId);

        $baris = [];
        $catatan = [];
        foreach ($keranjang->daftarItem() as $item) {
            $produk = $produkTerkini[$item->produkId] ?? null;
            if ($produk === null || !$produk->aktif || $produk->stok() === 0) {
                $keranjang->hapus($item->produkId);
                $nama = $produk?->nama ?? 'Salah satu produk';
                $catatan[] = $nama . ' dikeluarkan dari keranjang karena sudah tidak tersedia.';
                continue;
            }
            $jumlah = $item->jumlah;
            if ($jumlah > $produk->stok()) {
                $jumlah = $produk->stok();
                $keranjang->ubahJumlah($item->produkId, $jumlah);
                $catatan[] = sprintf('Jumlah %s disesuaikan menjadi %d karena stok tersisa %d.', $produk->nama, $jumlah, $produk->stok());
            }
            $baris[] = new BarisKeranjang($produk, $jumlah);
        }
        if ($catatan !== []) {
            $this->penyimpan->simpan($keranjang);
        }

        return new RingkasanKeranjang($baris, $catatan);
    }
}
