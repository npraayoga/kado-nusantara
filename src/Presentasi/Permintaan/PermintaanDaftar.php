<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Permintaan;

use KadoNusantara\Aplikasi\KasusPenggunaan\Autentikasi\DataPendaftaran;
use KadoNusantara\Domain\Pengecualian\DataTidakValid;
use KadoNusantara\Presentasi\Http\PermintaanHttp;

final class PermintaanDaftar
{
    /** Nilai yang boleh dikembalikan ke formulir bila validasi gagal (tanpa kata sandi). */
    public static function nilaiUlang(PermintaanHttp $permintaan): array
    {
        return [
            'nama' => $permintaan->nilaiIsi('nama'),
            'email' => $permintaan->nilaiIsi('email'),
            'telepon' => $permintaan->nilaiIsi('telepon'),
        ];
    }

    public static function validasi(PermintaanHttp $permintaan): DataPendaftaran
    {
        $nama = $permintaan->nilaiIsi('nama');
        $email = $permintaan->nilaiIsi('email');
        $telepon = preg_replace('/[\s\-]/', '', $permintaan->nilaiIsi('telepon')) ?? '';
        $kataSandi = (string) ($permintaan->isi['kata_sandi'] ?? '');
        $konfirmasi = (string) ($permintaan->isi['kata_sandi_ulang'] ?? '');
        $galat = [];

        if ($nama === '') {
            $galat['nama'] = 'Nama lengkap wajib diisi.';
        } elseif (mb_strlen($nama) < 2 || mb_strlen($nama) > 100) {
            $galat['nama'] = 'Nama harus 2 sampai 100 huruf.';
        }

        if ($email === '') {
            $galat['email'] = 'Email wajib diisi.';
        } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 150) {
            $galat['email'] = 'Format email belum benar. Contoh: nama@email.com';
        }

        if ($telepon === '') {
            $galat['telepon'] = 'Nomor telepon wajib diisi.';
        } elseif (preg_match('/^(\+62|62|0)8[0-9]{8,12}$/', $telepon) !== 1) {
            $galat['telepon'] = 'Nomor telepon belum benar. Contoh: 081234567890';
        }

        if ($kataSandi === '') {
            $galat['kata_sandi'] = 'Kata sandi wajib diisi.';
        } elseif (mb_strlen($kataSandi) < 8) {
            $galat['kata_sandi'] = 'Kata sandi minimal 8 karakter.';
        }

        if ($kataSandi !== '' && $konfirmasi !== $kataSandi) {
            $galat['kata_sandi_ulang'] = 'Ketikan ulang kata sandi belum sama dengan kata sandi di atas.';
        }

        if ($galat !== []) {
            throw new DataTidakValid($galat);
        }

        return new DataPendaftaran($nama, $email, $telepon, $kataSandi);
    }
}
