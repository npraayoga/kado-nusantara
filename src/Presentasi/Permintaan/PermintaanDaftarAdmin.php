<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Permintaan;

use KadoNusantara\Domain\Nilai\FilterAdminProduk;
use KadoNusantara\Domain\Nilai\StatusPesanan;
use KadoNusantara\Presentasi\Http\PermintaanHttp;

/** Membaca query string daftar produk/pesanan di admin; nilai tak dikenal diabaikan. */
final class PermintaanDaftarAdmin
{
    public static function filterProduk(PermintaanHttp $permintaan): FilterAdminProduk
    {
        $kata = mb_substr($permintaan->nilaiQuery('q'), 0, 100);
        $kategori = (int) $permintaan->nilaiQuery('kategori');
        $status = $permintaan->nilaiQuery('status');

        return new FilterAdminProduk(
            $kata === '' ? null : $kata,
            $kategori > 0 ? $kategori : null,
            in_array($status, ['aktif', 'nonaktif'], true) ? $status : null,
        );
    }

    public static function statusPesanan(PermintaanHttp $permintaan): ?StatusPesanan
    {
        return StatusPesanan::tryFrom($permintaan->nilaiQuery('status'));
    }

    public static function kataKunciKode(PermintaanHttp $permintaan): ?string
    {
        $kata = mb_substr($permintaan->nilaiQuery('q'), 0, 30);

        return $kata === '' ? null : $kata;
    }

    public static function halaman(PermintaanHttp $permintaan): int
    {
        return max(1, (int) $permintaan->nilaiQuery('halaman'));
    }
}
