<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Penjaga;

use KadoNusantara\Aplikasi\Kontrak\TokenCsrf;
use KadoNusantara\Presentasi\Http\PermintaanHttp;
use KadoNusantara\Presentasi\Http\ResponsHttp;
use KadoNusantara\Presentasi\Penyaji\PenyajiTampilan;

/** Dijalankan otomatis untuk semua permintaan POST. */
final class PenjagaCsrf implements Penjaga
{
    public function __construct(
        private readonly TokenCsrf $tokenCsrf,
        private readonly PenyajiTampilan $penyaji,
    ) {
    }

    public function periksa(PermintaanHttp $permintaan): ?ResponsHttp
    {
        if ($permintaan->metode !== 'POST') {
            return null;
        }
        if ($this->tokenCsrf->valid($permintaan->nilaiIsi('_token'))) {
            return null;
        }
        $pesan = 'Formulir kedaluwarsa atau tidak dikenali. Muat ulang halaman sebelumnya lalu coba lagi.';
        if ($permintaan->inginJson) {
            return ResponsHttp::json(['berhasil' => false, 'pesan' => $pesan], 419);
        }

        return ResponsHttp::html($this->penyaji->render('403', ['judul' => 'Formulir kedaluwarsa', 'pesan' => $pesan]), 403);
    }
}
