<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Pengecualian;

use DomainException;

/** Juga dipakai saat pesanan milik orang lain, agar keberadaannya tidak bocor (BR-11). */
final class PesananTidakDitemukan extends DomainException
{
    public function __construct()
    {
        parent::__construct('Pesanan tidak ditemukan.');
    }
}
