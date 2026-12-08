<?php

declare(strict_types=1);

namespace KadoNusantara\Infrastruktur\Keamanan;

use KadoNusantara\Aplikasi\Kontrak\TokenCsrf;

final class TokenCsrfSesi implements TokenCsrf
{
    private const KUNCI = '_token_csrf';

    public function token(): string
    {
        if (empty($_SESSION[self::KUNCI]) || !is_string($_SESSION[self::KUNCI])) {
            $_SESSION[self::KUNCI] = bin2hex(random_bytes(32));
        }

        return $_SESSION[self::KUNCI];
    }

    public function valid(?string $token): bool
    {
        return $token !== null && $token !== '' && hash_equals($this->token(), $token);
    }
}
