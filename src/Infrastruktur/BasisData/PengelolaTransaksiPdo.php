<?php

declare(strict_types=1);

namespace KadoNusantara\Infrastruktur\BasisData;

use KadoNusantara\Aplikasi\Kontrak\PengelolaTransaksi;
use Throwable;

final class PengelolaTransaksiPdo implements PengelolaTransaksi
{
    public function __construct(private readonly KoneksiBasisData $koneksi)
    {
    }

    public function jalankan(callable $operasi): mixed
    {
        $pdo = $this->koneksi->ambil();
        $pdo->beginTransaction();
        try {
            $hasil = $operasi();
            $pdo->commit();

            return $hasil;
        } catch (Throwable $galat) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $galat;
        }
    }
}
