<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Entitas;

use DateTimeImmutable;
use KadoNusantara\Domain\Nilai\PeranPengguna;

final class Pengguna
{
    public function __construct(
        public readonly int $id,
        public readonly string $nama,
        public readonly string $email,
        public readonly string $kataSandiHash,
        public readonly string $telepon,
        public readonly PeranPengguna $peran,
        public readonly DateTimeImmutable $dibuatPada,
    ) {
    }

    public function cocokKataSandi(string $kataSandi): bool
    {
        return password_verify($kataSandi, $this->kataSandiHash);
    }

    public function apakahAdmin(): bool
    {
        return $this->peran === PeranPengguna::Admin;
    }
}
