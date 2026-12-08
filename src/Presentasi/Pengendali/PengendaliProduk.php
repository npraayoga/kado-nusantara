<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Pengendali;

use KadoNusantara\Aplikasi\KasusPenggunaan\Katalog\AmbilDetailProduk;
use KadoNusantara\Aplikasi\KasusPenggunaan\Katalog\CariProduk;
use KadoNusantara\Aplikasi\KasusPenggunaan\Rekomendasi\AmbilRekomendasiTerkait;
use KadoNusantara\Domain\Pengecualian\ProdukTidakDitemukan;
use KadoNusantara\Presentasi\Http\PermintaanHttp;
use KadoNusantara\Presentasi\Http\ResponsHttp;
use KadoNusantara\Presentasi\Penyaji\PenyajiTampilan;
use KadoNusantara\Presentasi\Permintaan\PermintaanCariProduk;

final class PengendaliProduk
{
    public function __construct(
        private readonly PenyajiTampilan $penyaji,
        private readonly CariProduk $cariProduk,
        private readonly AmbilDetailProduk $ambilDetailProduk,
        private readonly AmbilRekomendasiTerkait $ambilRekomendasiTerkait,
        private readonly PengendaliGalat $pengendaliGalat,
    ) {
    }

    public function daftar(PermintaanHttp $permintaan): ResponsHttp
    {
        $parameter = PermintaanCariProduk::dariPermintaan($permintaan);
        $hasil = $this->cariProduk->jalankan($parameter->filter, $parameter->halaman);
        $filter = $parameter->filter;

        $judul = $filter->kataKunci !== null ? 'Hasil pencarian "' . $filter->kataKunci . '"' : 'Katalog Produk';

        return ResponsHttp::html($this->penyaji->render('produk_daftar', [
            'judul' => $judul,
            'hasil' => $hasil,
            'filter' => $filter,
        ]));
    }

    public function detail(PermintaanHttp $permintaan, string $slug): ResponsHttp
    {
        try {
            $produk = $this->ambilDetailProduk->jalankan($slug);
        } catch (ProdukTidakDitemukan) {
            return $this->pengendaliGalat->tidakDitemukan();
        }

        return ResponsHttp::html($this->penyaji->render('produk_detail', [
            'judul' => $produk->nama,
            'produk' => $produk,
            'terkait' => $this->ambilRekomendasiTerkait->jalankan($produk),
        ]));
    }
}
