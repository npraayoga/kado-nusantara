<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan;

use KadoNusantara\Domain\Entitas\Pesanan;
use KadoNusantara\Domain\Pengecualian\PesananTidakDitemukan;
use KadoNusantara\Domain\Repositori\RepositoriPesanan;

final class AmbilDetailPesanan
{
    public function __construct(private readonly RepositoriPesanan $repositoriPesanan)
    {
    }

    /** BR-11: pesanan hanya terlihat oleh pemiliknya dan admin; selain itu dianggap tidak ada. */
    public function jalankan(string $kode, int $penggunaId, bool $sebagaiAdmin = false): Pesanan
    {
        $pesanan = $this->repositoriPesanan->cariBerdasarkanKode($kode);
        if ($pesanan === null || (!$sebagaiAdmin && $pesanan->penggunaId !== $penggunaId)) {
            throw new PesananTidakDitemukan();
        }

        return $pesanan;
    }
}
