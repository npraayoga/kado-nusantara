<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\Kontrak;

interface PenghashKataSandi
{
    public function hash(string $kataSandi): string;
}
