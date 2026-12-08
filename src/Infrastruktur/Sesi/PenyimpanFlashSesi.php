<?php

declare(strict_types=1);

namespace KadoNusantara\Infrastruktur\Sesi;

use KadoNusantara\Aplikasi\Kontrak\PenyimpanFlash;

final class PenyimpanFlashSesi implements PenyimpanFlash
{
    private const KUNCI_PESAN = '_flash_pesan';
    private const KUNCI_FORMULIR = '_flash_formulir';

    public function tambahPesan(string $jenis, string $teks): void
    {
        $_SESSION[self::KUNCI_PESAN][] = ['jenis' => $jenis, 'teks' => $teks];
    }

    public function ambilPesan(): array
    {
        $pesan = $_SESSION[self::KUNCI_PESAN] ?? [];
        unset($_SESSION[self::KUNCI_PESAN]);

        return is_array($pesan) ? $pesan : [];
    }

    public function simpanFormulir(array $nilai, array $galat): void
    {
        $_SESSION[self::KUNCI_FORMULIR] = ['nilai' => $nilai, 'galat' => $galat];
    }

    public function ambilFormulir(): array
    {
        $data = $_SESSION[self::KUNCI_FORMULIR] ?? ['nilai' => [], 'galat' => []];
        unset($_SESSION[self::KUNCI_FORMULIR]);

        return $data;
    }
}
