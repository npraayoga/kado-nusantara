<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Pengecualian;

use DomainException;

final class ProdukTidakDitemukan extends DomainException
{
    public function __construct()
    {
        parent::__construct('Produk tidak ditemukan atau sudah tidak dijual.');
    }
}
