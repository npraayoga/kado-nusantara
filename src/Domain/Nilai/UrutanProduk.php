<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Nilai;

enum UrutanProduk: string
{
    case Terbaru = 'terbaru';
    case HargaTerendah = 'harga_terendah';
    case HargaTertinggi = 'harga_tertinggi';
    case Terlaris = 'terlaris';

    public function label(): string
    {
        return match ($this) {
            self::Terbaru => 'Terbaru',
            self::HargaTerendah => 'Harga terendah',
            self::HargaTertinggi => 'Harga tertinggi',
            self::Terlaris => 'Terlaris',
        };
    }
}
