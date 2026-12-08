<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Repositori;

use KadoNusantara\Domain\Entitas\Kategori;

interface RepositoriKategori
{
    /** @return list<Kategori> */
    public function semua(): array;
}
