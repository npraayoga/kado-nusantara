<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan;

use KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang\LihatKeranjang;
use KadoNusantara\Domain\Pengecualian\DataTidakValid;
use KadoNusantara\Domain\Repositori\RepositoriPengguna;

final class SiapkanCheckout
{
    /** @param array<string, int> $ongkosKirim */
    public function __construct(
        private readonly LihatKeranjang $lihatKeranjang,
        private readonly RepositoriPengguna $repositoriPengguna,
        private readonly array $ongkosKirim,
    ) {
    }

    public function jalankan(int $penggunaId): DataFormulirCheckout
    {
        $ringkasan = $this->lihatKeranjang->jalankan();
        if ($ringkasan->apakahKosong()) {
            throw new DataTidakValid(['keranjang' => 'Keranjang Anda masih kosong. Pilih produk dulu sebelum checkout.']);
        }
        $pengguna = $this->repositoriPengguna->cariBerdasarkanId($penggunaId)
            ?? throw new DataTidakValid(['keranjang' => 'Akun tidak ditemukan.']);

        return new DataFormulirCheckout($ringkasan, $pengguna, $this->ongkosKirim);
    }
}
