<?php

declare(strict_types=1);

namespace KadoNusantara\Infrastruktur\BasisData;

use KadoNusantara\Domain\Entitas\Kategori;
use KadoNusantara\Domain\Repositori\RepositoriKategori;

final class RepositoriKategoriPdo implements RepositoriKategori
{
    public function __construct(private readonly KoneksiBasisData $koneksi)
    {
    }

    public function semua(): array
    {
        $baris = $this->koneksi->ambil()->query('SELECT id, nama, slug FROM kategori ORDER BY id ASC')->fetchAll();

        return array_map(
            static fn (array $b): Kategori => new Kategori((int) $b['id'], $b['nama'], $b['slug']),
            $baris,
        );
    }
}
