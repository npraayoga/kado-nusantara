<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\Kontrak;

interface TokenCsrf
{
    public function token(): string;

    public function valid(?string $token): bool;
}
