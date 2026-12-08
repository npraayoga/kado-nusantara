<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Autentikasi;

use KadoNusantara\Aplikasi\Kontrak\SesiPengguna;
use KadoNusantara\Domain\Entitas\Pengguna;
use KadoNusantara\Domain\Pengecualian\AutentikasiGagal;
use KadoNusantara\Domain\Repositori\RepositoriPengguna;

final class MasukAkun
{
    public function __construct(
        private readonly RepositoriPengguna $repositoriPengguna,
        private readonly SesiPengguna $sesi,
    ) {
    }

    public function jalankan(string $email, string $kataSandi): Pengguna
    {
        $pengguna = $this->repositoriPengguna->cariBerdasarkanEmail(mb_strtolower($email));
        if ($pengguna === null || !$pengguna->cocokKataSandi($kataSandi)) {
            throw new AutentikasiGagal();
        }
        $this->sesi->masukkan($pengguna);

        return $pengguna;
    }
}
