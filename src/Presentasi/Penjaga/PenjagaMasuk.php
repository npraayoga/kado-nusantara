<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Penjaga;

use KadoNusantara\Aplikasi\Kontrak\PenyimpanFlash;
use KadoNusantara\Aplikasi\Kontrak\SesiPengguna;
use KadoNusantara\Presentasi\Http\PermintaanHttp;
use KadoNusantara\Presentasi\Http\ResponsHttp;

/** Hanya untuk pengguna yang sudah login; pengunjung dikirim ke halaman masuk lalu dikembalikan. */
final class PenjagaMasuk implements Penjaga
{
    public function __construct(
        private readonly SesiPengguna $sesi,
        private readonly PenyimpanFlash $flash,
    ) {
    }

    public function periksa(PermintaanHttp $permintaan): ?ResponsHttp
    {
        if ($this->sesi->identitas() !== null) {
            return null;
        }
        $this->flash->tambahPesan('info', 'Silakan masuk dulu untuk melanjutkan.');
        $tujuan = $permintaan->metode === 'GET' ? '/masuk?lanjut=' . rawurlencode($permintaan->urlSaatIni()) : '/masuk';

        return ResponsHttp::alihkan($tujuan);
    }
}
