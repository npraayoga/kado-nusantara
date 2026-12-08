<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Pengendali\Admin;

use KadoNusantara\Aplikasi\KasusPenggunaan\Admin\DaftarPesananAdmin;
use KadoNusantara\Aplikasi\KasusPenggunaan\Admin\UbahStatusPesanan;
use KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan\AmbilDetailPesanan;
use KadoNusantara\Aplikasi\Kontrak\PenyimpanFlash;
use KadoNusantara\Domain\Nilai\StatusPesanan;
use KadoNusantara\Domain\Pengecualian\PesananTidakDitemukan;
use KadoNusantara\Domain\Pengecualian\TransisiStatusTidakSah;
use KadoNusantara\Presentasi\Http\PenggunaMasuk;
use KadoNusantara\Presentasi\Http\PermintaanHttp;
use KadoNusantara\Presentasi\Http\ResponsHttp;
use KadoNusantara\Presentasi\Pengendali\PengendaliGalat;
use KadoNusantara\Presentasi\Penyaji\PenyajiTampilan;
use KadoNusantara\Presentasi\Permintaan\PermintaanDaftarAdmin;

final class PengendaliPesananAdmin
{
    public function __construct(
        private readonly PenyajiTampilan $penyaji,
        private readonly PenyimpanFlash $flash,
        private readonly PenggunaMasuk $penggunaMasuk,
        private readonly DaftarPesananAdmin $daftarPesanan,
        private readonly AmbilDetailPesanan $ambilDetailPesanan,
        private readonly UbahStatusPesanan $ubahStatusPesanan,
        private readonly PengendaliGalat $pengendaliGalat,
    ) {
    }

    public function daftar(PermintaanHttp $permintaan): ResponsHttp
    {
        $status = PermintaanDaftarAdmin::statusPesanan($permintaan);
        $kata = PermintaanDaftarAdmin::kataKunciKode($permintaan);

        return ResponsHttp::html($this->penyaji->render('admin/pesanan_daftar', [
            'judul' => 'Kelola Pesanan',
            'menuAktif' => 'pesanan',
            'hasil' => $this->daftarPesanan->jalankan($status, $kata, PermintaanDaftarAdmin::halaman($permintaan)),
            'status' => $status,
            'kataKunci' => $kata,
        ], 'admin'));
    }

    public function detail(PermintaanHttp $permintaan, string $kode): ResponsHttp
    {
        try {
            $pesanan = $this->ambilDetailPesanan->jalankan($kode, $this->penggunaMasuk->id(), true);
        } catch (PesananTidakDitemukan) {
            return $this->pengendaliGalat->tidakDitemukan();
        }

        return ResponsHttp::html($this->penyaji->render('admin/pesanan_detail', [
            'judul' => 'Pesanan ' . $pesanan->kodePesanan,
            'menuAktif' => 'pesanan',
            'pesanan' => $pesanan,
        ], 'admin'));
    }

    public function ubahStatus(PermintaanHttp $permintaan, string $kode): ResponsHttp
    {
        $alamat = '/admin/pesanan/' . rawurlencode($kode);
        $statusBaru = StatusPesanan::tryFrom($permintaan->nilaiIsi('status'));
        if ($statusBaru === null) {
            $this->flash->tambahPesan('galat', 'Pilih status baru yang valid.');

            return ResponsHttp::alihkan($alamat);
        }
        $resi = mb_substr($permintaan->nilaiIsi('nomor_resi'), 0, 40);
        if ($resi !== '' && preg_match('/^[A-Za-z0-9\-\/ ]+$/', $resi) !== 1) {
            $this->flash->tambahPesan('galat', 'Nomor resi hanya boleh berisi huruf, angka, spasi, tanda hubung, dan garis miring.');

            return ResponsHttp::alihkan($alamat);
        }

        try {
            $this->ubahStatusPesanan->jalankan($kode, $statusBaru, $resi === '' ? null : $resi, $this->penggunaMasuk->id());
        } catch (PesananTidakDitemukan) {
            return $this->pengendaliGalat->tidakDitemukan();
        } catch (TransisiStatusTidakSah $galat) {
            $this->flash->tambahPesan('galat', $galat->getMessage());

            return ResponsHttp::alihkan($alamat);
        }
        $pesan = 'Status pesanan diubah menjadi "' . $statusBaru->label() . '".';
        if ($statusBaru === StatusPesanan::Dibatalkan) {
            $pesan .= ' Stok produk sudah dikembalikan.';
        }
        $this->flash->tambahPesan('sukses', $pesan);

        return ResponsHttp::alihkan($alamat);
    }
}
