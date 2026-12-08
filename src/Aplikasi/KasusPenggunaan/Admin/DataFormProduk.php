<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Admin;

use KadoNusantara\Aplikasi\Kontrak\BerkasUnggahan;

/** Isian formulir produk dari admin, termasuk unggahan gambar baru (opsional). */
final class DataFormProduk
{
    public function __construct(
        public readonly int $kategoriId,
        public readonly string $nama,
        public readonly string $deskripsi,
        public readonly int $harga,
        public readonly int $stok,
        public readonly ?BerkasUnggahan $gambarBaru,
    ) {
    }
}
