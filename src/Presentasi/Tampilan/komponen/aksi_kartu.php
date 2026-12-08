<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var \KadoNusantara\Domain\Entitas\Produk $produk */
// Tombol keranjang ditambahkan pada fase F2; sementara kartu mengajak melihat detail.
$habis = $produk->stok() === 0;
?>
<div class="kartu-produk__aksi">
    <?php if ($habis): ?>
        <span class="tombol tombol--sekunder tombol--penuh" aria-disabled="true">Stok habis</span>
    <?php else: ?>
        <a class="tombol tombol--sekunder tombol--penuh" href="/produk/<?= $penyaji->esc(rawurlencode($produk->slug)) ?>">Lihat Detail</a>
    <?php endif; ?>
</div>
