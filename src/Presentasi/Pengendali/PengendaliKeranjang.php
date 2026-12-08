<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Pengendali;

use KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang\HapusDariKeranjang;
use KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang\HasilKeranjang;
use KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang\KosongkanKeranjang;
use KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang\LihatKeranjang;
use KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang\TambahKeKeranjang;
use KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang\UbahJumlahKeranjang;
use KadoNusantara\Aplikasi\Kontrak\PenyimpanFlash;
use KadoNusantara\Domain\Pengecualian\ProdukTidakDitemukan;
use KadoNusantara\Domain\Pengecualian\StokTidakCukup;
use KadoNusantara\Presentasi\Http\PermintaanHttp;
use KadoNusantara\Presentasi\Http\ResponsHttp;
use KadoNusantara\Presentasi\Penyaji\PenyajiTampilan;
use KadoNusantara\Presentasi\Permintaan\PermintaanKeranjang;

final class PengendaliKeranjang
{
    public function __construct(
        private readonly PenyajiTampilan $penyaji,
        private readonly PenyimpanFlash $flash,
        private readonly LihatKeranjang $lihatKeranjang,
        private readonly TambahKeKeranjang $tambahKeKeranjang,
        private readonly UbahJumlahKeranjang $ubahJumlahKeranjang,
        private readonly HapusDariKeranjang $hapusDariKeranjang,
        private readonly KosongkanKeranjang $kosongkanKeranjang,
    ) {
    }

    public function lihat(PermintaanHttp $permintaan): ResponsHttp
    {
        return ResponsHttp::html($this->penyaji->render('keranjang', [
            'judul' => 'Keranjang Belanja',
            'ringkasan' => $this->lihatKeranjang->jalankan(),
        ]));
    }

    public function tambah(PermintaanHttp $permintaan): ResponsHttp
    {
        $jumlah = max(1, PermintaanKeranjang::jumlah($permintaan));
        $tujuan = PermintaanKeranjang::tujuanKembali($permintaan, '/keranjang');

        try {
            $hasil = $this->tambahKeKeranjang->jalankan(PermintaanKeranjang::produkId($permintaan), $jumlah);
        } catch (StokTidakCukup | ProdukTidakDitemukan $galat) {
            return $this->tanggapi($permintaan, false, $this->pesanGalat($galat), null, $tujuan);
        }

        return $this->tanggapi($permintaan, true, $hasil->namaProduk . ' sudah masuk ke keranjang.', $hasil->jumlahItem, $tujuan);
    }

    public function ubah(PermintaanHttp $permintaan): ResponsHttp
    {
        try {
            $hasil = $this->ubahJumlahKeranjang->jalankan(
                PermintaanKeranjang::produkId($permintaan),
                PermintaanKeranjang::jumlah($permintaan, 0),
            );
        } catch (StokTidakCukup | ProdukTidakDitemukan $galat) {
            return $this->tanggapi($permintaan, false, $this->pesanGalat($galat), null, '/keranjang');
        }

        return $this->tanggapi($permintaan, true, 'Jumlah ' . $hasil->namaProduk . ' sudah diperbarui.', $hasil->jumlahItem, '/keranjang');
    }

    public function hapus(PermintaanHttp $permintaan): ResponsHttp
    {
        $jumlahItem = $this->hapusDariKeranjang->jalankan(PermintaanKeranjang::produkId($permintaan));

        return $this->tanggapi($permintaan, true, 'Produk sudah dikeluarkan dari keranjang.', $jumlahItem, '/keranjang');
    }

    public function kosongkan(PermintaanHttp $permintaan): ResponsHttp
    {
        $this->kosongkanKeranjang->jalankan();

        return $this->tanggapi($permintaan, true, 'Keranjang sudah dikosongkan.', 0, '/keranjang');
    }

    private function pesanGalat(StokTidakCukup | ProdukTidakDitemukan $galat): string
    {
        if ($galat instanceof StokTidakCukup) {
            return $galat->stokTersisa === 0
                ? $galat->namaProduk . ' sedang habis.'
                : sprintf('Stok %s hanya tersisa %d. Jumlah di keranjang tidak bisa melebihi stok.', $galat->namaProduk, $galat->stokTersisa);
        }

        return $galat->getMessage();
    }

    /** JSON untuk permintaan AJAX; selain itu pesan kilat lalu alihkan (berfungsi tanpa JavaScript). */
    private function tanggapi(PermintaanHttp $permintaan, bool $berhasil, string $pesan, ?int $jumlahKeranjang, string $tujuan): ResponsHttp
    {
        if ($permintaan->inginJson) {
            return ResponsHttp::json(
                ['berhasil' => $berhasil, 'pesan' => $pesan, 'jumlahKeranjang' => $jumlahKeranjang],
                $berhasil ? 200 : 422,
            );
        }
        $this->flash->tambahPesan($berhasil ? 'sukses' : 'galat', $pesan);

        return ResponsHttp::alihkan($tujuan);
    }
}
