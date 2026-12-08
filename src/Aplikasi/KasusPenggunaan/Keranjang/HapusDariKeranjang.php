<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang;

use KadoNusantara\Aplikasi\Kontrak\PenyimpanKeranjang;

final class HapusDariKeranjang
{
    public function __construct(private readonly PenyimpanKeranjang $penyimpan)
    {
    }

    public function jalankan(int $produkId): int
    {
        $keranjang = $this->penyimpan->ambil();
        $keranjang->hapus($produkId);
        $this->penyimpan->simpan($keranjang);

        return $keranjang->jumlahItem();
    }
}
