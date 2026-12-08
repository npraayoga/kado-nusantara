<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Layanan;

use KadoNusantara\Domain\Nilai\KeterkaitanProduk;
use KadoNusantara\Domain\Nilai\ProdukTerlaris;

/**
 * Logika murni rekomendasi (PRD Bagian 6): menggabungkan skor, mengurutkan, menyingkirkan produk
 * yang tak boleh muncul, lalu melengkapi dengan fallback. Tanpa akses basis data agar mudah diuji.
 */
final class PenyusunRekomendasi
{
    public const JUMLAH_REKOMENDASI = 4;

    /**
     * A. Produk terkait untuk produk $produkId ("Sering dibeli bersama").
     *
     * @param list<KeterkaitanProduk> $keterkaitan keterkaitan produk ini dengan produk lain
     * @param list<ProdukTerlaris> $terlarisKategori terlaris pada kategori yang sama
     * @param list<ProdukTerlaris> $terlarisGlobal
     * @return list<int> id produk, paling relevan dulu
     */
    public function susunTerkait(int $produkId, array $keterkaitan, array $terlarisKategori, array $terlarisGlobal): array
    {
        $hasil = $this->urutkanBerdasarkanSkor($keterkaitan, [$produkId]);

        return $this->lengkapi($hasil, [$produkId], $terlarisKategori, $terlarisGlobal);
    }

    /**
     * B. Pilihan untuk pelanggan yang riwayat belinya $riwayat (himpunan H).
     * Skor(Q) = jumlah co(P, Q) untuk semua P dalam H, dengan Q di luar H.
     *
     * @param list<int> $riwayat
     * @param list<KeterkaitanProduk> $keterkaitan keterkaitan semua produk dalam H
     * @param list<ProdukTerlaris> $terlarisGlobal
     * @return list<int>
     */
    public function susunPersonal(array $riwayat, array $keterkaitan, array $terlarisGlobal): array
    {
        $hasil = $this->urutkanBerdasarkanSkor($keterkaitan, $riwayat);

        return $this->lengkapi($hasil, $riwayat, [], $terlarisGlobal);
    }

    /**
     * Terlaris global untuk pengunjung tanpa riwayat.
     *
     * @param list<ProdukTerlaris> $terlarisGlobal
     * @return list<int>
     */
    public function susunTerlaris(array $terlarisGlobal): array
    {
        return $this->lengkapi([], [], [], $terlarisGlobal);
    }

    /**
     * @param list<KeterkaitanProduk> $keterkaitan
     * @param list<int> $dikecualikan
     * @return list<int>
     */
    private function urutkanBerdasarkanSkor(array $keterkaitan, array $dikecualikan): array
    {
        /** @var array<int, array{skor: int, terjual: int}> $skor */
        $skor = [];
        foreach ($keterkaitan as $baris) {
            $id = $baris->produkTerkaitId;
            if (in_array($id, $dikecualikan, true)) {
                continue;
            }
            $skor[$id] ??= ['skor' => 0, 'terjual' => $baris->totalTerjualTerkait];
            $skor[$id]['skor'] += $baris->jumlahPesanan;
        }

        $daftarId = array_keys($skor);
        // Skor menurun; seri: total terjual menurun; seri lagi: id menaik (hasil selalu deterministik).
        usort($daftarId, static fn (int $a, int $b): int =>
            [$skor[$b]['skor'], $skor[$b]['terjual'], $a] <=> [$skor[$a]['skor'], $skor[$a]['terjual'], $b]);

        return $daftarId;
    }

    /**
     * @param list<int> $hasil
     * @param list<int> $dikecualikan
     * @param list<ProdukTerlaris> ...$sumberFallback
     * @return list<int>
     */
    private function lengkapi(array $hasil, array $dikecualikan, array ...$sumberFallback): array
    {
        $hasil = array_slice($hasil, 0, self::JUMLAH_REKOMENDASI);
        foreach ($sumberFallback as $sumber) {
            foreach ($sumber as $kandidat) {
                if (count($hasil) >= self::JUMLAH_REKOMENDASI) {
                    break 2;
                }
                $id = $kandidat->produkId;
                if (!in_array($id, $hasil, true) && !in_array($id, $dikecualikan, true)) {
                    $hasil[] = $id;
                }
            }
        }

        return $hasil;
    }
}
