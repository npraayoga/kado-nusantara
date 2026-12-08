<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var \KadoNusantara\Domain\Entitas\Produk $produk */
/** @var list<\KadoNusantara\Domain\Entitas\Produk> $terkait */
$urlGambar = $penyaji->urlGambar($produk->gambar);
$stok = $produk->stok();
?>
<div class="kontainer bagian">
    <nav class="remah-roti" aria-label="Jejak halaman">
        <ol>
            <li><a href="/">Beranda</a></li>
            <li><a href="/produk">Katalog</a></li>
            <li><a href="<?= $penyaji->esc($penyaji->urlKatalog(['kategori' => $produk->slugKategori])) ?>"><?= $penyaji->esc($produk->namaKategori) ?></a></li>
            <li aria-current="page"><?= $penyaji->esc($produk->nama) ?></li>
        </ol>
    </nav>

    <div class="detail-produk">
        <div class="detail-produk__gambar">
            <?php if ($urlGambar !== null): ?>
                <img src="<?= $penyaji->esc($urlGambar) ?>" alt="<?= $penyaji->esc($produk->nama) ?>" width="640" height="480">
            <?php else: ?>
                <span class="kartu-produk__pengganti"><?= $penyaji->esc($produk->namaKategori) ?></span>
            <?php endif; ?>
        </div>

        <div class="detail-produk__info">
            <p class="detail-produk__kategori">
                <a href="<?= $penyaji->esc($penyaji->urlKatalog(['kategori' => $produk->slugKategori])) ?>"><?= $penyaji->esc($produk->namaKategori) ?></a>
                <?php if ($produk->terlaris): ?><span class="lencana">Terlaris</span><?php endif; ?>
            </p>
            <h1><?= $penyaji->esc($produk->nama) ?></h1>
            <p class="detail-produk__harga"><?= $penyaji->esc($penyaji->rupiah($produk->harga)) ?></p>

            <p class="detail-produk__stok">
                <?php if ($stok === 0): ?>
                    <span class="lencana lencana--redup">Habis</span> Produk ini sedang tidak tersedia.
                <?php elseif ($produk->apakahStokMenipis()): ?>
                    <span class="lencana lencana--peringatan">Stok menipis</span> Tersisa <?= $stok ?> buah.
                <?php else: ?>
                    <span class="lencana lencana--sukses">Tersedia</span> Stok <?= $stok ?> buah.
                <?php endif; ?>
            </p>

            <?= $penyaji->komponen('aksi_detail', ['produk' => $produk]) ?>

            <h2 class="detail-produk__subjudul">Tentang produk ini</h2>
            <p><?= nl2br($penyaji->esc($produk->deskripsi)) ?></p>
        </div>
    </div>

    <?php if ($terkait !== []): ?>
        <section class="bagian-terkait" aria-labelledby="judul-terkait">
            <h2 id="judul-terkait">Sering dibeli bersama</h2>
            <div class="grid-produk">
                <?php foreach ($terkait as $item): ?>
                    <?= $penyaji->komponen('kartu_produk', ['produk' => $item]) ?>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>
