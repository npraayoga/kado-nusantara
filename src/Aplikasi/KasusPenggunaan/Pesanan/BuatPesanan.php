<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan;

use DateTimeImmutable;
use KadoNusantara\Aplikasi\Kontrak\PengelolaTransaksi;
use KadoNusantara\Aplikasi\Kontrak\PenyimpanKeranjang;
use KadoNusantara\Domain\Entitas\ItemPesanan;
use KadoNusantara\Domain\Entitas\Pembayaran;
use KadoNusantara\Domain\Entitas\Pesanan;
use KadoNusantara\Domain\Layanan\PembuatKodePesanan;
use KadoNusantara\Domain\Layanan\PembuatReferensiPembayaran;
use KadoNusantara\Domain\Nilai\StatusPembayaran;
use KadoNusantara\Domain\Nilai\StatusPesanan;
use KadoNusantara\Domain\Pengecualian\DataTidakValid;
use KadoNusantara\Domain\Pengecualian\StokTidakCukup;
use KadoNusantara\Domain\Repositori\RepositoriPesanan;
use KadoNusantara\Domain\Repositori\RepositoriProduk;

/** FR-08: seluruh pembuatan pesanan terjadi dalam satu transaksi; gagal di mana pun berarti batal total. */
final class BuatPesanan
{
    private const BATAS_PERCOBAAN_KODE = 10;

    /** @param array<string, int> $ongkosKirim nilai metode pengiriman => ongkos (BR-04) */
    public function __construct(
        private readonly PenyimpanKeranjang $penyimpanKeranjang,
        private readonly RepositoriProduk $repositoriProduk,
        private readonly RepositoriPesanan $repositoriPesanan,
        private readonly PengelolaTransaksi $transaksi,
        private readonly PembuatKodePesanan $pembuatKode,
        private readonly PembuatReferensiPembayaran $pembuatReferensi,
        private readonly array $ongkosKirim,
    ) {
    }

    public function jalankan(DataCheckout $data): Pesanan
    {
        $keranjang = $this->penyimpanKeranjang->ambil();
        if ($keranjang->apakahKosong()) {
            throw new DataTidakValid(['keranjang' => 'Keranjang Anda kosong, tidak ada yang bisa dipesan.']);
        }

        $pesanan = $this->transaksi->jalankan(fn (): Pesanan => $this->buatDalamTransaksi($data, $keranjang->keArray()));

        // Keranjang dikosongkan hanya setelah transaksi basis data berhasil.
        $keranjang->kosongkan();
        $this->penyimpanKeranjang->simpan($keranjang);

        return $pesanan;
    }

    /** @param array<int, int> $isiKeranjang id produk => jumlah */
    private function buatDalamTransaksi(DataCheckout $data, array $isiKeranjang): Pesanan
    {
        $daftarId = array_keys($isiKeranjang);
        sort($daftarId); // urutan kunci yang konsisten mencegah deadlock antar-pesanan
        $produkTerkunci = $this->repositoriProduk->kunciBaris($daftarId);

        $daftarItem = [];
        $masalah = [];
        foreach ($isiKeranjang as $produkId => $jumlah) {
            $produk = $produkTerkunci[$produkId] ?? null;
            if ($produk === null || !$produk->aktif) {
                $masalah[] = ($produk?->nama ?? 'Salah satu produk') . ' sudah tidak dijual';
                continue;
            }
            try {
                $produk->kurangiStok($jumlah); // memeriksa stok terkini yang sudah terkunci
            } catch (StokTidakCukup $galat) {
                $masalah[] = $galat->stokTersisa === 0
                    ? $produk->nama . ' (habis)'
                    : sprintf('%s (tersisa %d)', $produk->nama, $galat->stokTersisa);
                continue;
            }
            $daftarItem[] = new ItemPesanan(null, $produkId, $produk->nama, $produk->harga, $jumlah);
        }
        if ($masalah !== []) {
            throw new DataTidakValid(['keranjang' => 'Stok tidak mencukupi untuk: ' . implode('; ', $masalah) . '. Silakan ubah jumlah di keranjang.']);
        }

        foreach ($daftarItem as $item) {
            if (!$this->repositoriProduk->kurangiStok($item->produkId, $item->jumlah)) {
                throw new DataTidakValid(['keranjang' => 'Stok ' . $item->namaProduk . ' baru saja berubah. Silakan periksa keranjang Anda.']);
            }
        }

        $sekarang = new DateTimeImmutable();
        $subtotal = array_sum(array_map(static fn (ItemPesanan $i): int => $i->hitungSubtotal(), $daftarItem));
        $ongkos = $this->ongkosKirim[$data->metodePengiriman->value];

        return $this->repositoriPesanan->simpan(new Pesanan(
            null,
            $this->buatKodeUnik($sekarang),
            $data->penggunaId,
            StatusPesanan::MenungguPembayaran,
            $data->namaPenerima,
            $data->teleponPenerima,
            $data->alamatPengiriman,
            $data->metodePengiriman,
            $ongkos,
            $subtotal,
            $subtotal + $ongkos,
            $data->kartuUcapan,
            null,
            $sekarang,
            $sekarang,
            $daftarItem,
            new Pembayaran(null, $data->metodePembayaran, StatusPembayaran::Menunggu, $this->pembuatReferensi->buat($data->metodePembayaran)),
        ));
    }

    private function buatKodeUnik(DateTimeImmutable $waktu): string
    {
        for ($i = 0; $i < self::BATAS_PERCOBAAN_KODE; $i++) {
            $kode = $this->pembuatKode->buat($waktu);
            if (!$this->repositoriPesanan->kodeSudahAda($kode)) {
                return $kode;
            }
        }
        throw new \RuntimeException('Gagal membuat kode pesanan unik.');
    }
}
