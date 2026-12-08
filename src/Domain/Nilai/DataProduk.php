<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Nilai;

/** Isian produk yang bisa diubah admin. */
final class DataProduk
{
    public function __construct(
        public readonly int $kategoriId,
        public readonly string $nama,
        public readonly string $deskripsi,
        public readonly int $harga,
        public readonly int $stok,
        public readonly ?string $gambar,
    ) {
    }
}
