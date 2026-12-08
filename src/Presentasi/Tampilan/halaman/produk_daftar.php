<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var \KadoNusantara\Domain\Nilai\HalamanProduk $hasil */
/** @var \KadoNusantara\Domain\Nilai\FilterProduk $filter */
use KadoNusantara\Domain\Nilai\UrutanProduk;

$daftarKategori = $penyaji->kategoriNavigasi();
$namaKategoriAktif = null;
foreach ($daftarKategori as $kategori) {
    if ($kategori->slug === $filter->slugKategori) {
        $namaKategoriAktif = $kategori->nama;
    }
}
// Parameter dasar untuk membangun tautan chip dan paginasi.
$dasar = [
    'q' => $filter->kataKunci,
    'kategori' => $filter->slugKategori,
    'harga_min' => $filter->hargaMin,
    'harga_maks' => $filter->hargaMaks,
    'urut' => $filter->urutan === UrutanProduk::Terbaru ? null : $filter->urutan->value,
];
$chip = [];
if ($filter->kataKunci !== null) {
    $chip[] = ['Kata kunci: ' . $filter->kataKunci, array_merge($dasar, ['q' => null])];
}
if ($namaKategoriAktif !== null) {
    $chip[] = ['Kategori: ' . $namaKategoriAktif, array_merge($dasar, ['kategori' => null])];
}
if ($filter->hargaMin !== null) {
    $chip[] = ['Harga mulai ' . $penyaji->rupiah($filter->hargaMin), array_merge($dasar, ['harga_min' => null])];
}
if ($filter->hargaMaks !== null) {
    $chip[] = ['Harga sampai ' . $penyaji->rupiah($filter->hargaMaks), array_merge($dasar, ['harga_maks' => null])];
}
$adaFilter = $chip !== [];
?>
<div class="kontainer bagian">
    <nav class="remah-roti" aria-label="Jejak halaman">
        <ol>
            <li><a href="/">Beranda</a></li>
            <li aria-current="page">Katalog</li>
        </ol>
    </nav>

    <h1><?= $filter->kataKunci !== null ? 'Hasil pencarian "' . $penyaji->esc($filter->kataKunci) . '"' : 'Katalog Produk' ?></h1>
    <p class="teks-redup" role="status"><?= $hasil->totalProduk ?> produk ditemukan</p>

    <details class="panel-filter" open>
        <summary>Saring dan urutkan produk</summary>
        <form class="panel-filter__form" action="/produk" method="get" data-filter-otomatis>
            <?php if ($filter->kataKunci !== null): ?>
                <input type="hidden" name="q" value="<?= $penyaji->esc($filter->kataKunci) ?>">
            <?php endif; ?>
            <div class="bidang">
                <label for="filter-kategori">Kategori</label>
                <select class="bidang__isian" id="filter-kategori" name="kategori">
                    <option value="">Semua kategori</option>
                    <?php foreach ($daftarKategori as $kategori): ?>
                        <option value="<?= $penyaji->esc($kategori->slug) ?>"<?= $kategori->slug === $filter->slugKategori ? ' selected' : '' ?>><?= $penyaji->esc($kategori->nama) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="bidang">
                <label for="filter-harga-min">Harga terendah (Rp)</label>
                <input class="bidang__isian" id="filter-harga-min" name="harga_min" type="number" min="0" step="1000" inputmode="numeric"
                       placeholder="Contoh: 50000" value="<?= $penyaji->esc($filter->hargaMin) ?>">
            </div>
            <div class="bidang">
                <label for="filter-harga-maks">Harga tertinggi (Rp)</label>
                <input class="bidang__isian" id="filter-harga-maks" name="harga_maks" type="number" min="0" step="1000" inputmode="numeric"
                       placeholder="Contoh: 200000" value="<?= $penyaji->esc($filter->hargaMaks) ?>">
            </div>
            <div class="bidang">
                <label for="filter-urut">Urutkan</label>
                <select class="bidang__isian" id="filter-urut" name="urut">
                    <?php foreach (UrutanProduk::cases() as $urutan): ?>
                        <option value="<?= $penyaji->esc($urutan->value) ?>"<?= $urutan === $filter->urutan ? ' selected' : '' ?>><?= $penyaji->esc($urutan->label()) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="panel-filter__tombol">
                <button class="tombol tombol--utama" type="submit">Terapkan</button>
            </div>
        </form>
    </details>

    <?php if ($adaFilter): ?>
        <ul class="daftar-chip" aria-label="Penyaring yang aktif">
            <?php foreach ($chip as [$teks, $parameterTanpa]): ?>
                <li>
                    <a class="chip" href="<?= $penyaji->esc($penyaji->urlKatalog($parameterTanpa)) ?>">
                        <?= $penyaji->esc($teks) ?>
                        <span class="chip__hapus">Hapus<span class="sr-saja"> penyaring <?= $penyaji->esc($teks) ?></span></span>
                    </a>
                </li>
            <?php endforeach; ?>
            <li><a href="/produk">Hapus semua</a></li>
        </ul>
    <?php endif; ?>

    <?php if ($hasil->daftarProduk === []): ?>
        <div class="keadaan-kosong">
            <h2>Produk tidak ditemukan</h2>
            <p>Kami tidak menemukan produk yang cocok dengan pilihan Anda. Coba:</p>
            <ul>
                <li>memakai kata kunci yang lebih singkat, misalnya "nastar" atau "hampers";</li>
                <li>menghapus sebagian penyaring harga atau kategori.</li>
            </ul>
            <a class="tombol tombol--utama" href="/produk">Lihat Semua Produk</a>
        </div>
    <?php else: ?>
        <h2 class="sr-saja">Daftar produk</h2>
        <div class="grid-produk">
            <?php foreach ($hasil->daftarProduk as $produk): ?>
                <?= $penyaji->komponen('kartu_produk', ['produk' => $produk]) ?>
            <?php endforeach; ?>
        </div>
        <?= $penyaji->komponen('paginasi', [
            'halaman' => $hasil->halaman,
            'totalHalaman' => $hasil->totalHalaman(),
            'parameter' => $dasar,
        ]) ?>
    <?php endif; ?>
</div>
