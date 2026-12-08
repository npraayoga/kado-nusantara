<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Admin;

use KadoNusantara\Domain\Repositori\RepositoriPesanan;
use KadoNusantara\Domain\Repositori\RepositoriProduk;

final class RingkasanDashboard
{
    public function __construct(
        private readonly RepositoriPesanan $repositoriPesanan,
        private readonly RepositoriProduk $repositoriProduk,
        private readonly int $batasStokMenipis,
    ) {
    }

    public function jalankan(): DataDashboard
    {
        return new DataDashboard(
            $this->repositoriPesanan->hitungPerStatus(),
            $this->repositoriPesanan->totalPenjualanValid(),
            $this->repositoriProduk->daftarStokMenipis($this->batasStokMenipis),
        );
    }
}
