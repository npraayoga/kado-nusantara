<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Repositori;

use KadoNusantara\Domain\Entitas\Produk;
use KadoNusantara\Domain\Nilai\DataProduk;
use KadoNusantara\Domain\Nilai\FilterAdminProduk;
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

    // ----- khusus pengelolaan admin -----

    /** Produk aktif maupun nonaktif. */
    public function cariBerdasarkanId(int $id): ?Produk;

    public function cariUntukAdmin(FilterAdminProduk $filter, int $halaman, int $ukuranHalaman): HalamanProduk;

    /** @return list<Produk> produk aktif dengan stok <= batas, stok paling sedikit dulu */
    public function daftarStokMenipis(int $batas): array;

    public function slugSudahAda(string $slug, ?int $kecualiId = null): bool;

    public function buat(DataProduk $data, string $slug): Produk;

    /** Slug tidak diubah agar tautan lama tetap berlaku. */
    public function perbarui(int $id, DataProduk $data): void;

    public function ubahStatusAktif(int $id, bool $aktif): void;

    public function ubahStok(int $id, int $stok): void;
}
