<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var \KadoNusantara\Domain\Entitas\Produk $produk */
$habis = $produk->stok() === 0;
?>
<div class="kartu-produk__aksi">
    <?php if ($habis): ?>
        <span class="tombol tombol--sekunder tombol--penuh" aria-disabled="true">Stok habis</span>
    <?php else: ?>
        <form action="/keranjang/tambah" method="post" data-ajax-keranjang>
            <?= $penyaji->bidangCsrf() ?>
            <input type="hidden" name="produk_id" value="<?= $produk->id ?>">
            <input type="hidden" name="jumlah" value="1">
            <input type="hidden" name="kembali" value="<?= $penyaji->esc($penyaji->urlSaatIni()) ?>">
            <button class="tombol tombol--sekunder tombol--penuh" type="submit">
                Tambah <span class="sr-saja"><?= $penyaji->esc($produk->nama) ?> </span>ke keranjang
            </button>
        </form>
    <?php endif; ?>
</div>
