<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Rute;

final class HasilRute
{
    /**
     * @param array<string, string> $parameter
     * @param list<class-string> $penjaga
     */
    public function __construct(
        public readonly string $kelasPengendali,
        public readonly string $metodePengendali,
        public readonly array $parameter,
        public readonly array $penjaga = [],
    ) {
    }
}
