<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Repositori;

use KadoNusantara\Domain\Entitas\Pembayaran;

interface RepositoriPembayaran
{
    /** Menyimpan status dan waktu bayar milik pembayaran pada pesanan tersebut. */
    public function simpanHasil(int $pesananId, Pembayaran $pembayaran): void;
}
