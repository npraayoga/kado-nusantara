<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Pengecualian;

use DomainException;
use KadoNusantara\Domain\Nilai\StatusPesanan;

final class TransisiStatusTidakSah extends DomainException
{
    public function __construct(public readonly StatusPesanan $dari, public readonly StatusPesanan $ke)
    {
        $terbuka = array_map(static fn (StatusPesanan $s): string => $s->label(), $dari->transisiTerbuka());
        parent::__construct(sprintf(
            'Status pesanan tidak bisa diubah dari "%s" ke "%s". %s',
            $dari->label(),
            $ke->label(),
            $terbuka === [] ? 'Status ini sudah final.' : 'Pilihan yang sah: ' . implode(', ', $terbuka) . '.',
        ));
    }
}
