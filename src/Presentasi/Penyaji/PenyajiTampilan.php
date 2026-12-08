<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Penyaji;

use RuntimeException;

/** Merender templat PHP dan menyediakan pembantu tampilan (escape, format harga, URL aset). */
final class PenyajiTampilan
{
    /** @param array<string, mixed> $konfigurasi */
    public function __construct(
        private readonly string $folderTampilan,
        private readonly array $konfigurasi,
    ) {
    }

    /** @param array<string, mixed> $data */
    public function render(string $halaman, array $data = [], string $tataLetak = 'utama'): string
    {
        $konten = $this->muat('halaman/' . $halaman, $data);

        return $this->muat('tata_letak/' . $tataLetak, $data + ['konten' => $konten]);
    }

    public function esc(string|int|float|null $nilai): string
    {
        return htmlspecialchars((string) $nilai, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public function rupiah(int $jumlah): string
    {
        return 'Rp' . number_format($jumlah, 0, ',', '.');
    }

    public function aset(string $jalur): string
    {
        return '/public/assets/' . ltrim($jalur, '/');
    }

    public function namaToko(): string
    {
        return (string) ($this->konfigurasi['nama_toko'] ?? 'Kado Nusantara');
    }

    /** @param array<string, mixed> $data */
    public function komponen(string $nama, array $data = []): string
    {
        return $this->muat('komponen/' . $nama, $data);
    }

    /** @param array<string, mixed> $data */
    private function muat(string $relatif, array $data): string
    {
        $berkas = $this->folderTampilan . '/' . $relatif . '.php';
        if (!is_file($berkas)) {
            throw new RuntimeException('Templat tidak ditemukan: ' . $relatif);
        }

        $penyaji = $this;
        // Variabel data hanya hidup di dalam fungsi anonim ini agar tidak bocor ke lingkup lain.
        return (static function () use ($berkas, $data, $penyaji): string {
            extract($data, EXTR_SKIP);
            ob_start();
            require $berkas;

            return (string) ob_get_clean();
        })();
    }
}
