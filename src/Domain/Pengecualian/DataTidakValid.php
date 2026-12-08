<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Pengecualian;

use DomainException;

/** Input ditolak; galat dikelompokkan per kolom agar bisa ditampilkan di bawah kolom terkait. */
final class DataTidakValid extends DomainException
{
    /** @param array<string, string> $galat nama kolom => pesan */
    public function __construct(public readonly array $galat)
    {
        parent::__construct('Data tidak valid: ' . implode('; ', $galat));
    }
}
