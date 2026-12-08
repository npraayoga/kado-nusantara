<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Entitas;

use InvalidArgumentException;

/** Keranjang belanja: murni daftar produk dan jumlahnya; aturan stok diperiksa di kasus penggunaan. */
final class Keranjang
{
    /** @var array<int, int> id produk => jumlah */
    private array $jumlahPerProduk = [];

    /** @param array<int, int> $isi */
    public function __construct(array $isi = [])
    {
        foreach ($isi as $produkId => $jumlah) {
            if ($jumlah > 0) {
                $this->jumlahPerProduk[(int) $produkId] = (int) $jumlah;
            }
        }
    }

    public function tambah(int $produkId, int $jumlah): void
    {
        if ($jumlah < 1) {
            throw new InvalidArgumentException('Jumlah harus minimal 1.');
        }
        $this->jumlahPerProduk[$produkId] = $this->jumlahUntuk($produkId) + $jumlah;
    }

    /** Jumlah 0 atau negatif berarti produk dikeluarkan dari keranjang. */
    public function ubahJumlah(int $produkId, int $jumlah): void
    {
        if ($jumlah < 1) {
            $this->hapus($produkId);

            return;
        }
        $this->jumlahPerProduk[$produkId] = $jumlah;
    }

    public function hapus(int $produkId): void
    {
        unset($this->jumlahPerProduk[$produkId]);
    }

    public function kosongkan(): void
    {
        $this->jumlahPerProduk = [];
    }

    public function jumlahUntuk(int $produkId): int
    {
        return $this->jumlahPerProduk[$produkId] ?? 0;
    }

    /** Total kuantitas semua produk (angka di ikon keranjang). */
    public function jumlahItem(): int
    {
        return array_sum($this->jumlahPerProduk);
    }

    public function apakahKosong(): bool
    {
        return $this->jumlahPerProduk === [];
    }

    /** @return list<ItemKeranjang> */
    public function daftarItem(): array
    {
        $daftar = [];
        foreach ($this->jumlahPerProduk as $produkId => $jumlah) {
            $daftar[] = new ItemKeranjang($produkId, $jumlah);
        }

        return $daftar;
    }

    /** @return array<int, int> */
    public function keArray(): array
    {
        return $this->jumlahPerProduk;
    }
}
