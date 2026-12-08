<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\Kontrak;

use KadoNusantara\Domain\Entitas\Keranjang;

interface PenyimpanKeranjang
{
    public function ambil(): Keranjang;

    public function simpan(Keranjang $keranjang): void;
}
