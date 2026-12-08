<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\Kontrak;

/** Gambaran berkas hasil unggahan HTTP, dilepaskan dari struktur bawaan PHP. */
final class BerkasUnggahan
{
    public function __construct(
        public readonly string $jalurSementara,
        public readonly string $namaAsli,
        public readonly int $ukuran,
        public readonly int $kodeGalat,
    ) {
    }
}
