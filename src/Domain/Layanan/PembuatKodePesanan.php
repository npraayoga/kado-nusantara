<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Layanan;

use DateTimeImmutable;

/** Kode pesanan berbentuk KN-YYYYMMDD-XXXX (BR-10). */
final class PembuatKodePesanan
{
    // Tanpa huruf/angka yang mudah tertukar (I, O, 0, 1) agar enak dibaca dan dibacakan.
    private const HURUF = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    public function buat(DateTimeImmutable $waktu): string
    {
        $akhiran = '';
        for ($i = 0; $i < 4; $i++) {
            $akhiran .= self::HURUF[random_int(0, strlen(self::HURUF) - 1)];
        }

        return 'KN-' . $waktu->format('Ymd') . '-' . $akhiran;
    }
}
