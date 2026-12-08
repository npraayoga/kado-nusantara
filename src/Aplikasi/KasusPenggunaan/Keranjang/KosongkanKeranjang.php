<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang;

use KadoNusantara\Aplikasi\Kontrak\PenyimpanKeranjang;

final class KosongkanKeranjang
{
    public function __construct(private readonly PenyimpanKeranjang $penyimpan)
    {
    }

    public function jalankan(): void
    {
        $keranjang = $this->penyimpan->ambil();
        $keranjang->kosongkan();
        $this->penyimpan->simpan($keranjang);
    }
}
