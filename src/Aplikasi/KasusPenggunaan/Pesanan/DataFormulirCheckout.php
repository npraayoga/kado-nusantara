<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan;

use KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang\RingkasanKeranjang;
use KadoNusantara\Domain\Entitas\Pengguna;

final class DataFormulirCheckout
{
    /** @param array<string, int> $ongkosKirim nilai metode pengiriman => ongkos */
    public function __construct(
        public readonly RingkasanKeranjang $ringkasan,
        public readonly Pengguna $pengguna,
        public readonly array $ongkosKirim,
    ) {
    }
}
