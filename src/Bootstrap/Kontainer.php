<?php

declare(strict_types=1);

namespace KadoNusantara\Bootstrap;

use KadoNusantara\Aplikasi\KasusPenggunaan\Autentikasi\DaftarAkun;
use KadoNusantara\Aplikasi\KasusPenggunaan\Autentikasi\KeluarAkun;
use KadoNusantara\Aplikasi\KasusPenggunaan\Autentikasi\MasukAkun;
use KadoNusantara\Aplikasi\KasusPenggunaan\Katalog\AmbilDetailProduk;
use KadoNusantara\Aplikasi\KasusPenggunaan\Katalog\CariProduk;
use KadoNusantara\Aplikasi\KasusPenggunaan\Katalog\DaftarKategori;
use KadoNusantara\Aplikasi\KasusPenggunaan\Katalog\TampilkanBeranda;
use KadoNusantara\Aplikasi\Kontrak\PenghashKataSandi;
use KadoNusantara\Aplikasi\Kontrak\PenyimpanFlash;
use KadoNusantara\Aplikasi\Kontrak\SesiPengguna;
use KadoNusantara\Aplikasi\Kontrak\TokenCsrf;
use KadoNusantara\Domain\Repositori\RepositoriKategori;
use KadoNusantara\Domain\Repositori\RepositoriPengguna;
use KadoNusantara\Domain\Repositori\RepositoriProduk;
use KadoNusantara\Infrastruktur\BasisData\KoneksiBasisData;
use KadoNusantara\Infrastruktur\BasisData\RepositoriKategoriPdo;
use KadoNusantara\Infrastruktur\BasisData\RepositoriPenggunaPdo;
use KadoNusantara\Infrastruktur\BasisData\RepositoriProdukPdo;
use KadoNusantara\Infrastruktur\Keamanan\PenghashKataSandiBawaan;
use KadoNusantara\Infrastruktur\Keamanan\TokenCsrfSesi;
use KadoNusantara\Infrastruktur\Sesi\PenyimpanFlashSesi;
use KadoNusantara\Infrastruktur\Sesi\SesiPenggunaPhp;
use KadoNusantara\Presentasi\Pengendali\PengendaliAutentikasi;
use KadoNusantara\Presentasi\Pengendali\PengendaliBeranda;
use KadoNusantara\Presentasi\Pengendali\PengendaliGalat;
use KadoNusantara\Presentasi\Pengendali\PengendaliProduk;
use KadoNusantara\Presentasi\Penjaga\Penjaga;
use KadoNusantara\Presentasi\Penjaga\PenjagaAdmin;
use KadoNusantara\Presentasi\Penjaga\PenjagaCsrf;
use KadoNusantara\Presentasi\Penjaga\PenjagaMasuk;
use KadoNusantara\Presentasi\Penjaga\PenjagaTamu;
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

    // ------------------------------------------------------------ pengendali dan penjaga

    public function pengendali(string $kelas): object
    {
        return match ($kelas) {
            PengendaliBeranda::class => new PengendaliBeranda($this->penyaji(), $this->tampilkanBeranda()),
            PengendaliProduk::class => new PengendaliProduk(
                $this->penyaji(),
                new CariProduk($this->repositoriProduk(), (int) $this->konfigurasi['ukuran_halaman']),
                new AmbilDetailProduk($this->repositoriProduk()),
                $this->pengendaliGalat(),
            ),
            PengendaliAutentikasi::class => new PengendaliAutentikasi(
                $this->penyaji(),
                $this->flash(),
                new DaftarAkun($this->repositoriPengguna(), $this->penghashKataSandi(), $this->sesi()),
                new MasukAkun($this->repositoriPengguna(), $this->sesi()),
                new KeluarAkun($this->sesi()),
            ),
            PengendaliGalat::class => $this->pengendaliGalat(),
            default => throw new RuntimeException('Pengendali belum terdaftar di Kontainer: ' . $kelas),
        };
    }

    public function penjaga(string $kelas): Penjaga
    {
        return match ($kelas) {
            PenjagaCsrf::class => new PenjagaCsrf($this->tokenCsrf(), $this->penyaji()),
            PenjagaMasuk::class => new PenjagaMasuk($this->sesi(), $this->flash()),
            PenjagaAdmin::class => new PenjagaAdmin($this->sesi(), $this->flash(), $this->penyaji()),
            PenjagaTamu::class => new PenjagaTamu($this->sesi()),
            default => throw new RuntimeException('Penjaga belum terdaftar di Kontainer: ' . $kelas),
        };
    }

    public function pengendaliGalat(): PengendaliGalat
    {
        return $this->cache[PengendaliGalat::class] ??= new PengendaliGalat($this->penyaji());
    }

    // ------------------------------------------------------------ presentasi

    public function penyaji(): PenyajiTampilan
    {
        return $this->cache[PenyajiTampilan::class] ??= new PenyajiTampilan(
            $this->akar . '/src/Presentasi/Tampilan',
            $this->akar . '/public',
            $this->konfigurasi,
            $this->sesi(),
            $this->tokenCsrf(),
            $this->flash(),
            new DaftarKategori($this->repositoriKategori()),
        );
    }

    private function tampilkanBeranda(): TampilkanBeranda
    {
        return new TampilkanBeranda($this->repositoriKategori(), $this->repositoriProduk());
    }

    // ------------------------------------------------------------ infrastruktur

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

    private function repositoriProduk(): RepositoriProduk
    {
        return $this->cache[RepositoriProduk::class] ??= new RepositoriProdukPdo($this->koneksiBasisData());
    }

    private function repositoriKategori(): RepositoriKategori
    {
        return $this->cache[RepositoriKategori::class] ??= new RepositoriKategoriPdo($this->koneksiBasisData());
    }

    private function repositoriPengguna(): RepositoriPengguna
    {
        return $this->cache[RepositoriPengguna::class] ??= new RepositoriPenggunaPdo($this->koneksiBasisData());
    }

    private function sesi(): SesiPengguna
    {
        return $this->cache[SesiPengguna::class] ??= new SesiPenggunaPhp();
    }

    private function tokenCsrf(): TokenCsrf
    {
        return $this->cache[TokenCsrf::class] ??= new TokenCsrfSesi();
    }

    private function flash(): PenyimpanFlash
    {
        return $this->cache[PenyimpanFlash::class] ??= new PenyimpanFlashSesi();
    }

    private function penghashKataSandi(): PenghashKataSandi
    {
        return $this->cache[PenghashKataSandi::class] ??= new PenghashKataSandiBawaan();
    }
}
