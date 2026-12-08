<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Permintaan;

use KadoNusantara\Domain\Pengecualian\DataTidakValid;
use KadoNusantara\Presentasi\Http\PermintaanHttp;

final class PermintaanMasuk
{
    public function __construct(
        public readonly string $email,
        public readonly string $kataSandi,
    ) {
    }

    public static function validasi(PermintaanHttp $permintaan): self
    {
        $email = $permintaan->nilaiIsi('email');
        $kataSandi = (string) ($permintaan->isi['kata_sandi'] ?? '');
        $galat = [];

        if ($email === '') {
            $galat['email'] = 'Email wajib diisi.';
        }
        if ($kataSandi === '') {
            $galat['kata_sandi'] = 'Kata sandi wajib diisi.';
        }
        if ($galat !== []) {
            throw new DataTidakValid($galat);
        }

        return new self($email, $kataSandi);
    }

    /** Tujuan kembali hanya boleh jalur dalam situs, agar tidak jadi celah pengalihan ke situs lain. */
    public static function tujuanAman(string $lanjut): string
    {
        if ($lanjut === '' || $lanjut[0] !== '/' || str_starts_with($lanjut, '//') || str_contains($lanjut, '\\')) {
            return '';
        }

        return $lanjut;
    }
}
