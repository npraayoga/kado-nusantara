<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Rekomendasi;

use KadoNusantara\Domain\Entitas\Produk;
use KadoNusantara\Domain\Layanan\PenyusunRekomendasi;
use KadoNusantara\Domain\Repositori\RepositoriProduk;
use KadoNusantara\Domain\Repositori\RepositoriRekomendasi;

/** FR-14: rekomendasi personal bagi pelanggan berhistori; selain itu produk terlaris. */
final class AmbilRekomendasiBeranda
{
    public function __construct(
        private readonly RepositoriRekomendasi $repositoriRekomendasi,
        private readonly RepositoriProduk $repositoriProduk,
        private readonly PenyusunRekomendasi $penyusun,
    ) {
    }

    public function jalankan(?int $penggunaId): HasilRekomendasiBeranda
    {
        $riwayat = $penggunaId === null ? [] : $this->repositoriRekomendasi->ambilRiwayatProduk($penggunaId);

        if ($riwayat === []) {
            $terlaris = $this->repositoriRekomendasi->ambilTerlaris(PenyusunRekomendasi::JUMLAH_REKOMENDASI);

            return new HasilRekomendasiBeranda($this->muatProduk($this->penyusun->susunTerlaris($terlaris)), false);
        }

        // Produk yang sudah dibeli disingkirkan, jadi fallback diminta sebanyak jumlah riwayat tambahan.
        $batas = PenyusunRekomendasi::JUMLAH_REKOMENDASI + count($riwayat);
        $daftarId = $this->penyusun->susunPersonal(
            $riwayat,
            $this->repositoriRekomendasi->ambilKeterkaitan($riwayat),
            $this->repositoriRekomendasi->ambilTerlaris($batas),
        );

        return new HasilRekomendasiBeranda($this->muatProduk($daftarId), true);
    }

    /**
     * @param list<int> $daftarId
     * @return list<Produk>
     */
    private function muatProduk(array $daftarId): array
    {
        $produk = $this->repositoriProduk->cariBerdasarkanDaftarId($daftarId);

        return array_values(array_filter(array_map(static fn (int $id): ?Produk => $produk[$id] ?? null, $daftarId)));
    }
}
