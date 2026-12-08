<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Nilai;

enum PeranPengguna: string
{
    case Pelanggan = 'pelanggan';
    case Admin = 'admin';
}
