<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Nilai;

final class ProdukTerlaris
{
    public function __construct(
        public readonly int $produkId,
        public readonly int $totalTerjual,
    ) {
    }
}
