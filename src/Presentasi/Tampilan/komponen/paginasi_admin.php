<?php
/**
 * Paginasi generik untuk daftar admin.
 * @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji
 * @var int $halaman
 * @var int $totalHalaman
 * @var array<string, string|int|null> $parameter
 * @var string $dasarUrl
 */
if ($totalHalaman <= 1) {
    return;
}
$tautan = static function (int $nomor) use ($parameter, $dasarUrl): string {
    $bersih = array_filter($parameter + ['halaman' => $nomor > 1 ? $nomor : null], static fn ($n): bool => $n !== null && $n !== '');

    return $dasarUrl . ($bersih === [] ? '' : '?' . http_build_query($bersih));
};
?>
<nav class="paginasi" aria-label="Halaman hasil">
    <?php if ($halaman > 1): ?><a class="paginasi__tautan" href="<?= $penyaji->esc($tautan($halaman - 1)) ?>" rel="prev">Sebelumnya</a><?php endif; ?>
    <span class="paginasi__tautan paginasi__tautan--aktif" aria-current="page">Halaman <?= $halaman ?> dari <?= $totalHalaman ?></span>
    <?php if ($halaman < $totalHalaman): ?><a class="paginasi__tautan" href="<?= $penyaji->esc($tautan($halaman + 1)) ?>" rel="next">Berikutnya</a><?php endif; ?>
</nav>
