<?php

declare(strict_types=1);

use KadoNusantara\Presentasi\Pengendali\PengendaliBeranda;

// Format: [metode HTTP, pola jalur, kelas pengendali, nama metode].
// Pola boleh memuat {parameter}; nilainya diteruskan ke metode pengendali.
return [
    ['GET', '/', PengendaliBeranda::class, 'tampilkan'],
];
