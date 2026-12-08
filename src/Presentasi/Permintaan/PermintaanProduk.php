<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Permintaan;

use KadoNusantara\Aplikasi\KasusPenggunaan\Admin\DataFormProduk;
use KadoNusantara\Domain\Pengecualian\DataTidakValid;
use KadoNusantara\Presentasi\Http\PermintaanHttp;

final class PermintaanProduk
{
    private const HARGA_MAKSIMAL = 100000000;
    private const STOK_MAKSIMAL = 100000;

    /** @return array<string, string> */
    public static function nilaiUlang(PermintaanHttp $permintaan): array
    {
        $nilai = [];
        foreach (['nama', 'kategori_id', 'harga', 'stok', 'deskripsi'] as $kolom) {
            $nilai[$kolom] = $permintaan->nilaiIsi($kolom);
        }

        return $nilai;
    }

    public static function validasi(PermintaanHttp $permintaan): DataFormProduk
    {
        $nama = $permintaan->nilaiIsi('nama');
        $deskripsi = $permintaan->nilaiIsi('deskripsi');
        $kategoriId = (int) $permintaan->nilaiIsi('kategori_id');
        $harga = $permintaan->nilaiIsi('harga');
        $stok = $permintaan->nilaiIsi('stok');
        $galat = [];

        if ($nama === '') {
            $galat['nama'] = 'Nama produk wajib diisi.';
        } elseif (mb_strlen($nama) < 3 || mb_strlen($nama) > 120) {
            $galat['nama'] = 'Nama produk harus 3 sampai 120 karakter.';
        }
        if ($kategoriId < 1) {
            $galat['kategori_id'] = 'Pilih kategori produk.';
        }
        if ($harga === '' || preg_match('/^\d+$/', $harga) !== 1) {
            $galat['harga'] = 'Harga wajib berupa angka bulat tanpa titik atau koma, contoh: 65000.';
        } elseif ((int) $harga < 1 || (int) $harga > self::HARGA_MAKSIMAL) {
            $galat['harga'] = 'Harga harus antara Rp1 dan Rp100.000.000.';
        }
        if ($stok === '' || preg_match('/^-?\d+$/', $stok) !== 1) {
            $galat['stok'] = 'Stok wajib berupa angka bulat.';
        } elseif ((int) $stok < 0) {
            $galat['stok'] = 'Stok tidak boleh kurang dari 0.';
        } elseif ((int) $stok > self::STOK_MAKSIMAL) {
            $galat['stok'] = 'Stok terlalu besar (maksimal 100.000).';
        }
        if ($deskripsi === '') {
            $galat['deskripsi'] = 'Deskripsi wajib diisi agar pembeli paham produknya.';
        } elseif (mb_strlen($deskripsi) > 2000) {
            $galat['deskripsi'] = 'Deskripsi maksimal 2000 karakter.';
        }

        if ($galat !== []) {
            throw new DataTidakValid($galat);
        }

        return new DataFormProduk($kategoriId, $nama, $deskripsi, (int) $harga, (int) $stok, $permintaan->berkasUnggahan('gambar'));
    }
}
