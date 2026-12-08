<?php

declare(strict_types=1);

namespace KadoNusantara\Infrastruktur\BasisData;

use KadoNusantara\Domain\Nilai\StatusPesanan;

/** Potongan SQL bersama untuk menghitung penjualan dari pesanan valid (BR-08). */
final class KuerPenjualan
{
    /** Daftar status valid siap pakai di dalam IN (...): nilai berasal dari enum, bukan input pengguna. */
    public static function daftarStatusValid(): string
    {
        return "'" . implode("','", StatusPesanan::nilaiValid()) . "'";
    }

    /** Subkueri: total jumlah terjual per produk. Kolom: produk_id, terjual. */
    public static function subkuerTerjual(): string
    {
        return 'SELECT ip.produk_id, SUM(ip.jumlah) AS terjual
                FROM item_pesanan ip
                JOIN pesanan o ON o.id = ip.pesanan_id
                WHERE o.status IN (' . self::daftarStatusValid() . ')
                GROUP BY ip.produk_id';
    }
}
