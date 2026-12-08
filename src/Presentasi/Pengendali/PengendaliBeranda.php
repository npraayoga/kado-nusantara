<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Pengendali;

use KadoNusantara\Presentasi\Http\PermintaanHttp;
use KadoNusantara\Presentasi\Http\ResponsHttp;
use KadoNusantara\Presentasi\Penyaji\PenyajiTampilan;

final class PengendaliBeranda
{
    public function __construct(private readonly PenyajiTampilan $penyaji)
    {
    }

    public function tampilkan(PermintaanHttp $permintaan): ResponsHttp
    {
        return ResponsHttp::html($this->penyaji->render('beranda', [
            'judul' => 'Hampers dan Kue UMKM untuk Akhir Tahun',
        ]));
    }
}
