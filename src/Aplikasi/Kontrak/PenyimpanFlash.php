<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\Kontrak;

/** Data yang hanya hidup sampai permintaan berikutnya (pesan, isian formulir lama, galat). */
interface PenyimpanFlash
{
    public function tambahPesan(string $jenis, string $teks): void;

    /** @return list<array{jenis: string, teks: string}> */
    public function ambilPesan(): array;

    /**
     * @param array<string, string> $nilai
     * @param array<string, string> $galat
     */
    public function simpanFormulir(array $nilai, array $galat): void;

    /** @return array{nilai: array<string, string>, galat: array<string, string>} */
    public function ambilFormulir(): array;
}
