<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\Kontrak;

use KadoNusantara\Domain\Nilai\PeranPengguna;

/** Data minimal pengguna yang sedang login; cukup untuk header dan pengecekan akses. */
final class IdentitasSesi
{
    public function __construct(
        public readonly int $id,
        public readonly string $nama,
        public readonly PeranPengguna $peran,
    ) {
    }

    public function apakahAdmin(): bool
    {
        return $this->peran === PeranPengguna::Admin;
    }
}
