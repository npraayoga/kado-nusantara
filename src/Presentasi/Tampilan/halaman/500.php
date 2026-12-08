<?php /** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */ /** @var string|null $rincian */ ?>
<section class="kontainer halaman-galat">
    <p class="halaman-galat__kode">500</p>
    <h1>Terjadi kesalahan di sisi kami</h1>
    <p>Mohon coba lagi beberapa saat lagi.</p>
    <?php if (!empty($rincian)): ?>
        <pre class="halaman-galat__rincian"><?= $penyaji->esc($rincian) ?></pre>
    <?php endif; ?>
    <a class="tombol tombol--utama" href="/">Kembali ke Beranda</a>
</section>
