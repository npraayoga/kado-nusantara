<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var \KadoNusantara\Domain\Entitas\Produk $produk */
$habis = $produk->stok() === 0;
?>
<div class="detail-produk__aksi">
    <?php if ($habis): ?>
        <span class="tombol tombol--sekunder" aria-disabled="true">Stok habis</span>
        <a class="tombol tombol--sekunder" href="/produk">Lihat Produk Lain</a>
    <?php else: ?>
        <form class="detail-produk__form" action="/keranjang/tambah" method="post" data-ajax-keranjang>
            <?= $penyaji->bidangCsrf() ?>
            <input type="hidden" name="produk_id" value="<?= $produk->id ?>">
            <input type="hidden" name="kembali" value="<?= $penyaji->esc($penyaji->urlSaatIni()) ?>">
            <?= $penyaji->komponen('stepper', ['id' => 'jumlah-detail', 'nilai' => 1, 'maks' => $produk->stok(), 'label' => 'Jumlah']) ?>
            <button class="tombol tombol--utama" type="submit">Tambah ke Keranjang</button>
        </form>
    <?php endif; ?>
</div>
