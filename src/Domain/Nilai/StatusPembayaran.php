<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Nilai;

enum StatusPembayaran: string
{
    case Menunggu = 'menunggu';
    case Berhasil = 'berhasil';

    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Menunggu',
            self::Berhasil => 'Berhasil',
        };
    }
}
