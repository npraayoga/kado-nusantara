<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Repositori;

use KadoNusantara\Domain\Entitas\Produk;
use KadoNusantara\Domain\Nilai\FilterProduk;
use KadoNusantara\Domain\Nilai\HalamanProduk;

interface RepositoriProduk
{
    public function cari(FilterProduk $filter, int $halaman, int $ukuranHalaman): HalamanProduk;

    /** Hanya produk aktif. */
    public function cariAktifBerdasarkanSlug(string $slug): ?Produk;

    /** @return list<Produk> produk aktif terbaru */
    public function terbaru(int $jumlah): array;

    /**
     * Produk (aktif maupun tidak) menurut id, untuk keranjang dan riwayat.
     *
     * @param list<int> $daftarId
     * @return array<int, Produk> id => produk
     */
    public function cariBerdasarkanDaftarId(array $daftarId): array;

    /**
     * Mengunci baris produk (SELECT ... FOR UPDATE) dan membaca stok terkini; harus dipanggil di dalam transaksi.
     *
     * @param list<int> $daftarId
     * @return array<int, Produk> id => produk
     */
    public function kunciBaris(array $daftarId): array;

    /** Pengurangan atomik; false bila stok tidak mencukupi (stok tidak pernah negatif). */
    public function kurangiStok(int $id, int $jumlah): bool;

    public function tambahStok(int $id, int $jumlah): void;
}
