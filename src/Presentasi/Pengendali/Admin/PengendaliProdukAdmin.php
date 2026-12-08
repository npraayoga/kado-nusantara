<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Pengendali\Admin;

use KadoNusantara\Aplikasi\KasusPenggunaan\Admin\AmbilProdukAdmin;
use KadoNusantara\Aplikasi\KasusPenggunaan\Admin\DaftarProdukAdmin;
use KadoNusantara\Aplikasi\KasusPenggunaan\Admin\SimpanProduk;
use KadoNusantara\Aplikasi\KasusPenggunaan\Admin\UbahStatusProduk;
use KadoNusantara\Aplikasi\KasusPenggunaan\Admin\UbahStokProduk;
use KadoNusantara\Aplikasi\KasusPenggunaan\Katalog\DaftarKategori;
use KadoNusantara\Aplikasi\Kontrak\PenyimpanFlash;
use KadoNusantara\Domain\Pengecualian\DataTidakValid;
use KadoNusantara\Domain\Pengecualian\ProdukTidakDitemukan;
use KadoNusantara\Presentasi\Http\PermintaanHttp;
use KadoNusantara\Presentasi\Http\ResponsHttp;
use KadoNusantara\Presentasi\Pengendali\PengendaliGalat;
use KadoNusantara\Presentasi\Penyaji\PenyajiTampilan;
use KadoNusantara\Presentasi\Permintaan\PermintaanDaftarAdmin;
use KadoNusantara\Presentasi\Permintaan\PermintaanKeranjang;
use KadoNusantara\Presentasi\Permintaan\PermintaanProduk;

final class PengendaliProdukAdmin
{
    public function __construct(
        private readonly PenyajiTampilan $penyaji,
        private readonly PenyimpanFlash $flash,
        private readonly DaftarProdukAdmin $daftarProduk,
        private readonly AmbilProdukAdmin $ambilProduk,
        private readonly SimpanProduk $simpanProduk,
        private readonly UbahStatusProduk $ubahStatusProduk,
        private readonly UbahStokProduk $ubahStokProduk,
        private readonly DaftarKategori $daftarKategori,
        private readonly PengendaliGalat $pengendaliGalat,
    ) {
    }

    public function daftar(PermintaanHttp $permintaan): ResponsHttp
    {
        $filter = PermintaanDaftarAdmin::filterProduk($permintaan);

        return ResponsHttp::html($this->penyaji->render('admin/produk_daftar', [
            'judul' => 'Kelola Produk',
            'menuAktif' => 'produk',
            'hasil' => $this->daftarProduk->jalankan($filter, PermintaanDaftarAdmin::halaman($permintaan)),
            'filter' => $filter,
            'daftarKategori' => $this->daftarKategori->jalankan(),
        ], 'admin'));
    }

    public function formulirTambah(PermintaanHttp $permintaan): ResponsHttp
    {
        return $this->tampilkanFormulir(null);
    }

    public function tambah(PermintaanHttp $permintaan): ResponsHttp
    {
        return $this->simpan($permintaan, null);
    }

    public function formulirUbah(PermintaanHttp $permintaan, string $id): ResponsHttp
    {
        try {
            return $this->tampilkanFormulir($this->ambilProduk->jalankan((int) $id));
        } catch (ProdukTidakDitemukan) {
            return $this->pengendaliGalat->tidakDitemukan();
        }
    }

    public function ubah(PermintaanHttp $permintaan, string $id): ResponsHttp
    {
        return $this->simpan($permintaan, (int) $id);
    }

    public function ubahStatus(PermintaanHttp $permintaan, string $id): ResponsHttp
    {
        $tujuan = PermintaanKeranjang::tujuanKembali($permintaan, '/admin/produk');
        $aktif = $permintaan->nilaiIsi('aktif') === '1';

        try {
            $produk = $this->ubahStatusProduk->jalankan((int) $id, $aktif);
        } catch (ProdukTidakDitemukan) {
            return $this->pengendaliGalat->tidakDitemukan();
        }
        $this->flash->tambahPesan('sukses', $produk->nama . ($aktif ? ' diaktifkan dan tampil di katalog.' : ' dinonaktifkan dan disembunyikan dari katalog.'));

        return ResponsHttp::alihkan($tujuan);
    }

    public function ubahStok(PermintaanHttp $permintaan, string $id): ResponsHttp
    {
        $tujuan = PermintaanKeranjang::tujuanKembali($permintaan, '/admin/produk');
        $teks = $permintaan->nilaiIsi('stok');
        try {
            if ($teks === '' || preg_match('/^-?\d+$/', $teks) !== 1) {
                throw new DataTidakValid(['stok' => 'Stok harus berupa angka bulat.']);
            }
            $produk = $this->ubahStokProduk->jalankan((int) $id, (int) $teks);
        } catch (DataTidakValid $galat) {
            $this->flash->tambahPesan('galat', $galat->galat['stok'] ?? 'Stok tidak valid.');

            return ResponsHttp::alihkan($tujuan);
        } catch (ProdukTidakDitemukan) {
            return $this->pengendaliGalat->tidakDitemukan();
        }
        $this->flash->tambahPesan('sukses', 'Stok ' . $produk->nama . ' diubah menjadi ' . (int) $teks . '.');

        return ResponsHttp::alihkan($tujuan);
    }

    private function simpan(PermintaanHttp $permintaan, ?int $id): ResponsHttp
    {
        $alamatForm = $id === null ? '/admin/produk/tambah' : '/admin/produk/' . $id . '/ubah';
        try {
            $produk = $this->simpanProduk->jalankan($id, PermintaanProduk::validasi($permintaan));
        } catch (DataTidakValid $galat) {
            $this->flash->simpanFormulir(PermintaanProduk::nilaiUlang($permintaan), $galat->galat);

            return ResponsHttp::alihkan($alamatForm);
        } catch (ProdukTidakDitemukan) {
            return $this->pengendaliGalat->tidakDitemukan();
        }
        $this->flash->tambahPesan('sukses', 'Produk ' . $produk->nama . ($id === null ? ' berhasil ditambahkan.' : ' berhasil diperbarui.'));

        return ResponsHttp::alihkan('/admin/produk');
    }

    private function tampilkanFormulir(?\KadoNusantara\Domain\Entitas\Produk $produk): ResponsHttp
    {
        return ResponsHttp::html($this->penyaji->render('admin/produk_form', [
            'judul' => $produk === null ? 'Tambah Produk' : 'Ubah Produk',
            'menuAktif' => 'produk',
            'produk' => $produk,
            'daftarKategori' => $this->daftarKategori->jalankan(),
        ], 'admin'));
    }
}
