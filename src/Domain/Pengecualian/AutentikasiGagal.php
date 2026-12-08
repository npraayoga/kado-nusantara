<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Pengecualian;

use DomainException;

final class AutentikasiGagal extends DomainException
{
    public function __construct()
    {
        // Pesan sengaja generik agar tidak membocorkan apakah email terdaftar.
        parent::__construct('Email atau kata sandi salah.');
    }
}
