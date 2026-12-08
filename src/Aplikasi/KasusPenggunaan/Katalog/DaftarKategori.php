<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Katalog;

use KadoNusantara\Domain\Entitas\Kategori;
use KadoNusantara\Domain\Repositori\RepositoriKategori;

final class DaftarKategori
{
    public function __construct(private readonly RepositoriKategori $repositoriKategori)
    {
    }

    /** @return list<Kategori> */
    public function jalankan(): array
    {
        return $this->repositoriKategori->semua();
    }
}
