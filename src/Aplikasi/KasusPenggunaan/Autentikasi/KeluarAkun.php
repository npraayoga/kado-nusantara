<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Autentikasi;

use KadoNusantara\Aplikasi\Kontrak\SesiPengguna;

final class KeluarAkun
{
    public function __construct(private readonly SesiPengguna $sesi)
    {
    }

    public function jalankan(): void
    {
        $this->sesi->keluar();
    }
}
