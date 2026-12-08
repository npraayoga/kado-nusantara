<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Admin;

use KadoNusantara\Domain\Nilai\HalamanPesanan;
use KadoNusantara\Domain\Nilai\StatusPesanan;
use KadoNusantara\Domain\Repositori\RepositoriPesanan;

final class DaftarPesananAdmin
{
    private const UKURAN_HALAMAN = 15;

    public function __construct(private readonly RepositoriPesanan $repositoriPesanan)
    {
    }

    public function jalankan(?StatusPesanan $status, ?string $kataKunciKode, int $halaman): HalamanPesanan
    {
        return $this->repositoriPesanan->cariUntukAdmin($status, $kataKunciKode, max(1, $halaman), self::UKURAN_HALAMAN);
    }
}
