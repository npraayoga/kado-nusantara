<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Pengendali;

use KadoNusantara\Aplikasi\KasusPenggunaan\Katalog\TampilkanBeranda;
use KadoNusantara\Aplikasi\KasusPenggunaan\Rekomendasi\AmbilRekomendasiBeranda;
use KadoNusantara\Presentasi\Http\PenggunaMasuk;
use KadoNusantara\Presentasi\Http\PermintaanHttp;
use KadoNusantara\Presentasi\Http\ResponsHttp;
use KadoNusantara\Presentasi\Penyaji\PenyajiTampilan;

final class PengendaliBeranda
{
    public function __construct(
        private readonly PenyajiTampilan $penyaji,
        private readonly TampilkanBeranda $tampilkanBeranda,
        private readonly AmbilRekomendasiBeranda $ambilRekomendasiBeranda,
        private readonly PenggunaMasuk $penggunaMasuk,
    ) {
    }

    public function tampilkan(PermintaanHttp $permintaan): ResponsHttp
    {
        $data = $this->tampilkanBeranda->jalankan();

        return ResponsHttp::html($this->penyaji->render('beranda', [
            'judul' => 'Hampers dan Kue UMKM untuk Akhir Tahun',
            'kategori' => $data->kategori,
            'produkTerbaru' => $data->produkTerbaru,
            'rekomendasi' => $this->ambilRekomendasiBeranda->jalankan($this->penggunaMasuk->idAtauNull()),
        ]));
    }
}
