<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var \KadoNusantara\Domain\Nilai\HalamanProduk $hasil */
/** @var \KadoNusantara\Domain\Nilai\FilterAdminProduk $filter */
/** @var list<\KadoNusantara\Domain\Entitas\Kategori> $daftarKategori */
$dasar = ['q' => $filter->kataKunci, 'kategori' => $filter->kategoriId, 'status' => $filter->status];
$kembali = $penyaji->urlSaatIni();
?>
<div class="admin-kepala">
    <h1>Kelola Produk</h1>
    <a class="tombol tombol--utama" href="/admin/produk/tambah">Tambah Produk</a>
</div>

<form class="admin-filter" action="/admin/produk" method="get" role="search">
    <div class="bidang">
        <label for="f-q">Cari nama produk</label>
        <input class="bidang__isian" id="f-q" name="q" type="search" value="<?= $penyaji->esc($filter->kataKunci) ?>">
    </div>
    <div class="bidang">
        <label for="f-kategori">Kategori</label>
        <select class="bidang__isian" id="f-kategori" name="kategori">
            <option value="">Semua</option>
            <?php foreach ($daftarKategori as $kategori): ?>
                <option value="<?= $kategori->id ?>"<?= $kategori->id === $filter->kategoriId ? ' selected' : '' ?>><?= $penyaji->esc($kategori->nama) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="bidang">
        <label for="f-status">Status</label>
        <select class="bidang__isian" id="f-status" name="status">
            <option value="">Semua</option>
            <option value="aktif"<?= $filter->status === 'aktif' ? ' selected' : '' ?>>Aktif</option>
            <option value="nonaktif"<?= $filter->status === 'nonaktif' ? ' selected' : '' ?>>Nonaktif</option>
        </select>
    </div>
    <div class="admin-filter__tombol"><button class="tombol tombol--sekunder" type="submit">Terapkan</button></div>
</form>

<p class="teks-redup" role="status"><?= $hasil->totalProduk ?> produk</p>

<?php if ($hasil->daftarProduk === []): ?>
    <div class="keadaan-kosong"><h2>Produk tidak ditemukan</h2><p>Ubah kata kunci atau penyaring, atau tambahkan produk baru.</p></div>
<?php else: ?>
    <div class="tabel-bungkus">
        <table class="tabel-admin tabel-admin--tumpuk">
            <thead>
                <tr>
                    <th scope="col">Produk</th><th scope="col">Harga</th><th scope="col">Stok</th><th scope="col">Status</th><th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hasil->daftarProduk as $produk): ?>
                    <?php $urlGambar = $penyaji->urlGambar($produk->gambar); ?>
                    <tr<?= $produk->aktif ? '' : ' class="baris-nonaktif"' ?>>
                        <td data-label="Produk">
                            <div class="sel-produk">
                                <span class="sel-produk__gambar"><?php if ($urlGambar !== null): ?><img src="<?= $penyaji->esc($urlGambar) ?>" alt="" width="48" height="36" loading="lazy"><?php endif; ?></span>
                                <span><strong><?= $penyaji->esc($produk->nama) ?></strong><br><span class="teks-redup"><?= $penyaji->esc($produk->namaKategori) ?></span></span>
                            </div>
                        </td>
                        <td data-label="Harga"><?= $penyaji->esc($penyaji->rupiah($produk->harga)) ?></td>
                        <td data-label="Stok">
                            <form class="form-stok" action="/admin/produk/<?= $produk->id ?>/stok" method="post">
                                <?= $penyaji->bidangCsrf() ?>
                                <input type="hidden" name="kembali" value="<?= $penyaji->esc($kembali) ?>">
                                <label class="sr-saja" for="stok-<?= $produk->id ?>">Stok <?= $penyaji->esc($produk->nama) ?></label>
                                <input class="bidang__isian form-stok__angka" id="stok-<?= $produk->id ?>" name="stok" type="number" min="0" step="1" inputmode="numeric" value="<?= $produk->stok() ?>">
                                <button class="tombol tombol--sekunder tombol--kecil" type="submit">Simpan</button>
                            </form>
                            <?php if ($produk->stok() === 0): ?><span class="lencana lencana--redup">Habis</span>
                            <?php elseif ($produk->apakahStokMenipis()): ?><span class="lencana lencana--peringatan">Menipis</span><?php endif; ?>
                        </td>
                        <td data-label="Status"><span class="lencana <?= $produk->aktif ? 'lencana--sukses' : 'lencana--redup' ?>"><?= $produk->aktif ? 'Aktif' : 'Nonaktif' ?></span></td>
                        <td data-label="Aksi">
                            <div class="sel-aksi">
                                <a class="tombol tombol--sekunder tombol--kecil" href="/admin/produk/<?= $produk->id ?>/ubah">Ubah<span class="sr-saja"> <?= $penyaji->esc($produk->nama) ?></span></a>
                                <form action="/admin/produk/<?= $produk->id ?>/status" method="post"<?= $produk->aktif ? ' data-konfirmasi="' . $penyaji->esc('Nonaktifkan ' . $produk->nama . '? Produk akan disembunyikan dari katalog, tetapi riwayat pesanan tetap utuh.') . '"' : '' ?>>
                                    <?= $penyaji->bidangCsrf() ?>
                                    <input type="hidden" name="kembali" value="<?= $penyaji->esc($kembali) ?>">
                                    <input type="hidden" name="aktif" value="<?= $produk->aktif ? '0' : '1' ?>">
                                    <button class="tombol <?= $produk->aktif ? 'tombol--bahaya' : 'tombol--sekunder' ?> tombol--kecil" type="submit"><?= $produk->aktif ? 'Nonaktifkan' : 'Aktifkan' ?><span class="sr-saja"> <?= $penyaji->esc($produk->nama) ?></span></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= $penyaji->komponen('paginasi_admin', ['halaman' => $hasil->halaman, 'totalHalaman' => $hasil->totalHalaman(), 'parameter' => $dasar, 'dasarUrl' => '/admin/produk']) ?>
<?php endif; ?>
