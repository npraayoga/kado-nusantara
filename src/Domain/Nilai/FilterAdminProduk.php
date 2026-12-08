<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Nilai;

/** Penyaring daftar produk di area admin (produk nonaktif ikut tampil). */
final class FilterAdminProduk
{
    /** @param 'aktif'|'nonaktif'|null $status */
    public function __construct(
        public readonly ?string $kataKunci = null,
        public readonly ?int $kategoriId = null,
        public readonly ?string $status = null,
    ) {
    }
}
