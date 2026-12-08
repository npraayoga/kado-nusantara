<?php

declare(strict_types=1);

namespace KadoNusantara\Infrastruktur\BasisData;

use DateTimeImmutable;
use KadoNusantara\Domain\Entitas\ItemPesanan;
use KadoNusantara\Domain\Entitas\Pembayaran;
use KadoNusantara\Domain\Entitas\Pesanan;
use KadoNusantara\Domain\Nilai\HalamanPesanan;
use KadoNusantara\Domain\Nilai\MetodePembayaran;
use KadoNusantara\Domain\Nilai\MetodePengiriman;
use KadoNusantara\Domain\Nilai\StatusPembayaran;
use KadoNusantara\Domain\Nilai\StatusPesanan;
use KadoNusantara\Domain\Repositori\RepositoriPesanan;
use PDO;
use RuntimeException;

final class RepositoriPesananPdo implements RepositoriPesanan
{
    public function __construct(private readonly KoneksiBasisData $koneksi)
    {
    }

    public function simpan(Pesanan $pesanan): Pesanan
    {
        $pdo = $this->koneksi->ambil();
        $pernyataan = $pdo->prepare(
            'INSERT INTO pesanan (kode_pesanan, pengguna_id, status, nama_penerima, telepon_penerima, alamat_pengiriman,
                                  metode_pengiriman, ongkos_kirim, subtotal, total, kartu_ucapan, dibuat_pada, diperbarui_pada)
             VALUES (:kode, :pengguna, :status, :nama, :telepon, :alamat, :pengiriman, :ongkos, :subtotal, :total, :ucapan, :dibuat, :diperbarui)',
        );
        $pernyataan->execute([
            'kode' => $pesanan->kodePesanan,
            'pengguna' => $pesanan->penggunaId,
            'status' => $pesanan->status()->value,
            'nama' => $pesanan->namaPenerima,
            'telepon' => $pesanan->teleponPenerima,
            'alamat' => $pesanan->alamatPengiriman,
            'pengiriman' => $pesanan->metodePengiriman->value,
            'ongkos' => $pesanan->ongkosKirim,
            'subtotal' => $pesanan->subtotal,
            'total' => $pesanan->total,
            'ucapan' => $pesanan->kartuUcapan,
            'dibuat' => $pesanan->dibuatPada->format('Y-m-d H:i:s'),
            'diperbarui' => $pesanan->diperbaruiPada->format('Y-m-d H:i:s'),
        ]);
        $idPesanan = (int) $pdo->lastInsertId();

        $item = $pdo->prepare(
            'INSERT INTO item_pesanan (pesanan_id, produk_id, nama_produk, harga_satuan, jumlah)
             VALUES (:pesanan, :produk, :nama, :harga, :jumlah)',
        );
        foreach ($pesanan->daftarItem as $baris) {
            $item->execute([
                'pesanan' => $idPesanan,
                'produk' => $baris->produkId,
                'nama' => $baris->namaProduk,
                'harga' => $baris->hargaSatuan,
                'jumlah' => $baris->jumlah,
            ]);
        }

        if ($pesanan->pembayaran !== null) {
            $bayar = $pdo->prepare(
                'INSERT INTO pembayaran (pesanan_id, metode, status, kode_referensi)
                 VALUES (:pesanan, :metode, :status, :referensi)',
            );
            $bayar->execute([
                'pesanan' => $idPesanan,
                'metode' => $pesanan->pembayaran->metode->value,
                'status' => $pesanan->pembayaran->status()->value,
                'referensi' => $pesanan->pembayaran->kodeReferensi,
            ]);
        }

