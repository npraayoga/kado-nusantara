<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\Kontrak;

use KadoNusantara\Domain\Entitas\Pengguna;

interface SesiPengguna
{
    /** Menandai pengguna sebagai login (dan mengganti id sesi). */
    public function masukkan(Pengguna $pengguna): void;

    public function keluar(): void;

    public function identitas(): ?IdentitasSesi;
}
