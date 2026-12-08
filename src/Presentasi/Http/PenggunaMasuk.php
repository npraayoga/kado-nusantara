<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Http;

use KadoNusantara\Aplikasi\Kontrak\SesiPengguna;
use RuntimeException;

/** Akses ringkas ke pengguna yang sedang login untuk pengendali di balik PenjagaMasuk. */
final class PenggunaMasuk
{
    public function __construct(private readonly SesiPengguna $sesi)
    {
    }

    public function id(): int
    {
        return $this->sesi->identitas()?->id ?? throw new RuntimeException('Pengguna belum login.');
    }

    /** Id pengguna bila sudah login, null untuk pengunjung (dipakai halaman publik seperti beranda). */
    public function idAtauNull(): ?int
    {
        return $this->sesi->identitas()?->id;
    }

    public function apakahAdmin(): bool
    {
        return $this->sesi->identitas()?->apakahAdmin() ?? false;
    }
}
