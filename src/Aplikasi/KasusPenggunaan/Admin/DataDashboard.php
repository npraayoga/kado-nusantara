<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Admin;

use KadoNusantara\Domain\Entitas\Produk;

final class DataDashboard
{
    /**
     * @param array<string, int> $jumlahPerStatus
     * @param list<Produk> $stokMenipis
     */
    public function __construct(
        public readonly array $jumlahPerStatus,
        public readonly int $totalPenjualan,
        public readonly array $stokMenipis,
    ) {
    }
}
