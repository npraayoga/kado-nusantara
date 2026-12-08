<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Autentikasi;

final class DataPendaftaran
{
    public function __construct(
        public readonly string $nama,
        public readonly string $email,
        public readonly string $telepon,
        public readonly string $kataSandi,
    ) {
    }
}
