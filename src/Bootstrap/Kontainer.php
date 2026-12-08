<?php

declare(strict_types=1);

namespace KadoNusantara\Bootstrap;

use KadoNusantara\Infrastruktur\BasisData\KoneksiBasisData;
use KadoNusantara\Presentasi\Pengendali\PengendaliBeranda;
use KadoNusantara\Presentasi\Pengendali\PengendaliGalat;
use KadoNusantara\Presentasi\Penyaji\PenyajiTampilan;
use RuntimeException;

/**
 * Satu-satunya tempat objek dirakit (dependency injection manual).
 * Objek dibuat malas dan dipakai ulang.
 */
final class Kontainer
{
    /** @var array<string, object> */
    private array $cache = [];

    /** @param array<string, mixed> $konfigurasi */
    public function __construct(
        private readonly string $akar,
        private readonly array $konfigurasi,
    ) {
    }

    public function pengendali(string $kelas): object
    {
        return match ($kelas) {
            PengendaliBeranda::class => new PengendaliBeranda($this->penyaji()),
            PengendaliGalat::class => $this->pengendaliGalat(),
            default => throw new RuntimeException('Pengendali belum terdaftar di Kontainer: ' . $kelas),
        };
    }

    public function pengendaliGalat(): PengendaliGalat
    {
        return $this->cache[PengendaliGalat::class] ??= new PengendaliGalat($this->penyaji());
    }

    public function penyaji(): PenyajiTampilan
    {
        return $this->cache[PenyajiTampilan::class] ??= new PenyajiTampilan(
            $this->akar . '/src/Presentasi/Tampilan',
            $this->konfigurasi,
        );
    }

    public function koneksiBasisData(): KoneksiBasisData
    {
        if (!isset($this->cache[KoneksiBasisData::class])) {
            $berkas = $this->akar . '/config/basis_data.php';
            if (!is_file($berkas)) {
                throw new RuntimeException('config/basis_data.php belum dibuat (salin dari basis_data.contoh.php).');
            }
            $this->cache[KoneksiBasisData::class] = new KoneksiBasisData(require $berkas);
        }

        return $this->cache[KoneksiBasisData::class];
    }
}
