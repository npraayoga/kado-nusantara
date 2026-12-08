<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang;

final class RingkasanKeranjang
{
    /**
     * @param list<BarisKeranjang> $baris
     * @param list<string> $catatan penyesuaian otomatis yang perlu diberitahukan ke pengguna
     */
    public function __construct(
        public readonly array $baris,
        public readonly array $catatan = [],
    ) {
    }

    public function subtotal(): int
    {
        return array_sum(array_map(static fn (BarisKeranjang $b): int => $b->subtotal(), $this->baris));
    }

    public function jumlahItem(): int
    {
        return array_sum(array_map(static fn (BarisKeranjang $b): int => $b->jumlah, $this->baris));
    }

    public function apakahKosong(): bool
    {
        return $this->baris === [];
    }
}