        return $this->cariBerdasarkanKode($pesanan->kodePesanan)
            ?? throw new RuntimeException('Pesanan baru gagal dibaca ulang.');
    }

    public function cariBerdasarkanKode(string $kode, bool $kunci = false): ?Pesanan
    {
        $sql = 'SELECT o.*, u.nama AS nama_pemesan FROM pesanan o JOIN pengguna u ON u.id = o.pengguna_id
                WHERE o.kode_pesanan = :kode LIMIT 1' . ($kunci ? ' FOR UPDATE' : '');
        $pernyataan = $this->koneksi->ambil()->prepare($sql);
        $pernyataan->execute(['kode' => $kode]);
        $baris = $pernyataan->fetch();
        if ($baris === false) {
            return null;
        }
        $idPesanan = (int) $baris['id'];

        return $this->petakan($baris, $this->ambilItem([$idPesanan])[$idPesanan] ?? [], $this->ambilPembayaran($idPesanan));
    }

    public function kodeSudahAda(string $kode): bool
    {
        $pernyataan = $this->koneksi->ambil()->prepare('SELECT 1 FROM pesanan WHERE kode_pesanan = :kode LIMIT 1');
        $pernyataan->execute(['kode' => $kode]);

        return $pernyataan->fetchColumn() !== false;
    }

    public function daftarBerdasarkanPengguna(int $penggunaId): array
    {
        $pernyataan = $this->koneksi->ambil()->prepare(
            'SELECT o.*, u.nama AS nama_pemesan FROM pesanan o JOIN pengguna u ON u.id = o.pengguna_id
             WHERE o.pengguna_id = :pengguna ORDER BY o.dibuat_pada DESC, o.id DESC',
        );
        $pernyataan->execute(['pengguna' => $penggunaId]);
        $barisBanyak = $pernyataan->fetchAll();
        $itemPerPesanan = $this->ambilItem(array_map(static fn (array $b): int => (int) $b['id'], $barisBanyak));

        return array_map(
            fn (array $baris): Pesanan => $this->petakan($baris, $itemPerPesanan[(int) $baris['id']] ?? [], null),
            $barisBanyak,
        );
    }

    public function ubahStatus(int $id, StatusPesanan $status): void
    {
        $pernyataan = $this->koneksi->ambil()->prepare('UPDATE pesanan SET status = :status WHERE id = :id');
        $pernyataan->execute(['status' => $status->value, 'id' => $id]);
    }

    public function cariUntukAdmin(?StatusPesanan $status, ?string $kataKunciKode, int $halaman, int $ukuranHalaman): HalamanPesanan
    {
        $kondisi = ['1 = 1'];
        $parameter = [];
        if ($status !== null) {
            $kondisi[] = 'o.status = :status';
            $parameter['status'] = $status->value;
        }
        if ($kataKunciKode !== null && $kataKunciKode !== '') {
            $kondisi[] = 'o.kode_pesanan LIKE :kode';
            $parameter['kode'] = '%' . addcslashes($kataKunciKode, '\\%_') . '%';
        }
        $where = implode(' AND ', $kondisi);
        $pdo = $this->koneksi->ambil();

        $hitung = $pdo->prepare('SELECT COUNT(*) FROM pesanan o WHERE ' . $where);
        $hitung->execute($parameter);
        $total = (int) $hitung->fetchColumn();
        $halaman = min(max(1, $halaman), max(1, (int) ceil($total / $ukuranHalaman)));

        $pernyataan = $pdo->prepare(
            'SELECT o.*, u.nama AS nama_pemesan FROM pesanan o JOIN pengguna u ON u.id = o.pengguna_id
             WHERE ' . $where . ' ORDER BY o.dibuat_pada DESC, o.id DESC LIMIT :batas OFFSET :geser',
        );
        foreach ($parameter as $nama => $nilai) {
            $pernyataan->bindValue(':' . $nama, $nilai);
        }
        $pernyataan->bindValue(':batas', $ukuranHalaman, PDO::PARAM_INT);
        $pernyataan->bindValue(':geser', ($halaman - 1) * $ukuranHalaman, PDO::PARAM_INT);
        $pernyataan->execute();
        $barisBanyak = $pernyataan->fetchAll();
        $itemPerPesanan = $this->ambilItem(array_map(static fn (array $b): int => (int) $b['id'], $barisBanyak));

        $daftar = array_map(
            fn (array $baris): Pesanan => $this->petakan($baris, $itemPerPesanan[(int) $baris['id']] ?? [], null),
            $barisBanyak,
        );

        return new HalamanPesanan($daftar, $total, $halaman, $ukuranHalaman);
    }

    public function hitungPerStatus(): array
    {
        $hasil = [];
        foreach (StatusPesanan::cases() as $status) {
            $hasil[$status->value] = 0;
        }
        foreach ($this->koneksi->ambil()->query('SELECT status, COUNT(*) AS jumlah FROM pesanan GROUP BY status')->fetchAll() as $baris) {
            $hasil[$baris['status']] = (int) $baris['jumlah'];
        }

        return $hasil;
    }

    public function totalPenjualanValid(): int
    {
        return (int) $this->koneksi->ambil()
            ->query('SELECT COALESCE(SUM(total), 0) FROM pesanan WHERE status IN (' . KuerPenjualan::daftarStatusValid() . ')')
            ->fetchColumn();
    }

    public function ubahNomorResi(int $id, ?string $nomorResi): void
    {
        $pernyataan = $this->koneksi->ambil()->prepare('UPDATE pesanan SET nomor_resi = :resi WHERE id = :id');
        $pernyataan->execute(['resi' => $nomorResi, 'id' => $id]);
    }

    /**
     * @param list<int> $daftarIdPesanan
     * @return array<int, list<ItemPesanan>>
     */
    private function ambilItem(array $daftarIdPesanan): array
    {
        if ($daftarIdPesanan === []) {
            return [];
        }
        $tandaTanya = implode(',', array_fill(0, count($daftarIdPesanan), '?'));
        $pernyataan = $this->koneksi->ambil()->prepare(
            'SELECT * FROM item_pesanan WHERE pesanan_id IN (' . $tandaTanya . ') ORDER BY id ASC',
        );
        $pernyataan->execute($daftarIdPesanan);

        $hasil = [];
        foreach ($pernyataan->fetchAll() as $baris) {
            $hasil[(int) $baris['pesanan_id']][] = new ItemPesanan(
                (int) $baris['id'],
                (int) $baris['produk_id'],
                $baris['nama_produk'],
                (int) $baris['harga_satuan'],
                (int) $baris['jumlah'],
            );
        }

        return $hasil;
    }

    private function ambilPembayaran(int $idPesanan): ?Pembayaran
    {
        $pernyataan = $this->koneksi->ambil()->prepare('SELECT * FROM pembayaran WHERE pesanan_id = :pesanan LIMIT 1');
        $pernyataan->execute(['pesanan' => $idPesanan]);
        $baris = $pernyataan->fetch();
        if ($baris === false) {
            return null;
        }

        return new Pembayaran(
            (int) $baris['id'],
            MetodePembayaran::from($baris['metode']),
            StatusPembayaran::from($baris['status']),
            $baris['kode_referensi'],
            $baris['dibayar_pada'] === null ? null : new DateTimeImmutable($baris['dibayar_pada']),
        );
    }

    /**
     * @param array<string, mixed> $baris
     * @param list<ItemPesanan> $daftarItem
     */
    private function petakan(array $baris, array $daftarItem, ?Pembayaran $pembayaran): Pesanan
    {
        return new Pesanan(
            (int) $baris['id'],
            $baris['kode_pesanan'],
            (int) $baris['pengguna_id'],
            StatusPesanan::from($baris['status']),
            $baris['nama_penerima'],
            $baris['telepon_penerima'],
            $baris['alamat_pengiriman'],
            MetodePengiriman::from($baris['metode_pengiriman']),
            (int) $baris['ongkos_kirim'],
            (int) $baris['subtotal'],
            (int) $baris['total'],
            $baris['kartu_ucapan'],
            $baris['nomor_resi'],
            new DateTimeImmutable($baris['dibuat_pada']),
            new DateTimeImmutable($baris['diperbarui_pada']),
            $daftarItem,
            $pembayaran,
            (string) ($baris['nama_pemesan'] ?? ''),
        );
    }
}
