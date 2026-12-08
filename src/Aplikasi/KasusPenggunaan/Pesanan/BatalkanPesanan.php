<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan;

use KadoNusantara\Aplikasi\Kontrak\PengelolaTransaksi;
use KadoNusantara\Domain\Entitas\Pesanan;
use KadoNusantara\Domain\Nilai\StatusPesanan;
use KadoNusantara\Domain\Pengecualian\PesananTidakDitemukan;
use KadoNusantara\Domain\Pengecualian\TransisiStatusTidakSah;
use KadoNusantara\Domain\Repositori\RepositoriPesanan;
use KadoNusantara\Domain\Repositori\RepositoriProduk;

/** BR-01 dan BR-06: pembatalan mengembalikan stok dan dilakukan dalam satu transaksi. */
final class BatalkanPesanan
{
    public function __construct(
        private readonly RepositoriPesanan $repositoriPesanan,
        private readonly RepositoriProduk $repositoriProduk,
        private readonly PengelolaTransaksi $transaksi,
    ) {
    }

    public function jalankan(string $kode, int $penggunaId, bool $sebagaiAdmin = false): Pesanan
    {
        return $this->transaksi->jalankan(function () use ($kode, $penggunaId, $sebagaiAdmin): Pesanan {
            $pesanan = $this->repositoriPesanan->cariBerdasarkanKode($kode, true);
            if ($pesanan === null || (!$sebagaiAdmin && $pesanan->penggunaId !== $penggunaId)) {
                throw new PesananTidakDitemukan();
            }
            if (!$pesanan->bisaDibatalkan($sebagaiAdmin)) {
                throw new TransisiStatusTidakSah($pesanan->status(), StatusPesanan::Dibatalkan);
            }

            $pesanan->ubahStatus(StatusPesanan::Dibatalkan);
            foreach ($pesanan->daftarItem as $item) {
                $this->repositoriProduk->tambahStok($item->produkId, $item->jumlah);
            }
            $this->repositoriPesanan->ubahStatus((int) $pesanan->id, StatusPesanan::Dibatalkan);

            return $pesanan;
        });
    }
}
