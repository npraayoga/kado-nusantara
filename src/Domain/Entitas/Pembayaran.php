<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Entitas;

use DateTimeImmutable;
use KadoNusantara\Domain\Nilai\MetodePembayaran;
use KadoNusantara\Domain\Nilai\StatusPembayaran;

final class Pembayaran
{
    public function __construct(
        public readonly ?int $id,
        public readonly MetodePembayaran $metode,
        private StatusPembayaran $status,
        public readonly string $kodeReferensi,
        private ?DateTimeImmutable $dibayarPada = null,
    ) {
    }

    public function status(): StatusPembayaran
    {
        return $this->status;
    }

    public function dibayarPada(): ?DateTimeImmutable
    {
        return $this->dibayarPada;
    }

    public function apakahBerhasil(): bool
    {
        return $this->status === StatusPembayaran::Berhasil;
    }

    public function tandaiBerhasil(DateTimeImmutable $waktu): void
    {
        $this->status = StatusPembayaran::Berhasil;
        $this->dibayarPada = $waktu;
    }
}
