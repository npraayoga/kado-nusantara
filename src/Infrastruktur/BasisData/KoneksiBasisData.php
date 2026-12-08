<?php

declare(strict_types=1);

namespace KadoNusantara\Infrastruktur\BasisData;

use PDO;

/** Membuka koneksi PDO sekali saja, dan baru saat benar-benar dibutuhkan. */
final class KoneksiBasisData
{
    private ?PDO $pdo = null;

    /** @param array<string, mixed> $konfigurasi */
    public function __construct(private readonly array $konfigurasi)
    {
    }

    public function ambil(): PDO
    {
        if ($this->pdo === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                $this->konfigurasi['host'],
                $this->konfigurasi['port'],
                $this->konfigurasi['nama_basis_data'],
                $this->konfigurasi['charset'],
            );
            $this->pdo = new PDO($dsn, $this->konfigurasi['pengguna'], $this->konfigurasi['kata_sandi'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }

        return $this->pdo;
    }
}
