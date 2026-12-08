<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Pengecualian;

use DomainException;

final class StokTidakCukup extends DomainException
{
    public function __construct(public readonly string $namaProduk, public readonly int $stokTersisa)
    {
        parent::__construct(sprintf('Stok "%s" tidak cukup (tersisa %d).', $namaProduk, $stokTersisa));
    }
}
