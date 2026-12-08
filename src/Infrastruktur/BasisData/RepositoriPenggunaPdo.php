<?php

declare(strict_types=1);

namespace KadoNusantara\Infrastruktur\BasisData;

use DateTimeImmutable;
use KadoNusantara\Domain\Entitas\Pengguna;
use KadoNusantara\Domain\Nilai\PeranPengguna;
use KadoNusantara\Domain\Repositori\RepositoriPengguna;

final class RepositoriPenggunaPdo implements RepositoriPengguna
{
    public function __construct(private readonly KoneksiBasisData $koneksi)
    {
    }

    public function cariBerdasarkanEmail(string $email): ?Pengguna
    {
        $pernyataan = $this->koneksi->ambil()->prepare('SELECT * FROM pengguna WHERE email = :email LIMIT 1');
        $pernyataan->execute(['email' => $email]);
        $baris = $pernyataan->fetch();

        return $baris === false ? null : $this->petakan($baris);
    }

    public function cariBerdasarkanId(int $id): ?Pengguna
    {
        $pernyataan = $this->koneksi->ambil()->prepare('SELECT * FROM pengguna WHERE id = :id LIMIT 1');
        $pernyataan->execute(['id' => $id]);
        $baris = $pernyataan->fetch();

        return $baris === false ? null : $this->petakan($baris);
    }

    public function buat(string $nama, string $email, string $kataSandiHash, string $telepon, PeranPengguna $peran): Pengguna
    {
        $pdo = $this->koneksi->ambil();
        $pernyataan = $pdo->prepare(
            'INSERT INTO pengguna (nama, email, kata_sandi_hash, telepon, peran)
             VALUES (:nama, :email, :hash, :telepon, :peran)',
        );
        $pernyataan->execute([
            'nama' => $nama,
            'email' => $email,
            'hash' => $kataSandiHash,
            'telepon' => $telepon,
            'peran' => $peran->value,
        ]);

        return $this->cariBerdasarkanId((int) $pdo->lastInsertId())
            ?? throw new \RuntimeException('Pengguna baru gagal dibaca ulang.');
    }

    /** @param array<string, mixed> $baris */
    private function petakan(array $baris): Pengguna
    {
        return new Pengguna(
            (int) $baris['id'],
            $baris['nama'],
            $baris['email'],
            $baris['kata_sandi_hash'],
            $baris['telepon'],
            PeranPengguna::from($baris['peran']),
            new DateTimeImmutable($baris['dibuat_pada']),
        );
    }
}
