<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang;

final class HasilKeranjang
{
    public function __construct(
        public readonly string $namaProduk,
        public readonly int $jumlahItem,
    ) {
    }
}
