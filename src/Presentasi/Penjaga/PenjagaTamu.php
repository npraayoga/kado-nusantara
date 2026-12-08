<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Penjaga;

use KadoNusantara\Aplikasi\Kontrak\SesiPengguna;
use KadoNusantara\Presentasi\Http\PermintaanHttp;
use KadoNusantara\Presentasi\Http\ResponsHttp;

/** Halaman masuk/daftar tidak berguna bagi yang sudah login. */
final class PenjagaTamu implements Penjaga
{
    public function __construct(private readonly SesiPengguna $sesi)
    {
    }

    public function periksa(PermintaanHttp $permintaan): ?ResponsHttp
    {
        $identitas = $this->sesi->identitas();
        if ($identitas === null) {
            return null;
        }

        return ResponsHttp::alihkan($identitas->apakahAdmin() ? '/admin' : '/');
    }
}
