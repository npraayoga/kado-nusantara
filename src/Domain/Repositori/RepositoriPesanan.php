<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Repositori;

use KadoNusantara\Domain\Entitas\Pesanan;
use KadoNusantara\Domain\Nilai\StatusPesanan;

interface RepositoriPesanan
{
    /** Menyimpan pesanan baru beserta item dan pembayarannya. */
    public function simpan(Pesanan $pesanan): Pesanan;

    /** $kunci = true mengunci barisnya (FOR UPDATE) untuk dipakai di dalam transaksi. */
    public function cariBerdasarkanKode(string $kode, bool $kunci = false): ?Pesanan;

    public function kodeSudahAda(string $kode): bool;

    /** @return list<Pesanan> terbaru dulu */
    public function daftarBerdasarkanPengguna(int $penggunaId): array;

    public function ubahStatus(int $id, StatusPesanan $status): void;
}
