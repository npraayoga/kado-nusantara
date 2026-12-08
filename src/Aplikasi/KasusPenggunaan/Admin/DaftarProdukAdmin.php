<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Admin;

use KadoNusantara\Domain\Nilai\FilterAdminProduk;
use KadoNusantara\Domain\Nilai\HalamanProduk;
use KadoNusantara\Domain\Repositori\RepositoriProduk;

final class DaftarProdukAdmin
{
    private const UKURAN_HALAMAN = 15;

    public function __construct(private readonly RepositoriProduk $repositoriProduk)
    {
    }

    public function jalankan(FilterAdminProduk $filter, int $halaman): HalamanProduk
    {
        return $this->repositoriProduk->cariUntukAdmin($filter, max(1, $halaman), self::UKURAN_HALAMAN);
    }
}
