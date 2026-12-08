<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Entitas;

use DateTimeImmutable;
use InvalidArgumentException;
use KadoNusantara\Domain\Pengecualian\StokTidakCukup;

final class Produk
{
    /** Stok menipis = stok kurang dari atau sama dengan batas ini (BR-09). */
    public const BATAS_STOK_MENIPIS = 5;

    public function __construct(
        public readonly int $id,
        public readonly int $kategoriId,
        public readonly string $namaKategori,
        public readonly string $slugKategori,
        public readonly string $nama,
        public readonly string $slug,
        public readonly string $deskripsi,
        public readonly int $harga,
        private int $stok,
        public readonly ?string $gambar,
        public readonly bool $aktif,
        public readonly DateTimeImmutable $dibuatPada,
        public readonly bool $terlaris = false,
    ) {
    }

    public function stok(): int
    {
        return $this->stok;
    }

    public function apakahTersedia(): bool
    {
        return $this->aktif && $this->stok > 0;
    }

    public function apakahStokMenipis(): bool
    {
        return $this->stok <= self::BATAS_STOK_MENIPIS;
    }

    public function kurangiStok(int $jumlah): void
    {
        if ($jumlah < 1) {
            throw new InvalidArgumentException('Jumlah pengurangan stok harus positif.');
        }
        if ($jumlah > $this->stok) {
            throw new StokTidakCukup($this->nama, $this->stok);
        }
        $this->stok -= $jumlah;
    }

    public function tambahStok(int $jumlah): void
    {
        if ($jumlah < 1) {
            throw new InvalidArgumentException('Jumlah penambahan stok harus positif.');
        }
        $this->stok += $jumlah;
    }
}
