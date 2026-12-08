<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Autentikasi;

use KadoNusantara\Aplikasi\Kontrak\PenghashKataSandi;
use KadoNusantara\Aplikasi\Kontrak\SesiPengguna;
use KadoNusantara\Domain\Entitas\Pengguna;
use KadoNusantara\Domain\Nilai\PeranPengguna;
use KadoNusantara\Domain\Pengecualian\DataTidakValid;
use KadoNusantara\Domain\Repositori\RepositoriPengguna;

final class DaftarAkun
{
    public function __construct(
        private readonly RepositoriPengguna $repositoriPengguna,
        private readonly PenghashKataSandi $penghash,
        private readonly SesiPengguna $sesi,
    ) {
    }

    public function jalankan(DataPendaftaran $data): Pengguna
    {
        $email = mb_strtolower($data->email);
        if ($this->repositoriPengguna->cariBerdasarkanEmail($email) !== null) {
            throw new DataTidakValid(['email' => 'Email ini sudah terdaftar. Silakan masuk, atau gunakan email lain.']);
        }

        // Akun admin hanya dibuat lewat data awal, jadi pendaftaran selalu menghasilkan pelanggan.
        $pengguna = $this->repositoriPengguna->buat(
            $data->nama,
            $email,
            $this->penghash->hash($data->kataSandi),
            $data->telepon,
            PeranPengguna::Pelanggan,
        );
        $this->sesi->masukkan($pengguna);

        return $pengguna;
    }
}
