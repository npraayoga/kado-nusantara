<?php

declare(strict_types=1);

use KadoNusantara\Presentasi\Pengendali\PengendaliAutentikasi;
use KadoNusantara\Presentasi\Pengendali\PengendaliBeranda;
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

    ['GET', '/daftar', PengendaliAutentikasi::class, 'formulirDaftar', [PenjagaTamu::class]],
    ['POST', '/daftar', PengendaliAutentikasi::class, 'daftar', [PenjagaTamu::class]],
    ['GET', '/masuk', PengendaliAutentikasi::class, 'formulirMasuk', [PenjagaTamu::class]],
    ['POST', '/masuk', PengendaliAutentikasi::class, 'masuk', [PenjagaTamu::class]],
    ['POST', '/keluar', PengendaliAutentikasi::class, 'keluar', [PenjagaMasuk::class]],
];
