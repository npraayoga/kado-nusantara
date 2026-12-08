<?php

declare(strict_types=1);

// Pengaturan aplikasi non-rahasia. Kredensial basis data ada di basis_data.php (tidak masuk Git).
return [
    'nama_toko' => 'Kado Nusantara',
    // Galat rinci hanya tampil di server pengembangan bawaan PHP (php -S); di hosting selalu tersembunyi.
    'mode_debug' => PHP_SAPI === 'cli-server',
    'ongkos_kirim' => [
        'reguler' => 15000,
        'ekspres' => 30000,
    ],
    'batas_stok_menipis' => 5,
    'ukuran_halaman' => 12,
    'zona_waktu' => 'Asia/Jakarta',
];
