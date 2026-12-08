<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Pengendali\Admin;

use KadoNusantara\Aplikasi\KasusPenggunaan\Admin\RingkasanDashboard;
use KadoNusantara\Presentasi\Http\PermintaanHttp;
use KadoNusantara\Presentasi\Http\ResponsHttp;
use KadoNusantara\Presentasi\Penyaji\PenyajiTampilan;

final class PengendaliDashboard
{
    public function __construct(
        private readonly PenyajiTampilan $penyaji,
        private readonly RingkasanDashboard $ringkasanDashboard,
    ) {
    }

    public function tampilkan(PermintaanHttp $permintaan): ResponsHttp
    {
        return ResponsHttp::html($this->penyaji->render('admin/dashboard', [
            'judul' => 'Dashboard',
            'menuAktif' => 'dashboard',
            'data' => $this->ringkasanDashboard->jalankan(),
        ], 'admin'));
    }
}
