<?php

declare(strict_types=1);

namespace KadoNusantara\Bootstrap;

use KadoNusantara\Infrastruktur\Sesi\PemulaSesi;
use KadoNusantara\Presentasi\Http\PermintaanHttp;
use KadoNusantara\Presentasi\Http\ResponsHttp;
use KadoNusantara\Presentasi\Penjaga\PenjagaCsrf;
use KadoNusantara\Presentasi\Rute\Perute;
use Throwable;

/** Mengalirkan satu permintaan: sesi -> perute -> pengendali -> respons. */
final class Aplikasi
{
    /** @var array<string, mixed> */
    private array $konfigurasi;

    public function __construct(private readonly string $akar)
    {
        $this->konfigurasi = require $akar . '/config/aplikasi.php';
    }

    public function jalankan(): void
    {
        date_default_timezone_set((string) $this->konfigurasi['zona_waktu']);
        error_reporting(E_ALL);
        ini_set('display_errors', $this->konfigurasi['mode_debug'] ? '1' : '0');

        $kontainer = new Kontainer($this->akar, $this->konfigurasi);

        try {
            PemulaSesi::mulai();
            $this->tangani($kontainer, PermintaanHttp::dariGlobal())->kirim();
        } catch (Throwable $galat) {
            error_log((string) $galat);
            $rincian = $this->konfigurasi['mode_debug'] ? $galat->getMessage() : null;
            $kontainer->pengendaliGalat()->kesalahanServer($rincian)->kirim();
        }
    }

    private function tangani(Kontainer $kontainer, PermintaanHttp $permintaan): ResponsHttp
    {
        $perute = new Perute(require $this->akar . '/config/rute.php');
        $hasil = $perute->cocokkan($permintaan->metode, $permintaan->jalur);

        if ($hasil === null) {
            return $kontainer->pengendaliGalat()->tidakDitemukan();
        }

        // CSRF dicek untuk semua POST, lalu penjaga khusus rute (login/admin/tamu).
        $daftarPenjaga = [PenjagaCsrf::class, ...$hasil->penjaga];
        foreach ($daftarPenjaga as $kelasPenjaga) {
            $penolakan = $kontainer->penjaga($kelasPenjaga)->periksa($permintaan);
            if ($penolakan !== null) {
                return $penolakan;
            }
        }

        $pengendali = $kontainer->pengendali($hasil->kelasPengendali);
        $metode = $hasil->metodePengendali;

        return $pengendali->$metode($permintaan, ...$hasil->parameter);
    }
}
