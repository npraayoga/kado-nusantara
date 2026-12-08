<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Penyaji;

use KadoNusantara\Aplikasi\KasusPenggunaan\Katalog\DaftarKategori;
use KadoNusantara\Aplikasi\Kontrak\IdentitasSesi;
use KadoNusantara\Aplikasi\Kontrak\PenyimpanFlash;
use KadoNusantara\Aplikasi\Kontrak\PenyimpanKeranjang;
use KadoNusantara\Aplikasi\Kontrak\SesiPengguna;
use KadoNusantara\Aplikasi\Kontrak\TokenCsrf;
use KadoNusantara\Domain\Entitas\Kategori;
use DateTimeImmutable;
use KadoNusantara\Domain\Nilai\StatusPesanan;
use RuntimeException;
use Throwable;

/** Merender templat PHP dan menyediakan pembantu tampilan (escape, format harga, URL aset, formulir). */
final class PenyajiTampilan
{
    /** @var array{nilai: array<string, string>, galat: array<string, string>}|null */
    private ?array $formulir = null;

    /** @var list<Kategori>|null */
    private ?array $kategori = null;

    /** @param array<string, mixed> $konfigurasi */
    public function __construct(
        private readonly string $folderTampilan,
        private readonly string $folderPublik,
        private readonly array $konfigurasi,
        private readonly SesiPengguna $sesi,
        private readonly TokenCsrf $tokenCsrf,
        private readonly PenyimpanFlash $flash,
        private readonly DaftarKategori $daftarKategori,
        private readonly PenyimpanKeranjang $penyimpanKeranjang,
    ) {
    }

    /** @param array<string, mixed> $data */
    public function render(string $halaman, array $data = [], string $tataLetak = 'utama'): string
    {
        // Halaman admin ada di Tampilan/admin, halaman pelanggan di Tampilan/halaman.
        $konten = $this->muat(str_starts_with($halaman, 'admin/') ? $halaman : 'halaman/' . $halaman, $data);

        return $this->muat('tata_letak/' . $tataLetak, $data + ['konten' => $konten]);
    }

    /** @param array<string, mixed> $data */
    public function komponen(string $nama, array $data = []): string
    {
        return $this->muat('komponen/' . $nama, $data);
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

    public function identitas(): ?IdentitasSesi
    {
        return $this->sesi->identitas();
    }

    public function namaDepan(): string
    {
        $nama = $this->identitas()?->nama ?? '';

        return explode(' ', trim($nama))[0];
    }

    public function bidangCsrf(): string
    {
        return '<input type="hidden" name="_token" value="' . $this->esc($this->tokenCsrf->token()) . '">';
    }

    public function tokenCsrf(): string
    {
        return $this->tokenCsrf->token();
    }

    /** @return list<array{jenis: string, teks: string}> */
    public function pesanKilat(): array
    {
        return $this->flash->ambilPesan();
    }

    public function nilaiLama(string $kolom, string $bawaan = ''): string
    {
        return $this->dataFormulir()['nilai'][$kolom] ?? $bawaan;
    }

    public function galat(string $kolom): ?string
    {
        return $this->dataFormulir()['galat'][$kolom] ?? null;
    }

    /** @return array<string, string> */
    public function semuaGalat(): array
    {
        return $this->dataFormulir()['galat'];
    }

    /** @return list<Kategori> */
    public function kategoriNavigasi(): array
    {
        if ($this->kategori === null) {
            try {
                $this->kategori = $this->daftarKategori->jalankan();
            } catch (Throwable) {
                $this->kategori = []; // halaman galat tetap bisa tampil walau basis data bermasalah
            }
        }

        return $this->kategori;
    }

    public function jumlahKeranjang(): int
    {
        return $this->penyimpanKeranjang->ambil()->jumlahItem();
    }

    /** Jalur halaman saat ini (tanpa host), dipakai sebagai tujuan kembali formulir tanpa JavaScript. */
    public function urlSaatIni(): string
    {
        $url = (string) ($_SERVER['REQUEST_URI'] ?? '/');

        return str_starts_with($url, '/') && !str_starts_with($url, '//') ? $url : '/';
    }

    public function tanggal(DateTimeImmutable $waktu): string
    {
        $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        return $waktu->format('j') . ' ' . $bulan[(int) $waktu->format('n')] . ' ' . $waktu->format('Y, H.i');
    }

    /** Kelas CSS lencana untuk status pesanan; maknanya selalu ikut tertulis lewat label teks. */
    public function kelasStatus(StatusPesanan $status): string
    {
        return match ($status) {
            StatusPesanan::MenungguPembayaran => 'lencana--peringatan',
            StatusPesanan::Dibayar, StatusPesanan::Selesai => 'lencana--sukses',
            StatusPesanan::Dibatalkan => 'lencana--redup',
            default => '',
        };
    }

    /**
     * URL gambar produk. Urutan: foto asli bila ada; ilustrasi bawaan (.svg dengan nama yang sama) bila
     * foto belum dipasang; null bila keduanya tidak ada sehingga templat memakai wadah pengganti.
     */
    public function urlGambar(?string $gambar): ?string
    {
        if ($gambar === null || $gambar === '' || str_contains($gambar, '..')) {
            return null;
        }
        if (is_file($this->folderPublik . '/' . $gambar)) {
            return '/public/' . $gambar;
        }
        $bawaan = (string) preg_replace('/\.[A-Za-z0-9]+$/', '.svg', $gambar);
        if (str_starts_with($bawaan, 'assets/images/produk/') && is_file($this->folderPublik . '/' . $bawaan)) {
            return '/public/' . $bawaan;
        }

        return null;
    }

    /** @param array<string, string|int|null> $parameter */
    public function urlKatalog(array $parameter = []): string
    {
        $bersih = array_filter($parameter, static fn ($nilai): bool => $nilai !== null && $nilai !== '');

        return '/produk' . ($bersih === [] ? '' : '?' . http_build_query($bersih));
    }

    /** @return array{nilai: array<string, string>, galat: array<string, string>} */
    private function dataFormulir(): array
    {
        if ($this->formulir === null) {
            $this->formulir = $this->flash->ambilFormulir();
        }

        return $this->formulir;
    }

    /** @param array<string, mixed> $data */
    private function muat(string $relatif, array $data): string
    {
        $berkas = $this->folderTampilan . '/' . $relatif . '.php';
        if (!is_file($berkas)) {
            throw new RuntimeException('Templat tidak ditemukan: ' . $relatif);
        }

        $penyaji = $this;
        // Nama variabel internal sengaja tidak lazim agar tidak bertabrakan dengan kunci data templat
        // (mis. templat yang menerima variabel bernama "data" atau "berkas").
        return (static function () use ($berkas, $data, $penyaji): string {
            return (static function (string $__berkasTemplat, array $__dataTemplat, PenyajiTampilan $penyaji): string {
                extract($__dataTemplat, EXTR_SKIP);
                ob_start();
                require $__berkasTemplat;

                return (string) ob_get_clean();
            })($berkas, $data, $penyaji);
        })();
    }
}
