<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Admin;

use DateTimeImmutable;
use KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan\BatalkanPesanan;
use KadoNusantara\Aplikasi\Kontrak\PengelolaTransaksi;
use KadoNusantara\Domain\Entitas\Pesanan;
use KadoNusantara\Domain\Nilai\StatusPesanan;
use KadoNusantara\Domain\Pengecualian\PesananTidakDitemukan;
use KadoNusantara\Domain\Repositori\RepositoriPembayaran;
use KadoNusantara\Domain\Repositori\RepositoriPesanan;

/** FR-19: admin memproses pesanan sesuai tabel transisi (BR-05); lompatan status ditolak entitas. */
final class UbahStatusPesanan
{
    public function __construct(
        private readonly RepositoriPesanan $repositoriPesanan,
        private readonly RepositoriPembayaran $repositoriPembayaran,
        private readonly BatalkanPesanan $batalkanPesanan,
        private readonly PengelolaTransaksi $transaksi,
    ) {
    }

    public function jalankan(string $kode, StatusPesanan $statusBaru, ?string $nomorResi, int $adminId): Pesanan
    {
        // Pembatalan punya efek tambahan (stok kembali), jadi memakai kasus penggunaan yang sama dengan pelanggan.
        if ($statusBaru === StatusPesanan::Dibatalkan) {
            return $this->batalkanPesanan->jalankan($kode, $adminId, true);
        }

        return $this->transaksi->jalankan(function () use ($kode, $statusBaru, $nomorResi): Pesanan {
            $pesanan = $this->repositoriPesanan->cariBerdasarkanKode($kode, true) ?? throw new PesananTidakDitemukan();
            $pesanan->ubahStatus($statusBaru); // melempar TransisiStatusTidakSah bila tidak sah

            if ($statusBaru === StatusPesanan::Dibayar && $pesanan->pembayaran !== null && !$pesanan->pembayaran->apakahBerhasil()) {
                // Admin mengonfirmasi pembayaran: catatan pembayaran harus ikut konsisten.
                $pesanan->pembayaran->tandaiBerhasil(new DateTimeImmutable());
                $this->repositoriPembayaran->simpanHasil((int) $pesanan->id, $pesanan->pembayaran);
            }
            if ($statusBaru === StatusPesanan::Dikirim) {
                $pesanan->tetapkanNomorResi($nomorResi);
                $this->repositoriPesanan->ubahNomorResi((int) $pesanan->id, $pesanan->nomorResi());
            }
            $this->repositoriPesanan->ubahStatus((int) $pesanan->id, $statusBaru);

            return $pesanan;
        });
    }
}
