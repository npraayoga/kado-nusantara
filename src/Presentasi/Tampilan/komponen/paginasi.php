<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var int $halaman */
/** @var int $totalHalaman */
/** @var array<string, string|int|null> $parameter parameter katalog tanpa nomor halaman */
if ($totalHalaman <= 1) {
    return;
}
$tautan = static fn (int $nomor): string => $penyaji->urlKatalog($parameter + ['halaman' => $nomor > 1 ? $nomor : null]);

// Tampilkan halaman pertama, terakhir, dan dua halaman di sekitar halaman aktif; sisanya titik-titik.
$nomorTampil = [];
for ($i = 1; $i <= $totalHalaman; $i++) {
    if ($i === 1 || $i === $totalHalaman || abs($i - $halaman) <= 1) {
        $nomorTampil[] = $i;
    }
}
?>
<nav class="paginasi" aria-label="Halaman hasil">
    <?php if ($halaman > 1): ?>
        <a class="paginasi__tautan" href="<?= $penyaji->esc($tautan($halaman - 1)) ?>" rel="prev">Sebelumnya</a>
    <?php endif; ?>
    <?php $terakhir = 0; foreach ($nomorTampil as $nomor): ?>
        <?php if ($nomor - $terakhir > 1): ?><span class="paginasi__titik" aria-hidden="true">&hellip;</span><?php endif; ?>
        <?php if ($nomor === $halaman): ?>
            <span class="paginasi__tautan paginasi__tautan--aktif" aria-current="page"><span class="sr-saja">Halaman </span><?= $nomor ?></span>
        <?php else: ?>
            <a class="paginasi__tautan" href="<?= $penyaji->esc($tautan($nomor)) ?>"><span class="sr-saja">Halaman </span><?= $nomor ?></a>
        <?php endif; ?>
        <?php $terakhir = $nomor; endforeach; ?>
    <?php if ($halaman < $totalHalaman): ?>
        <a class="paginasi__tautan" href="<?= $penyaji->esc($tautan($halaman + 1)) ?>" rel="next">Berikutnya</a>
    <?php endif; ?>
</nav>
