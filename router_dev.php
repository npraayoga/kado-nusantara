<?php

declare(strict_types=1);

// Router untuk `php -S localhost:8000 router_dev.php`; meniru aturan .htaccess.
$jalur = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if (preg_match('#^/(src|config|database|tools|docs|\.git)(/|$)#', $jalur) === 1) {
    http_response_code(403);
    echo 'Akses ditolak.';
    return true;
}

$berkas = __DIR__ . $jalur;
if ($jalur !== '/' && is_file($berkas) && !str_ends_with($berkas, '.php')) {
    return false; // biarkan server bawaan PHP menyajikan berkas statis
}

require __DIR__ . '/index.php';
return true;
