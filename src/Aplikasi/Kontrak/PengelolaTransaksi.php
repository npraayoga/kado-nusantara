<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\Kontrak;

interface PengelolaTransaksi
{
    /**
     * Menjalankan operasi dalam satu transaksi: commit bila selesai, rollback bila ada pengecualian.
     *
     * @template T
     * @param callable(): T $operasi
     * @return T
     */
    public function jalankan(callable $operasi): mixed;
}
