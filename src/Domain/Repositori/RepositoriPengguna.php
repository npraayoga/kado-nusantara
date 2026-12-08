<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Repositori;

use KadoNusantara\Domain\Entitas\Pengguna;
use KadoNusantara\Domain\Nilai\PeranPengguna;

interface RepositoriPengguna
{
    public function cariBerdasarkanEmail(string $email): ?Pengguna;

    public function cariBerdasarkanId(int $id): ?Pengguna;

    public function buat(string $nama, string $email, string $kataSandiHash, string $telepon, PeranPengguna $peran): Pengguna;
}
