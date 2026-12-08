<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Pengendali;

use KadoNusantara\Presentasi\Http\ResponsHttp;
use KadoNusantara\Presentasi\Penyaji\PenyajiTampilan;

final class PengendaliGalat
{
    public function __construct(private readonly PenyajiTampilan $penyaji)
    {
    }

    public function tidakDitemukan(): ResponsHttp
    {
        return ResponsHttp::html($this->penyaji->render('404', ['judul' => 'Halaman tidak ditemukan']), 404);
    }

    public function dilarang(): ResponsHttp
    {
        return ResponsHttp::html($this->penyaji->render('403', ['judul' => 'Akses ditolak']), 403);
    }

    public function kesalahanServer(?string $rincian = null): ResponsHttp
    {
        return ResponsHttp::html(
            $this->penyaji->render('500', ['judul' => 'Terjadi kesalahan', 'rincian' => $rincian]),
            500,
        );
    }
}
