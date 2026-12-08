<?php

declare(strict_types=1);

namespace KadoNusantara\Infrastruktur\Berkas;

use finfo;
use KadoNusantara\Aplikasi\Kontrak\BerkasUnggahan;
use KadoNusantara\Aplikasi\Kontrak\PenyimpanBerkas;
use KadoNusantara\Domain\Pengecualian\DataTidakValid;
use RuntimeException;

/** Menyimpan gambar produk ke public/uploads/produk dengan validasi ketat (NFR-03). */
final class PenyimpanBerkasLokal implements PenyimpanBerkas
{
    private const UKURAN_MAKSIMAL = 2 * 1024 * 1024;
    private const AWALAN_JALUR = 'uploads/produk/';
    /** MIME sebenarnya => ekstensi yang dipakai pada nama berkas (nama dari pengguna tidak dipercaya). */
    private const MIME_DIIZINKAN = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public function __construct(private readonly string $folderPublik)
    {
    }

    public function simpanGambarProduk(BerkasUnggahan $berkas): string
    {
        $this->periksa($berkas);

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($berkas->jalurSementara);
        if (!is_string($mime) || !isset(self::MIME_DIIZINKAN[$mime]) || @getimagesize($berkas->jalurSementara) === false) {
            throw new DataTidakValid(['gambar' => 'Berkas bukan gambar yang valid. Gunakan JPG, PNG, atau WebP.']);
        }

        $folder = $this->folderPublik . '/' . self::AWALAN_JALUR;
        if (!is_dir($folder) && !@mkdir($folder, 0755, true) && !is_dir($folder)) {
            throw new RuntimeException('Folder unggahan tidak bisa dibuat.');
        }
        $nama = bin2hex(random_bytes(16)) . '.' . self::MIME_DIIZINKAN[$mime];
        if (!move_uploaded_file($berkas->jalurSementara, $folder . $nama)) {
            throw new RuntimeException('Berkas gagal dipindahkan ke folder unggahan (periksa izin tulis).');
        }
        @chmod($folder . $nama, 0644);

        return self::AWALAN_JALUR . $nama;
    }

    public function hapusGambarProduk(?string $jalur): void
    {
        // Hanya berkas di folder unggahan yang boleh dihapus; gambar bawaan (assets) tidak pernah disentuh.
        if ($jalur === null || !str_starts_with($jalur, self::AWALAN_JALUR) || str_contains($jalur, '..')) {
            return;
        }
        $berkas = $this->folderPublik . '/' . $jalur;
        if (is_file($berkas)) {
            @unlink($berkas);
        }
    }

    private function periksa(BerkasUnggahan $berkas): void
    {
        if ($berkas->kodeGalat === UPLOAD_ERR_INI_SIZE || $berkas->kodeGalat === UPLOAD_ERR_FORM_SIZE || $berkas->ukuran > self::UKURAN_MAKSIMAL) {
            throw new DataTidakValid(['gambar' => 'Ukuran gambar terlalu besar. Maksimal 2 MB.']);
        }
        if ($berkas->kodeGalat !== UPLOAD_ERR_OK) {
            throw new DataTidakValid(['gambar' => 'Gambar gagal diunggah. Silakan coba lagi.']);
        }
        if (!is_uploaded_file($berkas->jalurSementara)) {
            throw new DataTidakValid(['gambar' => 'Berkas unggahan tidak dikenali.']);
        }
        $ekstensi = strtolower(pathinfo($berkas->namaAsli, PATHINFO_EXTENSION));
        if (!in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            throw new DataTidakValid(['gambar' => 'Format gambar harus JPG, PNG, atau WebP.']);
        }
    }
}
