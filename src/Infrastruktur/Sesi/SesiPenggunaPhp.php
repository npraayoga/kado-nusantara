<?php

declare(strict_types=1);

namespace KadoNusantara\Infrastruktur\Sesi;

use KadoNusantara\Aplikasi\Kontrak\IdentitasSesi;
use KadoNusantara\Aplikasi\Kontrak\SesiPengguna;
use KadoNusantara\Domain\Entitas\Pengguna;
use KadoNusantara\Domain\Nilai\PeranPengguna;

final class SesiPenggunaPhp implements SesiPengguna
{
    private const KUNCI = '_pengguna';

    public function masukkan(Pengguna $pengguna): void
    {
        // Ganti id sesi setelah login untuk mencegah session fixation.
        session_regenerate_id(true);
        $_SESSION[self::KUNCI] = [
            'id' => $pengguna->id,
            'nama' => $pengguna->nama,
            'peran' => $pengguna->peran->value,
        ];
    }

    public function keluar(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    public function identitas(): ?IdentitasSesi
    {
        $data = $_SESSION[self::KUNCI] ?? null;
        if (!is_array($data)) {
            return null;
        }

        return new IdentitasSesi((int) $data['id'], (string) $data['nama'], PeranPengguna::from($data['peran']));
    }
}
