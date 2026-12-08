<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Permintaan;

use KadoNusantara\Domain\Nilai\FilterProduk;
use KadoNusantara\Domain\Nilai\UrutanProduk;
use KadoNusantara\Presentasi\Http\PermintaanHttp;

/** Membaca query string katalog dengan toleran: nilai ngawur diabaikan, bukan menimbulkan galat. */
final class PermintaanCariProduk
{
    private function __construct(
        public readonly FilterProduk $filter,
        public readonly int $halaman,
    ) {
    }

    public static function dariPermintaan(PermintaanHttp $permintaan): self
    {
        $kataKunci = mb_substr($permintaan->nilaiQuery('q'), 0, 100);
        $slug = $permintaan->nilaiQuery('kategori');
        $min = self::angkaAtauNull($permintaan->nilaiQuery('harga_min'));
        $maks = self::angkaAtauNull($permintaan->nilaiQuery('harga_maks'));
        if ($min !== null && $maks !== null && $min > $maks) {
            [$min, $maks] = [$maks, $min];
        }
        $urutan = UrutanProduk::tryFrom($permintaan->nilaiQuery('urut')) ?? UrutanProduk::Terbaru;
        $halaman = max(1, (int) $permintaan->nilaiQuery('halaman'));

        $filter = new FilterProduk(
            $kataKunci === '' ? null : $kataKunci,
            preg_match('/^[a-z0-9-]{1,80}$/', $slug) === 1 ? $slug : null,
            $min,
            $maks,
            $urutan,
        );

        return new self($filter, $halaman);
    }

    private static function angkaAtauNull(string $teks): ?int
    {
        $bersih = preg_replace('/[^\d]/', '', $teks) ?? '';

        return $bersih === '' || strlen($bersih) > 9 ? null : (int) $bersih;
    }
}
