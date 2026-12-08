<?php

declare(strict_types=1);

namespace KadoNusantara\Infrastruktur\Keamanan;

use KadoNusantara\Aplikasi\Kontrak\PenghashKataSandi;

final class PenghashKataSandiBawaan implements PenghashKataSandi
{
    public function hash(string $kataSandi): string
    {
        return password_hash($kataSandi, PASSWORD_DEFAULT);
    }
}
