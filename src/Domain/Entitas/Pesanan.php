<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Entitas;

use DateTimeImmutable;
use KadoNusantara\Domain\Nilai\MetodePengiriman;
use KadoNusantara\Domain\Nilai\StatusPesanan;
use KadoNusantara\Domain\Pengecualian\TransisiStatusTidakSah;

final class Pesanan
{
    /**
     * @param list<ItemPesanan> $daftarItem
     */
    public function __construct(
        public readonly ?int $id,
        public readonly string $kodePesanan,
        public readonly int $penggunaId,
        private StatusPesanan $status,
        public readonly string $namaPenerima,
        public readonly string $teleponPenerima,
        public readonly string $alamatPengiriman,
        public readonly MetodePengiriman $metodePengiriman,
        public readonly int $ongkosKirim,
        public readonly int $subtotal,
        public readonly int $total,
        public readonly ?string $kartuUcapan,
        private ?string $nomorResi,
        public readonly DateTimeImmutable $dibuatPada,
        public readonly DateTimeImmutable $diperbaruiPada,
        public readonly array $daftarItem,
        public readonly ?Pembayaran $pembayaran,
        public readonly string $namaPemesan = '',
    ) {
    }

    public function status(): StatusPesanan
    {
        return $this->status;
    }

    public function nomorResi(): ?string
    {
        return $this->nomorResi;
    }

    /** Aturan transisi ada di StatusPesanan (BR-05); entitas hanya menegakkannya. */
    public function ubahStatus(StatusPesanan $statusBaru): void
    {
        if (!$this->status->bisaBerpindahKe($statusBaru)) {
            throw new TransisiStatusTidakSah($this->status, $statusBaru);
        }
        $this->status = $statusBaru;
    }

    public function tetapkanNomorResi(?string $nomorResi): void
    {
        $this->nomorResi = $nomorResi === null || $nomorResi === '' ? null : $nomorResi;
    }

    /** BR-06: pelanggan hanya boleh membatalkan saat menunggu pembayaran; admin hingga diproses. */
    public function bisaDibatalkan(bool $olehAdmin): bool
    {
        if ($olehAdmin) {
            return $this->status->bisaBerpindahKe(StatusPesanan::Dibatalkan);
        }

        return $this->status === StatusPesanan::MenungguPembayaran;
    }

    public function hitungTotal(): int
    {
        $subtotal = array_sum(array_map(static fn (ItemPesanan $item): int => $item->hitungSubtotal(), $this->daftarItem));

        return $subtotal + $this->ongkosKirim;
    }

    public function jumlahBarang(): int
    {
        return array_sum(array_map(static fn (ItemPesanan $item): int => $item->jumlah, $this->daftarItem));
    }
}
