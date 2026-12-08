<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Nilai;

enum MetodePengiriman: string
{
    case Reguler = 'reguler';
    case Ekspres = 'ekspres';

    public function label(): string
    {
        return match ($this) {
            self::Reguler => 'Reguler (2-4 hari)',
            self::Ekspres => 'Ekspres (1-2 hari)',
        };
    }
}
