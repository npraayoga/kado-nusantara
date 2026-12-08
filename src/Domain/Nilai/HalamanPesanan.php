<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Nilai;

use KadoNusantara\Domain\Entitas\Pesanan;

final class HalamanPesanan
{
    /** @param list<Pesanan> $daftarPesanan */
    public function __construct(
        public readonly array $daftarPesanan,
        public readonly int $totalPesanan,
        public readonly int $halaman,
        public readonly int $ukuranHalaman,
    ) {
    }

    public function totalHalaman(): int
    {
        return max(1, (int) ceil($this->totalPesanan / max(1, $this->ukuranHalaman)));
    }
}
