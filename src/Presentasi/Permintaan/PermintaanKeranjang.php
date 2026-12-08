<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Permintaan;

use KadoNusantara\Presentasi\Http\PermintaanHttp;

final class PermintaanKeranjang
{
    private const JUMLAH_MAKSIMAL = 99;

    public static function produkId(PermintaanHttp $permintaan): int
    {
        return max(0, (int) $permintaan->nilaiIsi('produk_id'));
    }

    /** Jumlah dibatasi ke rentang wajar; aturan stok sebenarnya diperiksa di kasus penggunaan. */
    public static function jumlah(PermintaanHttp $permintaan, int $bawaan = 1): int
    {
        $teks = $permintaan->nilaiIsi('jumlah');
        $jumlah = $teks === '' ? $bawaan : (int) $teks;

        return min(max($jumlah, 0), self::JUMLAH_MAKSIMAL);
    }

    /** Halaman tujuan setelah aksi (untuk pengguna tanpa JavaScript); hanya jalur dalam situs. */
    public static function tujuanKembali(PermintaanHttp $permintaan, string $bawaan): string
    {
        $tujuan = PermintaanMasuk::tujuanAman($permintaan->nilaiIsi('kembali'));

        return $tujuan === '' ? $bawaan : $tujuan;
    }
}
