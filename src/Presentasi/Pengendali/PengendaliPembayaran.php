<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Pengendali;

use KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan\AmbilDetailPesanan;
use KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan\SimulasiBayar;
use KadoNusantara\Aplikasi\Kontrak\PenyimpanFlash;
use KadoNusantara\Domain\Pengecualian\PesananTidakDitemukan;
use KadoNusantara\Domain\Pengecualian\TransisiStatusTidakSah;
use KadoNusantara\Presentasi\Http\PenggunaMasuk;
use KadoNusantara\Presentasi\Http\PermintaanHttp;
use KadoNusantara\Presentasi\Http\ResponsHttp;
use KadoNusantara\Presentasi\Penyaji\PenyajiTampilan;

final class PengendaliPembayaran
{
    public function __construct(
        private readonly PenyajiTampilan $penyaji,
        private readonly PenyimpanFlash $flash,
        private readonly PenggunaMasuk $penggunaMasuk,
        private readonly AmbilDetailPesanan $ambilDetailPesanan,
        private readonly SimulasiBayar $simulasiBayar,
        private readonly PengendaliGalat $pengendaliGalat,
    ) {
    }

    public function tampilkan(PermintaanHttp $permintaan, string $kode): ResponsHttp
    {
        try {
            $pesanan = $this->ambilDetailPesanan->jalankan($kode, $this->penggunaMasuk->id());
        } catch (PesananTidakDitemukan) {
            return $this->pengendaliGalat->tidakDitemukan();
        }

        return ResponsHttp::html($this->penyaji->render('pembayaran', ['judul' => 'Pembayaran', 'pesanan' => $pesanan]));
    }

    public function simulasi(PermintaanHttp $permintaan, string $kode): ResponsHttp
    {
        try {
            $this->simulasiBayar->jalankan($kode, $this->penggunaMasuk->id());
        } catch (PesananTidakDitemukan) {
            return $this->pengendaliGalat->tidakDitemukan();
        } catch (TransisiStatusTidakSah) {
            $this->flash->tambahPesan('galat', 'Pesanan ini sudah dibatalkan sehingga tidak bisa dibayar.');

            return ResponsHttp::alihkan('/pesanan/' . rawurlencode($kode));
        }
        $this->flash->tambahPesan('sukses', 'Pembayaran berhasil dicatat (simulasi). Pesanan Anda akan segera diproses.');

        return ResponsHttp::alihkan('/pembayaran/' . rawurlencode($kode));
    }
}
