<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\Kontrak;

interface PenyimpanBerkas
{
    /**
     * Memvalidasi (ukuran, ekstensi, MIME sebenarnya) lalu menyimpan dengan nama acak.
     *
     * @return string jalur relatif terhadap folder public, mis. "uploads/produk/ab12.jpg"
     * @throws \KadoNusantara\Domain\Pengecualian\DataTidakValid bila berkas ditolak
     */
    public function simpanGambarProduk(BerkasUnggahan $berkas): string;

    /** Menghapus gambar hasil unggahan admin; gambar bawaan di assets tidak pernah disentuh. */
    public function hapusGambarProduk(?string $jalur): void;
}
