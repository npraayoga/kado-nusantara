<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Pengendali;

use KadoNusantara\Aplikasi\KasusPenggunaan\Autentikasi\DaftarAkun;
use KadoNusantara\Aplikasi\KasusPenggunaan\Autentikasi\KeluarAkun;
use KadoNusantara\Aplikasi\KasusPenggunaan\Autentikasi\MasukAkun;
use KadoNusantara\Aplikasi\Kontrak\PenyimpanFlash;
use KadoNusantara\Domain\Pengecualian\AutentikasiGagal;
use KadoNusantara\Domain\Pengecualian\DataTidakValid;
use KadoNusantara\Presentasi\Http\PermintaanHttp;
use KadoNusantara\Presentasi\Http\ResponsHttp;
use KadoNusantara\Presentasi\Penyaji\PenyajiTampilan;
use KadoNusantara\Presentasi\Permintaan\PermintaanDaftar;
use KadoNusantara\Presentasi\Permintaan\PermintaanMasuk;

final class PengendaliAutentikasi
{
    public function __construct(
        private readonly PenyajiTampilan $penyaji,
        private readonly PenyimpanFlash $flash,
        private readonly DaftarAkun $daftarAkun,
        private readonly MasukAkun $masukAkun,
        private readonly KeluarAkun $keluarAkun,
    ) {
    }

    public function formulirDaftar(PermintaanHttp $permintaan): ResponsHttp
    {
        return ResponsHttp::html($this->penyaji->render('daftar', ['judul' => 'Buat Akun']));
    }

    public function daftar(PermintaanHttp $permintaan): ResponsHttp
    {
        try {
            $this->daftarAkun->jalankan(PermintaanDaftar::validasi($permintaan));
        } catch (DataTidakValid $galat) {
            $this->flash->simpanFormulir(PermintaanDaftar::nilaiUlang($permintaan), $galat->galat);

            return ResponsHttp::alihkan('/daftar');
        }
        $this->flash->tambahPesan('sukses', 'Akun berhasil dibuat. Selamat datang di Kado Nusantara!');

        return ResponsHttp::alihkan('/');
    }

    public function formulirMasuk(PermintaanHttp $permintaan): ResponsHttp
    {
        return ResponsHttp::html($this->penyaji->render('masuk', [
            'judul' => 'Masuk',
            'lanjut' => PermintaanMasuk::tujuanAman($permintaan->nilaiQuery('lanjut')),
        ]));
    }

    public function masuk(PermintaanHttp $permintaan): ResponsHttp
    {
        $lanjut = PermintaanMasuk::tujuanAman($permintaan->nilaiIsi('lanjut'));
        $alamatForm = '/masuk' . ($lanjut === '' ? '' : '?lanjut=' . rawurlencode($lanjut));
        $email = $permintaan->nilaiIsi('email');

        try {
            $data = PermintaanMasuk::validasi($permintaan);
            $pengguna = $this->masukAkun->jalankan($data->email, $data->kataSandi);
        } catch (DataTidakValid $galat) {
            $this->flash->simpanFormulir(['email' => $email], $galat->galat);

            return ResponsHttp::alihkan($alamatForm);
        } catch (AutentikasiGagal $galat) {
            $this->flash->simpanFormulir(['email' => $email], ['umum' => $galat->getMessage()]);

            return ResponsHttp::alihkan($alamatForm);
        }

        if ($pengguna->apakahAdmin()) {
            return ResponsHttp::alihkan('/admin');
        }

        return ResponsHttp::alihkan($lanjut === '' ? '/' : $lanjut);
    }

    public function keluar(PermintaanHttp $permintaan): ResponsHttp
    {
        $this->keluarAkun->jalankan();
        $this->flash->tambahPesan('info', 'Anda sudah keluar. Sampai jumpa lagi!');

        return ResponsHttp::alihkan('/');
    }
}
