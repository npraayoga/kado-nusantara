<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Penjaga;

use KadoNusantara\Presentasi\Http\PermintaanHttp;
use KadoNusantara\Presentasi\Http\ResponsHttp;

/** Pemeriksa sebelum pengendali berjalan; mengembalikan respons bila permintaan harus dihentikan. */
interface Penjaga
{
    public function periksa(PermintaanHttp $permintaan): ?ResponsHttp;
}
