<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Entitas;

final class ItemKeranjang
{
    public function __construct(
        public readonly int $produkId,
        public readonly int $jumlah,
    ) {
    }
}
