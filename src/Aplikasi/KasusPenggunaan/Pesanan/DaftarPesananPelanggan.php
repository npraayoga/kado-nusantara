<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan;

use KadoNusantara\Domain\Entitas\Pesanan;
use KadoNusantara\Domain\Repositori\RepositoriPesanan;

final class DaftarPesananPelanggan
{
    public function __construct(private readonly RepositoriPesanan $repositoriPesanan)
    {
    }

    /** @return list<Pesanan> */
    public function jalankan(int $penggunaId): array
    {
        return $this->repositoriPesanan->daftarBerdasarkanPengguna($penggunaId);
    }
}
