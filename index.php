<?php

declare(strict_types=1);

// Titik masuk tunggal: hanya merakit autoload lalu menyerahkan kendali ke Aplikasi.
require __DIR__ . '/src/Bootstrap/Pemuat.php';

KadoNusantara\Bootstrap\Pemuat::daftarkan(__DIR__ . '/src');

(new KadoNusantara\Bootstrap\Aplikasi(__DIR__))->jalankan();
