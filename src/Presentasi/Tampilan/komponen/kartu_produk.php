<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var \KadoNusantara\Domain\Entitas\Produk $produk */
$urlDetail = '/produk/' . rawurlencode($produk->slug);
$urlGambar = $penyaji->urlGambar($produk->gambar);
$habis = $produk->stok() === 0;
?>
<article class="kartu-produk">
    <a class="kartu-produk__tautan" href="<?= $penyaji->esc($urlDetail) ?>">
        <div class="kartu-produk__gambar">
            <?php if ($urlGambar !== null): ?>
                <img src="<?= $penyaji->esc($urlGambar) ?>" alt="<?= $penyaji->esc($produk->nama) ?>" width="400" height="300" loading="lazy">
            <?php else: ?>
                <span class="kartu-produk__pengganti"><?= $penyaji->esc($produk->namaKategori) ?></span>
            <?php endif; ?>
            <?php if ($habis || $produk->terlaris || $produk->apakahStokMenipis()): ?>
                <span class="kartu-produk__lencana">
                    <?php if ($habis): ?>
                        <span class="lencana lencana--redup">Habis</span>
                    <?php else: ?>
                        <?php if ($produk->terlaris): ?><span class="lencana">Terlaris</span><?php endif; ?>
                        <?php if ($produk->apakahStokMenipis()): ?><span class="lencana lencana--peringatan">Stok menipis</span><?php endif; ?>
                    <?php endif; ?>
                </span>
            <?php endif; ?>
        </div>
        <h3 class="kartu-produk__nama"><?= $penyaji->esc($produk->nama) ?></h3>
        <p class="kartu-produk__harga"><?= $penyaji->esc($penyaji->rupiah($produk->harga)) ?></p>
    </a>
    <?= $penyaji->komponen('aksi_kartu', ['produk' => $produk]) ?>
</article>
