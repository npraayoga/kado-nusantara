<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Pengendali;

use KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan\BuatPesanan;
use KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan\SiapkanCheckout;
use KadoNusantara\Aplikasi\Kontrak\PenyimpanFlash;
use KadoNusantara\Domain\Pengecualian\DataTidakValid;
use KadoNusantara\Presentasi\Http\PenggunaMasuk;
use KadoNusantara\Presentasi\Http\PermintaanHttp;
use KadoNusantara\Presentasi\Http\ResponsHttp;
use KadoNusantara\Presentasi\Penyaji\PenyajiTampilan;
use KadoNusantara\Presentasi\Permintaan\PermintaanCheckout;

final class PengendaliCheckout
{
    public function __construct(
        private readonly PenyajiTampilan $penyaji,
        private readonly PenyimpanFlash $flash,
        private readonly PenggunaMasuk $penggunaMasuk,
        private readonly SiapkanCheckout $siapkanCheckout,
        private readonly BuatPesanan $buatPesanan,
    ) {
    }

    public function formulir(PermintaanHttp $permintaan): ResponsHttp
    {
        try {
            $data = $this->siapkanCheckout->jalankan($this->penggunaMasuk->id());
        } catch (DataTidakValid $galat) {
            $this->flash->tambahPesan('info', $galat->galat['keranjang'] ?? 'Keranjang belum siap untuk checkout.');

            return ResponsHttp::alihkan('/keranjang');
        }

        return ResponsHttp::html($this->penyaji->render('checkout', [
            'judul' => 'Pengiriman dan Pembayaran',
            'data' => $data,
        ]));
    }

    public function simpan(PermintaanHttp $permintaan): ResponsHttp
    {
        try {
            $data = PermintaanCheckout::validasi($permintaan, $this->penggunaMasuk->id());
            $pesanan = $this->buatPesanan->jalankan($data);
        } catch (DataTidakValid $galat) {
            if (isset($galat->galat['keranjang'])) {
                // Masalah stok/keranjang: kembali ke keranjang agar pengguna bisa menyesuaikan.
                $this->flash->tambahPesan('galat', $galat->galat['keranjang']);

                return ResponsHttp::alihkan('/keranjang');
            }
            $this->flash->simpanFormulir(PermintaanCheckout::nilaiUlang($permintaan), $galat->galat);

            return ResponsHttp::alihkan('/checkout');
        }

        return ResponsHttp::alihkan('/pembayaran/' . rawurlencode($pesanan->kodePesanan));
    }
}
