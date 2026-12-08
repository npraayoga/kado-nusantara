<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Rekomendasi;

use KadoNusantara\Domain\Entitas\Produk;

final class HasilRekomendasiBeranda
{
    /** @param list<Produk> $daftarProduk */
    public function __construct(
        public readonly array $daftarProduk,
        public readonly bool $personal,
    ) {
    }

    public function judul(): string
    {
        return $this->personal ? 'Pilihan untuk Anda' : 'Paling banyak dipesan';
    }
}
