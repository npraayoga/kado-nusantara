<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Pengendali;

use KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan\AmbilDetailPesanan;
use KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan\BatalkanPesanan;
use KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan\DaftarPesananPelanggan;
use KadoNusantara\Aplikasi\Kontrak\PenyimpanFlash;
use KadoNusantara\Domain\Pengecualian\PesananTidakDitemukan;
use KadoNusantara\Domain\Pengecualian\TransisiStatusTidakSah;
use KadoNusantara\Presentasi\Http\PenggunaMasuk;
use KadoNusantara\Presentasi\Http\PermintaanHttp;
use KadoNusantara\Presentasi\Http\ResponsHttp;
use KadoNusantara\Presentasi\Penyaji\PenyajiTampilan;

final class PengendaliPesanan
{
    public function __construct(
        private readonly PenyajiTampilan $penyaji,
        private readonly PenyimpanFlash $flash,
        private readonly PenggunaMasuk $penggunaMasuk,
        private readonly DaftarPesananPelanggan $daftarPesanan,
        private readonly AmbilDetailPesanan $ambilDetailPesanan,
        private readonly BatalkanPesanan $batalkanPesanan,
        private readonly PengendaliGalat $pengendaliGalat,
    ) {
    }

    public function daftar(PermintaanHttp $permintaan): ResponsHttp
    {
        return ResponsHttp::html($this->penyaji->render('pesanan_daftar', [
            'judul' => 'Pesanan Saya',
            'daftarPesanan' => $this->daftarPesanan->jalankan($this->penggunaMasuk->id()),
        ]));
    }

    public function detail(PermintaanHttp $permintaan, string $kode): ResponsHttp
    {
        try {
            $pesanan = $this->ambilDetailPesanan->jalankan($kode, $this->penggunaMasuk->id());
        } catch (PesananTidakDitemukan) {
            return $this->pengendaliGalat->tidakDitemukan();
        }

        return ResponsHttp::html($this->penyaji->render('pesanan_detail', ['judul' => 'Pesanan ' . $pesanan->kodePesanan, 'pesanan' => $pesanan]));
    }

    public function batal(PermintaanHttp $permintaan, string $kode): ResponsHttp
    {
        try {
            $this->batalkanPesanan->jalankan($kode, $this->penggunaMasuk->id());
        } catch (PesananTidakDitemukan) {
            return $this->pengendaliGalat->tidakDitemukan();
        } catch (TransisiStatusTidakSah) {
            $this->flash->tambahPesan('galat', 'Pesanan ini tidak bisa dibatalkan lagi karena sudah dibayar atau sudah dibatalkan.');

            return ResponsHttp::alihkan('/pesanan/' . rawurlencode($kode));
        }
        $this->flash->tambahPesan('sukses', 'Pesanan dibatalkan dan stok produk dikembalikan.');

        return ResponsHttp::alihkan('/pesanan/' . rawurlencode($kode));
    }
}
