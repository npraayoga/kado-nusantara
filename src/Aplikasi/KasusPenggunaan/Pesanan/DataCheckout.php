<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan;

use KadoNusantara\Domain\Nilai\MetodePembayaran;
use KadoNusantara\Domain\Nilai\MetodePengiriman;

final class DataCheckout
{
    public function __construct(
        public readonly int $penggunaId,
        public readonly string $namaPenerima,
        public readonly string $teleponPenerima,
        public readonly string $alamatPengiriman,
        public readonly MetodePengiriman $metodePengiriman,
        public readonly MetodePembayaran $metodePembayaran,
        public readonly ?string $kartuUcapan,
    ) {
    }
}
