<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var list<\KadoNusantara\Domain\Entitas\Kategori> $kategori */
/** @var list<\KadoNusantara\Domain\Entitas\Produk> $produkTerbaru */
/** @var \KadoNusantara\Aplikasi\KasusPenggunaan\Rekomendasi\HasilRekomendasiBeranda $rekomendasi */
?>
<section class="hero">
    <div class="kontainer hero__isi">
        <h1>Hampers dan kue UMKM untuk akhir tahun</h1>
        <p>Pilih kue dan paket hampers dari pelaku usaha lokal, lalu kirim ke orang tersayang.</p>
        <a class="tombol tombol--utama" href="/produk">Lihat Katalog</a>
    </div>
</section>

<section class="bagian kontainer" aria-labelledby="judul-kategori">
    <h2 id="judul-kategori">Belanja menurut kategori</h2>
    <ul class="daftar-kategori">
        <?php foreach ($kategori as $item): ?>
            <li><a class="kartu-kategori" href="<?= $penyaji->esc($penyaji->urlKatalog(['kategori' => $item->slug])) ?>"><?= $penyaji->esc($item->nama) ?></a></li>
        <?php endforeach; ?>
    </ul>
</section>

<?php if ($rekomendasi->daftarProduk !== []): ?>
<section class="bagian kontainer" aria-labelledby="judul-rekomendasi">
    <div class="bagian__kepala">
        <h2 id="judul-rekomendasi"><?= $penyaji->esc($rekomendasi->judul()) ?></h2>
        <?php if ($rekomendasi->personal): ?><p class="teks-redup">Berdasarkan pesanan Anda sebelumnya</p><?php endif; ?>
    </div>
    <div class="grid-produk">
        <?php foreach ($rekomendasi->daftarProduk as $produk): ?>
            <?= $penyaji->komponen('kartu_produk', ['produk' => $produk]) ?>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="bagian kontainer" aria-labelledby="judul-terbaru">
    <div class="bagian__kepala">
        <h2 id="judul-terbaru">Produk Terbaru</h2>
        <a href="/produk">Lihat semua produk</a>
    </div>
    <div class="grid-produk">
        <?php foreach ($produkTerbaru as $produk): ?>
            <?= $penyaji->komponen('kartu_produk', ['produk' => $produk]) ?>
        <?php endforeach; ?>
    </div>
</section>
