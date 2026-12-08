<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Nilai;

/** Status pesanan beserta aturan transisinya (BR-05). */
enum StatusPesanan: string
{
    case MenungguPembayaran = 'menunggu_pembayaran';
    case Dibayar = 'dibayar';
    case Diproses = 'diproses';
    case Dikirim = 'dikirim';
    case Selesai = 'selesai';
    case Dibatalkan = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::MenungguPembayaran => 'Menunggu Pembayaran',
            self::Dibayar => 'Dibayar',
            self::Diproses => 'Diproses',
            self::Dikirim => 'Dikirim',
            self::Selesai => 'Selesai',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    /** Pesanan valid (BR-08) dipakai untuk "terlaris" dan rekomendasi. */
    public function apakahValid(): bool
    {
        return in_array($this, self::daftarValid(), true);
    }

    /** @return list<self> */
    public static function daftarValid(): array
    {
        return [self::Dibayar, self::Diproses, self::Dikirim, self::Selesai];
    }

    /** @return list<string> nilai teks, siap dipakai pada klausa IN */
    public static function nilaiValid(): array
    {
        return array_map(static fn (self $status): string => $status->value, self::daftarValid());
    }

    /** @return list<self> */
    public function transisiTerbuka(): array
    {
        return match ($this) {
            self::MenungguPembayaran => [self::Dibayar, self::Dibatalkan],
            self::Dibayar => [self::Diproses, self::Dibatalkan],
            self::Diproses => [self::Dikirim, self::Dibatalkan],
            self::Dikirim => [self::Selesai],
            self::Selesai, self::Dibatalkan => [],
        };
    }

    public function bisaBerpindahKe(self $tujuan): bool
    {
        return in_array($tujuan, $this->transisiTerbuka(), true);
    }
}
