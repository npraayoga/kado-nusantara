<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Penjaga;

use KadoNusantara\Aplikasi\Kontrak\PenyimpanFlash;
use KadoNusantara\Aplikasi\Kontrak\SesiPengguna;
use KadoNusantara\Presentasi\Http\PermintaanHttp;
use KadoNusantara\Presentasi\Http\ResponsHttp;
use KadoNusantara\Presentasi\Penyaji\PenyajiTampilan;

final class PenjagaAdmin implements Penjaga
{
    public function __construct(
        private readonly SesiPengguna $sesi,
        private readonly PenyimpanFlash $flash,
        private readonly PenyajiTampilan $penyaji,
    ) {
    }

    public function periksa(PermintaanHttp $permintaan): ?ResponsHttp
    {
        $identitas = $this->sesi->identitas();
        if ($identitas === null) {
            $this->flash->tambahPesan('info', 'Masuk dengan akun admin untuk membuka halaman pengelola.');
            $tujuan = $permintaan->metode === 'GET' ? '/masuk?lanjut=' . rawurlencode($permintaan->urlSaatIni()) : '/masuk';

            return ResponsHttp::alihkan($tujuan);
        }
        if (!$identitas->apakahAdmin()) {
            return ResponsHttp::html($this->penyaji->render('403', ['judul' => 'Akses ditolak']), 403);
        }

        return null;
    }
}
