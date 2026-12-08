<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Layanan;

use KadoNusantara\Domain\Nilai\MetodePembayaran;

/** Nomor virtual account / kode QR palsu untuk simulasi; tidak terhubung ke bank mana pun. */
final class PembuatReferensiPembayaran
{
    public function buat(MetodePembayaran $metode): string
    {
        return match ($metode) {
            MetodePembayaran::TransferBank => '8808' . str_pad((string) random_int(0, 9999999999), 10, '0', STR_PAD_LEFT),
            MetodePembayaran::DompetDigital => 'QR-' . strtoupper(bin2hex(random_bytes(6))),
        };
    }
}
