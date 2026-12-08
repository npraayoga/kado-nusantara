<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Permintaan;

use KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan\DataCheckout;
use KadoNusantara\Domain\Nilai\MetodePembayaran;
use KadoNusantara\Domain\Nilai\MetodePengiriman;
use KadoNusantara\Domain\Pengecualian\DataTidakValid;
use KadoNusantara\Presentasi\Http\PermintaanHttp;

final class PermintaanCheckout
{
    private const KOLOM = ['nama_penerima', 'telepon_penerima', 'alamat_pengiriman', 'metode_pengiriman', 'metode_pembayaran', 'kartu_ucapan'];

    /** @return array<string, string> */
    public static function nilaiUlang(PermintaanHttp $permintaan): array
    {
        $nilai = [];
        foreach (self::KOLOM as $kolom) {
            $nilai[$kolom] = $permintaan->nilaiIsi($kolom);
        }

        return $nilai;
    }

    public static function validasi(PermintaanHttp $permintaan, int $penggunaId): DataCheckout
    {
        $nama = $permintaan->nilaiIsi('nama_penerima');
        $telepon = preg_replace('/[\s\-]/', '', $permintaan->nilaiIsi('telepon_penerima')) ?? '';
        $alamat = $permintaan->nilaiIsi('alamat_pengiriman');
        $pengiriman = MetodePengiriman::tryFrom($permintaan->nilaiIsi('metode_pengiriman'));
        $pembayaran = MetodePembayaran::tryFrom($permintaan->nilaiIsi('metode_pembayaran'));
        $ucapan = $permintaan->nilaiIsi('kartu_ucapan');
        $galat = [];

        if ($nama === '') {
            $galat['nama_penerima'] = 'Nama penerima wajib diisi.';
        } elseif (mb_strlen($nama) < 2 || mb_strlen($nama) > 100) {
            $galat['nama_penerima'] = 'Nama penerima harus 2 sampai 100 huruf.';
        }

        if ($telepon === '') {
            $galat['telepon_penerima'] = 'Nomor telepon penerima wajib diisi.';
        } elseif (preg_match('/^(\+62|62|0)8[0-9]{8,12}$/', $telepon) !== 1) {
            $galat['telepon_penerima'] = 'Nomor telepon belum benar. Contoh: 081234567890';
        }

        if ($alamat === '') {
            $galat['alamat_pengiriman'] = 'Alamat pengiriman wajib diisi.';
        } elseif (mb_strlen($alamat) < 10) {
            $galat['alamat_pengiriman'] = 'Alamat terlalu singkat. Tulis jalan, nomor, kelurahan, dan kota.';
        } elseif (mb_strlen($alamat) > 500) {
            $galat['alamat_pengiriman'] = 'Alamat terlalu panjang (maksimal 500 karakter).';
        }

        if ($pengiriman === null) {
            $galat['metode_pengiriman'] = 'Pilih salah satu metode pengiriman.';
        }
        if ($pembayaran === null) {
            $galat['metode_pembayaran'] = 'Pilih salah satu metode pembayaran.';
        }
        if (mb_strlen($ucapan) > 200) {
            $galat['kartu_ucapan'] = 'Kartu ucapan maksimal 200 karakter.';
        }

        if ($galat !== []) {
            throw new DataTidakValid($galat);
        }

        return new DataCheckout($penggunaId, $nama, $telepon, $alamat, $pengiriman, $pembayaran, $ucapan === '' ? null : $ucapan);
    }
}
