<?php

declare(strict_types=1);

use KadoNusantara\Presentasi\Pengendali\Admin\PengendaliDashboard;
use KadoNusantara\Presentasi\Pengendali\Admin\PengendaliPesananAdmin;
use KadoNusantara\Presentasi\Pengendali\Admin\PengendaliProdukAdmin;
use KadoNusantara\Presentasi\Pengendali\PengendaliAutentikasi;
use KadoNusantara\Presentasi\Pengendali\PengendaliBeranda;
use KadoNusantara\Presentasi\Pengendali\PengendaliCheckout;
use KadoNusantara\Presentasi\Pengendali\PengendaliKeranjang;
use KadoNusantara\Presentasi\Pengendali\PengendaliPembayaran;
use KadoNusantara\Presentasi\Pengendali\PengendaliPesanan;
use KadoNusantara\Presentasi\Pengendali\PengendaliProduk;
use KadoNusantara\Presentasi\Penjaga\PenjagaAdmin;
use KadoNusantara\Presentasi\Penjaga\PenjagaMasuk;
use KadoNusantara\Presentasi\Penjaga\PenjagaTamu;

// Format: [metode HTTP, pola jalur, kelas pengendali, nama metode, (opsional) daftar penjaga].
// Pola boleh memuat {parameter}; nilainya diteruskan ke metode pengendali.
// Semua POST otomatis diperiksa token CSRF-nya.
return [
    ['GET', '/', PengendaliBeranda::class, 'tampilkan'],

    ['GET', '/produk', PengendaliProduk::class, 'daftar'],
    ['GET', '/produk/{slug}', PengendaliProduk::class, 'detail'],

    ['GET', '/keranjang', PengendaliKeranjang::class, 'lihat'],
    ['POST', '/keranjang/tambah', PengendaliKeranjang::class, 'tambah'],
    ['POST', '/keranjang/ubah', PengendaliKeranjang::class, 'ubah'],
    ['POST', '/keranjang/hapus', PengendaliKeranjang::class, 'hapus'],
    ['POST', '/keranjang/kosongkan', PengendaliKeranjang::class, 'kosongkan'],

    ['GET', '/checkout', PengendaliCheckout::class, 'formulir', [PenjagaMasuk::class]],
    ['POST', '/checkout', PengendaliCheckout::class, 'simpan', [PenjagaMasuk::class]],
    ['GET', '/pembayaran/{kode}', PengendaliPembayaran::class, 'tampilkan', [PenjagaMasuk::class]],
    ['POST', '/pembayaran/{kode}/simulasi', PengendaliPembayaran::class, 'simulasi', [PenjagaMasuk::class]],
    ['GET', '/pesanan', PengendaliPesanan::class, 'daftar', [PenjagaMasuk::class]],
    ['GET', '/pesanan/{kode}', PengendaliPesanan::class, 'detail', [PenjagaMasuk::class]],
    ['POST', '/pesanan/{kode}/batal', PengendaliPesanan::class, 'batal', [PenjagaMasuk::class]],

    ['GET', '/daftar', PengendaliAutentikasi::class, 'formulirDaftar', [PenjagaTamu::class]],
    ['POST', '/daftar', PengendaliAutentikasi::class, 'daftar', [PenjagaTamu::class]],
    ['GET', '/masuk', PengendaliAutentikasi::class, 'formulirMasuk', [PenjagaTamu::class]],
    ['POST', '/masuk', PengendaliAutentikasi::class, 'masuk', [PenjagaTamu::class]],
    ['POST', '/keluar', PengendaliAutentikasi::class, 'keluar', [PenjagaMasuk::class]],

    ['GET', '/admin', PengendaliDashboard::class, 'tampilkan', [PenjagaAdmin::class]],
    ['GET', '/admin/produk', PengendaliProdukAdmin::class, 'daftar', [PenjagaAdmin::class]],
    ['GET', '/admin/produk/tambah', PengendaliProdukAdmin::class, 'formulirTambah', [PenjagaAdmin::class]],
    ['POST', '/admin/produk/tambah', PengendaliProdukAdmin::class, 'tambah', [PenjagaAdmin::class]],
    ['GET', '/admin/produk/{id}/ubah', PengendaliProdukAdmin::class, 'formulirUbah', [PenjagaAdmin::class]],
    ['POST', '/admin/produk/{id}/ubah', PengendaliProdukAdmin::class, 'ubah', [PenjagaAdmin::class]],
    ['POST', '/admin/produk/{id}/status', PengendaliProdukAdmin::class, 'ubahStatus', [PenjagaAdmin::class]],
    ['POST', '/admin/produk/{id}/stok', PengendaliProdukAdmin::class, 'ubahStok', [PenjagaAdmin::class]],
    ['GET', '/admin/pesanan', PengendaliPesananAdmin::class, 'daftar', [PenjagaAdmin::class]],
    ['GET', '/admin/pesanan/{kode}', PengendaliPesananAdmin::class, 'detail', [PenjagaAdmin::class]],
    ['POST', '/admin/pesanan/{kode}/status', PengendaliPesananAdmin::class, 'ubahStatus', [PenjagaAdmin::class]],
];
