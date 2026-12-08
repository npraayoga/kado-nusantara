<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Nilai;

/** Kriteria pencarian katalog; semua kolom opsional dan bisa dikombinasikan. */
final class FilterProduk
{
    public function __construct(
        public readonly ?string $kataKunci = null,
        public readonly ?string $slugKategori = null,
        public readonly ?int $hargaMin = null,
        public readonly ?int $hargaMaks = null,
        public readonly UrutanProduk $urutan = UrutanProduk::Terbaru,
    ) {
    }
}
