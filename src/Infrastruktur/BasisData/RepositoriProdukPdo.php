<?php

declare(strict_types=1);

namespace KadoNusantara\Infrastruktur\BasisData;

use DateTimeImmutable;
use KadoNusantara\Domain\Entitas\Produk;
use KadoNusantara\Domain\Nilai\DataProduk;
use KadoNusantara\Domain\Nilai\FilterAdminProduk;
use KadoNusantara\Domain\Nilai\FilterProduk;
use KadoNusantara\Domain\Nilai\HalamanProduk;
use KadoNusantara\Domain\Nilai\UrutanProduk;
use KadoNusantara\Domain\Repositori\RepositoriProduk;
use PDO;

final class RepositoriProdukPdo implements RepositoriProduk
{
    /** Jumlah produk teratas yang diberi lencana "Terlaris". */
    private const JUMLAH_LENCANA_TERLARIS = 4;

    private const KOLOM_DASAR = 'p.*, k.nama AS kategori_nama, k.slug AS kategori_slug';

    /** @var list<int>|null */
    private ?array $idTerlaris = null;

    public function __construct(private readonly KoneksiBasisData $koneksi)
    {
    }

    public function cari(FilterProduk $filter, int $halaman, int $ukuranHalaman): HalamanProduk
    {
        [$kondisi, $parameter] = $this->susunKondisi($filter);
        $pdo = $this->koneksi->ambil();

        $hitung = $pdo->prepare('SELECT COUNT(*) FROM produk p JOIN kategori k ON k.id = p.kategori_id WHERE ' . $kondisi);
        $hitung->execute($parameter);
        $total = (int) $hitung->fetchColumn();

        $totalHalaman = max(1, (int) ceil($total / $ukuranHalaman));
        $halaman = min(max(1, $halaman), $totalHalaman);

        $sql = 'SELECT ' . self::KOLOM_DASAR . ', COALESCE(t.terjual, 0) AS total_terjual
                FROM produk p
                JOIN kategori k ON k.id = p.kategori_id
                LEFT JOIN (' . KuerPenjualan::subkuerTerjual() . ') t ON t.produk_id = p.id
                WHERE ' . $kondisi . '
                ORDER BY ' . $this->urutanSql($filter->urutan) . '
                LIMIT :batas OFFSET :geser';
        $pernyataan = $pdo->prepare($sql);
        foreach ($parameter as $nama => $nilai) {
            $pernyataan->bindValue(':' . $nama, $nilai, is_int($nilai) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $pernyataan->bindValue(':batas', $ukuranHalaman, PDO::PARAM_INT);
        $pernyataan->bindValue(':geser', ($halaman - 1) * $ukuranHalaman, PDO::PARAM_INT);
        $pernyataan->execute();

        return new HalamanProduk($this->petakanBanyak($pernyataan->fetchAll()), $total, $halaman, $ukuranHalaman);
    }

    public function cariAktifBerdasarkanSlug(string $slug): ?Produk
    {
        $pernyataan = $this->koneksi->ambil()->prepare(
            'SELECT ' . self::KOLOM_DASAR . ' FROM produk p JOIN kategori k ON k.id = p.kategori_id
             WHERE p.slug = :slug AND p.aktif = 1 LIMIT 1',
        );
        $pernyataan->execute(['slug' => $slug]);
        $baris = $pernyataan->fetch();

        return $baris === false ? null : $this->petakan($baris);
    }

    public function terbaru(int $jumlah): array
    {
        $pernyataan = $this->koneksi->ambil()->prepare(
            'SELECT ' . self::KOLOM_DASAR . ' FROM produk p JOIN kategori k ON k.id = p.kategori_id
             WHERE p.aktif = 1 ORDER BY p.dibuat_pada DESC, p.id DESC LIMIT :batas',
        );
        $pernyataan->bindValue(':batas', $jumlah, PDO::PARAM_INT);
        $pernyataan->execute();

        return $this->petakanBanyak($pernyataan->fetchAll());
    }

    public function cariBerdasarkanDaftarId(array $daftarId): array
    {
        if ($daftarId === []) {
            return [];
        }
        $pernyataan = $this->koneksi->ambil()->prepare(
            'SELECT ' . self::KOLOM_DASAR . ' FROM produk p JOIN kategori k ON k.id = p.kategori_id
             WHERE p.id IN (' . $this->tandaTanya($daftarId) . ')',
        );
        $pernyataan->execute(array_values($daftarId));

        return $this->petakanBerKunci($pernyataan->fetchAll());
    }

    public function kunciBaris(array $daftarId): array
    {
        if ($daftarId === []) {
            return [];
        }
        // Tanpa JOIN agar hanya baris produk yang terkunci, bukan baris kategori.
        $pernyataan = $this->koneksi->ambil()->prepare(
            "SELECT p.*, '' AS kategori_nama, '' AS kategori_slug FROM produk p
             WHERE p.id IN (" . $this->tandaTanya($daftarId) . ') ORDER BY p.id ASC FOR UPDATE',
        );
        $pernyataan->execute(array_values($daftarId));

        return $this->petakanBerKunci($pernyataan->fetchAll());
    }

    public function kurangiStok(int $id, int $jumlah): bool
    {
        // Syarat stok >= jumlah ada di klausa WHERE agar stok tidak pernah negatif walau ada balapan.
        $pernyataan = $this->koneksi->ambil()->prepare(
            'UPDATE produk SET stok = stok - :jumlah WHERE id = :id AND stok >= :minimal',
        );
        $pernyataan->execute(['jumlah' => $jumlah, 'id' => $id, 'minimal' => $jumlah]);

        return $pernyataan->rowCount() === 1;
    }

    public function tambahStok(int $id, int $jumlah): void
    {
        $pernyataan = $this->koneksi->ambil()->prepare('UPDATE produk SET stok = stok + :jumlah WHERE id = :id');
        $pernyataan->execute(['jumlah' => $jumlah, 'id' => $id]);
    }

    /** @param list<int> $daftar */
    private function tandaTanya(array $daftar): string
    {
        return implode(',', array_fill(0, count($daftar), '?'));
    }

    /**
     * @param list<array<string, mixed>> $barisBanyak
     * @return array<int, Produk>
     */
    private function petakanBerKunci(array $barisBanyak): array
    {
        $hasil = [];
        foreach ($barisBanyak as $baris) {
            $produk = $this->petakan($baris);
            $hasil[$produk->id] = $produk;
        }

        return $hasil;
    }

    public function cariBerdasarkanId(int $id): ?Produk
    {
        $pernyataan = $this->koneksi->ambil()->prepare(
            'SELECT ' . self::KOLOM_DASAR . ' FROM produk p JOIN kategori k ON k.id = p.kategori_id WHERE p.id = :id LIMIT 1',
        );
        $pernyataan->execute(['id' => $id]);
        $baris = $pernyataan->fetch();

        return $baris === false ? null : $this->petakan($baris);
    }

    public function cariUntukAdmin(FilterAdminProduk $filter, int $halaman, int $ukuranHalaman): HalamanProduk
    {
        $kondisi = ['1 = 1'];
        $parameter = [];
        if ($filter->kataKunci !== null && $filter->kataKunci !== '') {
            $kondisi[] = 'p.nama LIKE :kata';
            $parameter['kata'] = '%' . addcslashes($filter->kataKunci, '\\%_') . '%';
        }
        if ($filter->kategoriId !== null) {
            $kondisi[] = 'p.kategori_id = :kategori';
            $parameter['kategori'] = $filter->kategoriId;
        }
        if ($filter->status === 'aktif' || $filter->status === 'nonaktif') {
            $kondisi[] = 'p.aktif = ' . ($filter->status === 'aktif' ? '1' : '0');
        }
        $where = implode(' AND ', $kondisi);
        $pdo = $this->koneksi->ambil();

        $hitung = $pdo->prepare('SELECT COUNT(*) FROM produk p WHERE ' . $where);
        $hitung->execute($parameter);
        $total = (int) $hitung->fetchColumn();
        $halaman = min(max(1, $halaman), max(1, (int) ceil($total / $ukuranHalaman)));

        $pernyataan = $pdo->prepare(
            'SELECT ' . self::KOLOM_DASAR . ' FROM produk p JOIN kategori k ON k.id = p.kategori_id
             WHERE ' . $where . ' ORDER BY p.nama ASC, p.id ASC LIMIT :batas OFFSET :geser',
        );
        foreach ($parameter as $nama => $nilai) {
            $pernyataan->bindValue(':' . $nama, $nilai, is_int($nilai) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $pernyataan->bindValue(':batas', $ukuranHalaman, PDO::PARAM_INT);
        $pernyataan->bindValue(':geser', ($halaman - 1) * $ukuranHalaman, PDO::PARAM_INT);
        $pernyataan->execute();

        return new HalamanProduk($this->petakanBanyak($pernyataan->fetchAll()), $total, $halaman, $ukuranHalaman);
    }

    public function daftarStokMenipis(int $batas): array
    {
        $pernyataan = $this->koneksi->ambil()->prepare(
            'SELECT ' . self::KOLOM_DASAR . ' FROM produk p JOIN kategori k ON k.id = p.kategori_id
             WHERE p.aktif = 1 AND p.stok <= :batas ORDER BY p.stok ASC, p.nama ASC',
        );
        $pernyataan->bindValue(':batas', $batas, PDO::PARAM_INT);
        $pernyataan->execute();

        return $this->petakanBanyak($pernyataan->fetchAll());
    }

    public function slugSudahAda(string $slug, ?int $kecualiId = null): bool
    {
        $pernyataan = $this->koneksi->ambil()->prepare('SELECT 1 FROM produk WHERE slug = :slug AND id <> :kecuali LIMIT 1');
        $pernyataan->execute(['slug' => $slug, 'kecuali' => $kecualiId ?? 0]);

        return $pernyataan->fetchColumn() !== false;
    }

    public function buat(DataProduk $data, string $slug): Produk
    {
        $pdo = $this->koneksi->ambil();
        $pernyataan = $pdo->prepare(
            'INSERT INTO produk (kategori_id, nama, slug, deskripsi, harga, stok, gambar, aktif)
             VALUES (:kategori, :nama, :slug, :deskripsi, :harga, :stok, :gambar, 1)',
        );
        $pernyataan->execute([
            'kategori' => $data->kategoriId,
            'nama' => $data->nama,
            'slug' => $slug,
            'deskripsi' => $data->deskripsi,
            'harga' => $data->harga,
            'stok' => $data->stok,
            'gambar' => $data->gambar,
        ]);

        return $this->cariBerdasarkanId((int) $pdo->lastInsertId())
            ?? throw new \RuntimeException('Produk baru gagal dibaca ulang.');
    }

    public function perbarui(int $id, DataProduk $data): void
    {
        $pernyataan = $this->koneksi->ambil()->prepare(
            'UPDATE produk SET kategori_id = :kategori, nama = :nama, deskripsi = :deskripsi,
                               harga = :harga, stok = :stok, gambar = :gambar WHERE id = :id',
        );
        $pernyataan->execute([
            'kategori' => $data->kategoriId,
            'nama' => $data->nama,
            'deskripsi' => $data->deskripsi,
            'harga' => $data->harga,
            'stok' => $data->stok,
            'gambar' => $data->gambar,
            'id' => $id,
        ]);
    }

    public function ubahStatusAktif(int $id, bool $aktif): void
    {
        $pernyataan = $this->koneksi->ambil()->prepare('UPDATE produk SET aktif = :aktif WHERE id = :id');
        $pernyataan->execute(['aktif' => $aktif ? 1 : 0, 'id' => $id]);
    }

    public function ubahStok(int $id, int $stok): void
    {
        $pernyataan = $this->koneksi->ambil()->prepare('UPDATE produk SET stok = :stok WHERE id = :id');
        $pernyataan->execute(['stok' => $stok, 'id' => $id]);
    }

    /** @return array{0: string, 1: array<string, string|int>} */
    private function susunKondisi(FilterProduk $filter): array
    {
        $kondisi = ['p.aktif = 1'];
        $parameter = [];

        if ($filter->kataKunci !== null && $filter->kataKunci !== '') {
            // Karakter khusus LIKE di-escape agar "50%" dicari sebagai teks biasa.
            $pola = '%' . addcslashes($filter->kataKunci, '\\%_') . '%';
            $kondisi[] = '(p.nama LIKE :kata_nama OR p.deskripsi LIKE :kata_deskripsi)';
            $parameter['kata_nama'] = $pola;
            $parameter['kata_deskripsi'] = $pola;
        }
        if ($filter->slugKategori !== null && $filter->slugKategori !== '') {
            $kondisi[] = 'k.slug = :slug_kategori';
            $parameter['slug_kategori'] = $filter->slugKategori;
        }
        if ($filter->hargaMin !== null) {
            $kondisi[] = 'p.harga >= :harga_min';
            $parameter['harga_min'] = $filter->hargaMin;
        }
        if ($filter->hargaMaks !== null) {
            $kondisi[] = 'p.harga <= :harga_maks';
            $parameter['harga_maks'] = $filter->hargaMaks;
        }

        return [implode(' AND ', $kondisi), $parameter];
    }

    private function urutanSql(UrutanProduk $urutan): string
    {
        return match ($urutan) {
            UrutanProduk::Terbaru => 'p.dibuat_pada DESC, p.id DESC',
            UrutanProduk::HargaTerendah => 'p.harga ASC, p.id ASC',
            UrutanProduk::HargaTertinggi => 'p.harga DESC, p.id ASC',
            UrutanProduk::Terlaris => 'total_terjual DESC, p.id ASC',
        };
    }

    /** @return list<int> */
    private function ambilIdTerlaris(): array
    {
        if ($this->idTerlaris === null) {
            $pernyataan = $this->koneksi->ambil()->prepare(
                'SELECT ip.produk_id FROM item_pesanan ip
                 JOIN pesanan o ON o.id = ip.pesanan_id
                 WHERE o.status IN (' . KuerPenjualan::daftarStatusValid() . ')
                 GROUP BY ip.produk_id
                 ORDER BY SUM(ip.jumlah) DESC, ip.produk_id ASC
                 LIMIT :batas',
            );
            $pernyataan->bindValue(':batas', self::JUMLAH_LENCANA_TERLARIS, PDO::PARAM_INT);
            $pernyataan->execute();
            $this->idTerlaris = array_map('intval', $pernyataan->fetchAll(PDO::FETCH_COLUMN));
        }

        return $this->idTerlaris;
    }

    /**
     * @param list<array<string, mixed>> $barisBanyak
     * @return list<Produk>
     */
    private function petakanBanyak(array $barisBanyak): array
    {
        return array_map(fn (array $baris): Produk => $this->petakan($baris), $barisBanyak);
    }

    /** @param array<string, mixed> $baris */
    private function petakan(array $baris): Produk
    {
        return new Produk(
            (int) $baris['id'],
            (int) $baris['kategori_id'],
            $baris['kategori_nama'],
            $baris['kategori_slug'],
            $baris['nama'],
            $baris['slug'],
            $baris['deskripsi'],
            (int) $baris['harga'],
            (int) $baris['stok'],
            $baris['gambar'],
            (bool) $baris['aktif'],
            new DateTimeImmutable($baris['dibuat_pada']),
            in_array((int) $baris['id'], $this->ambilIdTerlaris(), true),
        );
    }
}
