<?php

declare(strict_types=1);

namespace KadoNusantara\Bootstrap;

use KadoNusantara\Aplikasi\KasusPenggunaan\Admin\AmbilProdukAdmin;
use KadoNusantara\Aplikasi\KasusPenggunaan\Admin\DaftarPesananAdmin;
use KadoNusantara\Aplikasi\KasusPenggunaan\Admin\DaftarProdukAdmin;
use KadoNusantara\Aplikasi\KasusPenggunaan\Admin\RingkasanDashboard;
use KadoNusantara\Aplikasi\KasusPenggunaan\Admin\SimpanProduk;
use KadoNusantara\Aplikasi\KasusPenggunaan\Admin\UbahStatusPesanan;
use KadoNusantara\Aplikasi\KasusPenggunaan\Admin\UbahStatusProduk;
use KadoNusantara\Aplikasi\KasusPenggunaan\Admin\UbahStokProduk;
use KadoNusantara\Aplikasi\KasusPenggunaan\Autentikasi\DaftarAkun;
use KadoNusantara\Aplikasi\KasusPenggunaan\Autentikasi\KeluarAkun;
use KadoNusantara\Aplikasi\KasusPenggunaan\Autentikasi\MasukAkun;
use KadoNusantara\Aplikasi\KasusPenggunaan\Katalog\AmbilDetailProduk;
use KadoNusantara\Aplikasi\KasusPenggunaan\Katalog\CariProduk;
use KadoNusantara\Aplikasi\KasusPenggunaan\Katalog\DaftarKategori;
use KadoNusantara\Aplikasi\KasusPenggunaan\Katalog\TampilkanBeranda;
use KadoNusantara\Aplikasi\KasusPenggunaan\Rekomendasi\AmbilRekomendasiBeranda;
use KadoNusantara\Aplikasi\KasusPenggunaan\Rekomendasi\AmbilRekomendasiTerkait;
use KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang\HapusDariKeranjang;
use KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang\KosongkanKeranjang;
use KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang\LihatKeranjang;
use KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang\TambahKeKeranjang;
use KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang\UbahJumlahKeranjang;
use KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan\AmbilDetailPesanan;
use KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan\BatalkanPesanan;
use KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan\BuatPesanan;
use KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan\DaftarPesananPelanggan;
use KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan\SiapkanCheckout;
use KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan\SimulasiBayar;
use KadoNusantara\Aplikasi\Kontrak\PengelolaTransaksi;
use KadoNusantara\Aplikasi\Kontrak\PenyimpanKeranjang;
use KadoNusantara\Aplikasi\Kontrak\PenghashKataSandi;
use KadoNusantara\Aplikasi\Kontrak\PenyimpanBerkas;
use KadoNusantara\Aplikasi\Kontrak\PenyimpanFlash;
use KadoNusantara\Aplikasi\Kontrak\SesiPengguna;
use KadoNusantara\Aplikasi\Kontrak\TokenCsrf;
use KadoNusantara\Domain\Layanan\PembuatKodePesanan;
use KadoNusantara\Domain\Layanan\PembuatSlug;
use KadoNusantara\Domain\Layanan\PembuatReferensiPembayaran;
use KadoNusantara\Domain\Layanan\PenyusunRekomendasi;
use KadoNusantara\Domain\Repositori\RepositoriKategori;
use KadoNusantara\Domain\Repositori\RepositoriPembayaran;
use KadoNusantara\Domain\Repositori\RepositoriPesanan;
use KadoNusantara\Domain\Repositori\RepositoriRekomendasi;
use KadoNusantara\Domain\Repositori\RepositoriPengguna;
use KadoNusantara\Domain\Repositori\RepositoriProduk;
use KadoNusantara\Infrastruktur\BasisData\KoneksiBasisData;
use KadoNusantara\Infrastruktur\BasisData\PengelolaTransaksiPdo;
use KadoNusantara\Infrastruktur\BasisData\RepositoriKategoriPdo;
use KadoNusantara\Infrastruktur\BasisData\RepositoriPembayaranPdo;
use KadoNusantara\Infrastruktur\BasisData\RepositoriPesananPdo;
use KadoNusantara\Infrastruktur\BasisData\RepositoriRekomendasiPdo;
use KadoNusantara\Infrastruktur\BasisData\RepositoriPenggunaPdo;
use KadoNusantara\Infrastruktur\BasisData\RepositoriProdukPdo;
use KadoNusantara\Infrastruktur\Berkas\PenyimpanBerkasLokal;
use KadoNusantara\Infrastruktur\Keamanan\PenghashKataSandiBawaan;
use KadoNusantara\Infrastruktur\Keamanan\TokenCsrfSesi;
use KadoNusantara\Infrastruktur\Sesi\PenyimpanFlashSesi;
use KadoNusantara\Infrastruktur\Sesi\PenyimpanKeranjangSesi;
use KadoNusantara\Infrastruktur\Sesi\SesiPenggunaPhp;
use KadoNusantara\Presentasi\Http\PenggunaMasuk;
use KadoNusantara\Presentasi\Pengendali\Admin\PengendaliDashboard;
use KadoNusantara\Presentasi\Pengendali\Admin\PengendaliPesananAdmin;
use KadoNusantara\Presentasi\Pengendali\Admin\PengendaliProdukAdmin;
use KadoNusantara\Presentasi\Pengendali\PengendaliAutentikasi;
use KadoNusantara\Presentasi\Pengendali\PengendaliBeranda;
use KadoNusantara\Presentasi\Pengendali\PengendaliCheckout;
use KadoNusantara\Presentasi\Pengendali\PengendaliGalat;
use KadoNusantara\Presentasi\Pengendali\PengendaliKeranjang;
use KadoNusantara\Presentasi\Pengendali\PengendaliPembayaran;
use KadoNusantara\Presentasi\Pengendali\PengendaliPesanan;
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
            PengendaliBeranda::class => new PengendaliBeranda(
                $this->penyaji(),
                $this->tampilkanBeranda(),
                new AmbilRekomendasiBeranda($this->repositoriRekomendasi(), $this->repositoriProduk(), new PenyusunRekomendasi()),
                $this->penggunaMasuk(),
            ),
            PengendaliProduk::class => new PengendaliProduk(
                $this->penyaji(),
                new CariProduk($this->repositoriProduk(), (int) $this->konfigurasi['ukuran_halaman']),
                new AmbilDetailProduk($this->repositoriProduk()),
                new AmbilRekomendasiTerkait($this->repositoriRekomendasi(), $this->repositoriProduk(), new PenyusunRekomendasi()),
                $this->pengendaliGalat(),
            ),
            PengendaliAutentikasi::class => new PengendaliAutentikasi(
                $this->penyaji(),
                $this->flash(),
                new DaftarAkun($this->repositoriPengguna(), $this->penghashKataSandi(), $this->sesi()),
                new MasukAkun($this->repositoriPengguna(), $this->sesi()),
                new KeluarAkun($this->sesi()),
            ),
            PengendaliKeranjang::class => new PengendaliKeranjang(
                $this->penyaji(),
                $this->flash(),
                $this->lihatKeranjang(),
                new TambahKeKeranjang($this->penyimpanKeranjang(), $this->repositoriProduk()),
                new UbahJumlahKeranjang($this->penyimpanKeranjang(), $this->repositoriProduk()),
                new HapusDariKeranjang($this->penyimpanKeranjang()),
                new KosongkanKeranjang($this->penyimpanKeranjang()),
            ),
            PengendaliCheckout::class => new PengendaliCheckout(
                $this->penyaji(),
                $this->flash(),
                $this->penggunaMasuk(),
                new SiapkanCheckout($this->lihatKeranjang(), $this->repositoriPengguna(), $this->ongkosKirim()),
                $this->buatPesanan(),
            ),
            PengendaliPembayaran::class => new PengendaliPembayaran(
                $this->penyaji(),
                $this->flash(),
                $this->penggunaMasuk(),
                new AmbilDetailPesanan($this->repositoriPesanan()),
                new SimulasiBayar($this->repositoriPesanan(), $this->repositoriPembayaran(), $this->pengelolaTransaksi()),
                $this->pengendaliGalat(),
            ),
            PengendaliPesanan::class => new PengendaliPesanan(
                $this->penyaji(),
                $this->flash(),
                $this->penggunaMasuk(),
                new DaftarPesananPelanggan($this->repositoriPesanan()),
                new AmbilDetailPesanan($this->repositoriPesanan()),
                new BatalkanPesanan($this->repositoriPesanan(), $this->repositoriProduk(), $this->pengelolaTransaksi()),
                $this->pengendaliGalat(),
            ),
            PengendaliDashboard::class => new PengendaliDashboard(
                $this->penyaji(),
                new RingkasanDashboard($this->repositoriPesanan(), $this->repositoriProduk(), (int) $this->konfigurasi['batas_stok_menipis']),
            ),
            PengendaliProdukAdmin::class => new PengendaliProdukAdmin(
                $this->penyaji(),
                $this->flash(),
                new DaftarProdukAdmin($this->repositoriProduk()),
                new AmbilProdukAdmin($this->repositoriProduk()),
                new SimpanProduk($this->repositoriProduk(), $this->repositoriKategori(), $this->penyimpanBerkas(), new PembuatSlug()),
                new UbahStatusProduk($this->repositoriProduk()),
                new UbahStokProduk($this->repositoriProduk()),
                new DaftarKategori($this->repositoriKategori()),
                $this->pengendaliGalat(),
            ),
            PengendaliPesananAdmin::class => new PengendaliPesananAdmin(
                $this->penyaji(),
                $this->flash(),
                $this->penggunaMasuk(),
                new DaftarPesananAdmin($this->repositoriPesanan()),
                new AmbilDetailPesanan($this->repositoriPesanan()),
                new UbahStatusPesanan(
                    $this->repositoriPesanan(),
                    $this->repositoriPembayaran(),
                    new BatalkanPesanan($this->repositoriPesanan(), $this->repositoriProduk(), $this->pengelolaTransaksi()),
                    $this->pengelolaTransaksi(),
                ),
                $this->pengendaliGalat(),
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
            $this->penyimpanKeranjang(),
        );
    }

    private function penggunaMasuk(): PenggunaMasuk
    {
        return $this->cache[PenggunaMasuk::class] ??= new PenggunaMasuk($this->sesi());
    }

    private function lihatKeranjang(): LihatKeranjang
    {
        return new LihatKeranjang($this->penyimpanKeranjang(), $this->repositoriProduk());
    }

    private function buatPesanan(): BuatPesanan
    {
        return new BuatPesanan(
            $this->penyimpanKeranjang(),
            $this->repositoriProduk(),
            $this->repositoriPesanan(),
            $this->pengelolaTransaksi(),
            new PembuatKodePesanan(),
            new PembuatReferensiPembayaran(),
            $this->ongkosKirim(),
        );
    }

    /** @return array<string, int> */
    private function ongkosKirim(): array
    {
        return $this->konfigurasi['ongkos_kirim'];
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
            $konfigurasiDb = require $berkas;
            // Hanya untuk pengujian lokal: menjalankan server uji pada basis data terpisah.
            $namaUji = getenv('KADO_NAMA_DB');
            if (is_string($namaUji) && $namaUji !== '') {
                $konfigurasiDb['nama_basis_data'] = $namaUji;
            }
            $this->cache[KoneksiBasisData::class] = new KoneksiBasisData($konfigurasiDb);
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

    private function repositoriRekomendasi(): RepositoriRekomendasi
    {
        return $this->cache[RepositoriRekomendasi::class] ??= new RepositoriRekomendasiPdo($this->koneksiBasisData());
    }

    private function repositoriPesanan(): RepositoriPesanan
    {
        return $this->cache[RepositoriPesanan::class] ??= new RepositoriPesananPdo($this->koneksiBasisData());
    }

    private function repositoriPembayaran(): RepositoriPembayaran
    {
        return $this->cache[RepositoriPembayaran::class] ??= new RepositoriPembayaranPdo($this->koneksiBasisData());
    }

    private function pengelolaTransaksi(): PengelolaTransaksi
    {
        return $this->cache[PengelolaTransaksi::class] ??= new PengelolaTransaksiPdo($this->koneksiBasisData());
    }

    private function penyimpanKeranjang(): PenyimpanKeranjang
    {
        return $this->cache[PenyimpanKeranjang::class] ??= new PenyimpanKeranjangSesi();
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

    private function penyimpanBerkas(): PenyimpanBerkas
    {
        return $this->cache[PenyimpanBerkas::class] ??= new PenyimpanBerkasLokal($this->akar . '/public');
    }

    private function penghashKataSandi(): PenghashKataSandi
    {
        return $this->cache[PenghashKataSandi::class] ??= new PenghashKataSandiBawaan();
    }
}
