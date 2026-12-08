<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan;

use DateTimeImmutable;
use KadoNusantara\Aplikasi\Kontrak\PengelolaTransaksi;
use KadoNusantara\Domain\Entitas\Pesanan;
use KadoNusantara\Domain\Nilai\StatusPesanan;
use KadoNusantara\Domain\Pengecualian\PesananTidakDitemukan;
use KadoNusantara\Domain\Pengecualian\TransisiStatusTidakSah;
use KadoNusantara\Domain\Repositori\RepositoriPembayaran;
use KadoNusantara\Domain\Repositori\RepositoriPesanan;

/** FR-09 dan BR-12: simulasi pembayaran bersifat idempoten. */
final class SimulasiBayar
{
    public function __construct(
        private readonly RepositoriPesanan $repositoriPesanan,
        private readonly RepositoriPembayaran $repositoriPembayaran,
        private readonly PengelolaTransaksi $transaksi,
    ) {
    }

    public function jalankan(string $kode, int $penggunaId): Pesanan
    {
        return $this->transaksi->jalankan(function () use ($kode, $penggunaId): Pesanan {
            // Baris dikunci agar dua klik cepat tidak memproses pembayaran dua kali.
            $pesanan = $this->repositoriPesanan->cariBerdasarkanKode($kode, true);
            if ($pesanan === null || $pesanan->penggunaId !== $penggunaId || $pesanan->pembayaran === null) {
                throw new PesananTidakDitemukan();
            }
            if ($pesanan->pembayaran->apakahBerhasil()) {
                return $pesanan; // sudah dibayar: tidak ada yang berubah
            }

            $pesanan->ubahStatus(StatusPesanan::Dibayar); // menolak bila pesanan sudah dibatalkan
            $pesanan->pembayaran->tandaiBerhasil(new DateTimeImmutable());

            $this->repositoriPembayaran->simpanHasil((int) $pesanan->id, $pesanan->pembayaran);
            $this->repositoriPesanan->ubahStatus((int) $pesanan->id, $pesanan->status());

            return $pesanan;
        });
    }
}
