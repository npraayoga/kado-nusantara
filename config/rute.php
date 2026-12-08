<?php

declare(strict_types=1);

use KadoNusantara\Presentasi\Pengendali\PengendaliAutentikasi;
use KadoNusantara\Presentasi\Pengendali\PengendaliBeranda;
use KadoNusantara\Presentasi\Pengendali\PengendaliCheckout;
use KadoNusantara\Presentasi\Pengendali\PengendaliKeranjang;
use KadoNusantara\Presentasi\Pengendali\PengendaliPembayaran;
use KadoNusantara\Presentasi\Pengendali\PengendaliPesanan;
use KadoNusantara\Presentasi\Pengendali\PengendaliProduk;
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
];
