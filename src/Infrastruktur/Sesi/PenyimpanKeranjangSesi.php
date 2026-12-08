<?php

declare(strict_types=1);

namespace KadoNusantara\Infrastruktur\Sesi;

use KadoNusantara\Aplikasi\Kontrak\PenyimpanKeranjang;
use KadoNusantara\Domain\Entitas\Keranjang;

/** Keranjang disimpan di sesi PHP (bukan basis data), sesuai PRD. */
final class PenyimpanKeranjangSesi implements PenyimpanKeranjang
{
    private const KUNCI = '_keranjang';

    public function ambil(): Keranjang
    {
        $isi = $_SESSION[self::KUNCI] ?? [];

        return new Keranjang(is_array($isi) ? $isi : []);
    }

    public function simpan(Keranjang $keranjang): void
    {
        $_SESSION[self::KUNCI] = $keranjang->keArray();
    }
}
