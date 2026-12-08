<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Rekomendasi;

use KadoNusantara\Domain\Entitas\Produk;
use KadoNusantara\Domain\Layanan\PenyusunRekomendasi;
use KadoNusantara\Domain\Repositori\RepositoriProduk;
use KadoNusantara\Domain\Repositori\RepositoriRekomendasi;

/** FR-13: "Sering dibeli bersama" pada halaman detail produk. */
final class AmbilRekomendasiTerkait
{
    public function __construct(
        private readonly RepositoriRekomendasi $repositoriRekomendasi,
        private readonly RepositoriProduk $repositoriProduk,
        private readonly PenyusunRekomendasi $penyusun,
    ) {
    }

    /** @return list<Produk> */
    public function jalankan(Produk $produk): array
    {
        // Diminta satu lebih banyak agar tetap cukup bila produk ini sendiri ikut terambil.
        $batas = PenyusunRekomendasi::JUMLAH_REKOMENDASI + 1;
        $daftarId = $this->penyusun->susunTerkait(
            $produk->id,
            $this->repositoriRekomendasi->ambilKeterkaitan([$produk->id]),
            $this->repositoriRekomendasi->ambilTerlaris($batas, $produk->kategoriId),
            $this->repositoriRekomendasi->ambilTerlaris($batas),
        );

        return $this->muatProduk($daftarId);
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
