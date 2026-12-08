<?php

declare(strict_types=1);

namespace KadoNusantara\Aplikasi\KasusPenggunaan\Admin;

use KadoNusantara\Aplikasi\Kontrak\PenyimpanBerkas;
use KadoNusantara\Domain\Entitas\Produk;
use KadoNusantara\Domain\Layanan\PembuatSlug;
use KadoNusantara\Domain\Nilai\DataProduk;
use KadoNusantara\Domain\Pengecualian\DataTidakValid;
use KadoNusantara\Domain\Pengecualian\ProdukTidakDitemukan;
use KadoNusantara\Domain\Repositori\RepositoriKategori;
use KadoNusantara\Domain\Repositori\RepositoriProduk;

/** FR-17: tambah atau ubah produk (satu kasus penggunaan; id null berarti produk baru). */
final class SimpanProduk
{
    public function __construct(
        private readonly RepositoriProduk $repositoriProduk,
        private readonly RepositoriKategori $repositoriKategori,
        private readonly PenyimpanBerkas $penyimpanBerkas,
        private readonly PembuatSlug $pembuatSlug,
    ) {
    }

    public function jalankan(?int $id, DataFormProduk $form): Produk
    {
        $this->pastikanKategoriAda($form->kategoriId);
        $lama = $id === null ? null : ($this->repositoriProduk->cariBerdasarkanId($id) ?? throw new ProdukTidakDitemukan());

        // Gambar divalidasi dulu: bila ditolak, tidak ada perubahan apa pun yang tersimpan.
        $gambar = $lama?->gambar;
        $gambarBaru = null;
        if ($form->gambarBaru !== null) {
            $gambarBaru = $this->penyimpanBerkas->simpanGambarProduk($form->gambarBaru);
            $gambar = $gambarBaru;
        }

        $data = new DataProduk($form->kategoriId, $form->nama, $form->deskripsi, $form->harga, $form->stok, $gambar);

        try {
            if ($lama === null) {
                $produk = $this->repositoriProduk->buat($data, $this->slugUnik($form->nama));
            } else {
                $this->repositoriProduk->perbarui($lama->id, $data);
                $produk = $this->repositoriProduk->cariBerdasarkanId($lama->id) ?? throw new ProdukTidakDitemukan();
            }
        } catch (\Throwable $galat) {
            $this->penyimpanBerkas->hapusGambarProduk($gambarBaru); // jangan tinggalkan berkas yatim
            throw $galat;
        }

        if ($lama !== null && $gambarBaru !== null) {
            $this->penyimpanBerkas->hapusGambarProduk($lama->gambar);
        }

        return $produk;
    }

    private function pastikanKategoriAda(int $kategoriId): void
    {
        foreach ($this->repositoriKategori->semua() as $kategori) {
            if ($kategori->id === $kategoriId) {
                return;
            }
        }
        throw new DataTidakValid(['kategori_id' => 'Kategori yang dipilih tidak ada.']);
    }

    private function slugUnik(string $nama): string
    {
        $dasar = $this->pembuatSlug->buat($nama);
        $slug = $dasar;
        for ($urutan = 2; $this->repositoriProduk->slugSudahAda($slug); $urutan++) {
            $slug = $dasar . '-' . $urutan;
        }

        return $slug;
    }
}
