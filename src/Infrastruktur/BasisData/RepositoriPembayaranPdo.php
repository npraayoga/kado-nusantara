<?php

declare(strict_types=1);

namespace KadoNusantara\Infrastruktur\BasisData;

use KadoNusantara\Domain\Entitas\Pembayaran;
use KadoNusantara\Domain\Repositori\RepositoriPembayaran;

final class RepositoriPembayaranPdo implements RepositoriPembayaran
{
    public function __construct(private readonly KoneksiBasisData $koneksi)
    {
    }

    public function simpanHasil(int $pesananId, Pembayaran $pembayaran): void
    {
        $pernyataan = $this->koneksi->ambil()->prepare(
            'UPDATE pembayaran SET status = :status, dibayar_pada = :dibayar_pada WHERE pesanan_id = :pesanan_id',
        );
        $pernyataan->execute([
            'status' => $pembayaran->status()->value,
            'dibayar_pada' => $pembayaran->dibayarPada()?->format('Y-m-d H:i:s'),
            'pesanan_id' => $pesananId,
        ]);
    }
}
