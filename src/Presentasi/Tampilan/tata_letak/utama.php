<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var string $konten */
/** @var string|null $judul */
$judulHalaman = isset($judul) ? $judul . ' | ' . $penyaji->namaToko() : $penyaji->namaToko();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $penyaji->esc($judulHalaman) ?></title>
    <link rel="preload" href="<?= $penyaji->aset('fonts/dm-sans-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= $penyaji->aset('css/token.css') ?>">
    <link rel="stylesheet" href="<?= $penyaji->aset('css/dasar.css') ?>">
    <link rel="stylesheet" href="<?= $penyaji->aset('css/komponen.css') ?>">
    <script>document.documentElement.classList.add('js');</script>
</head>
<body>
    <a class="lompat-ke-konten" href="#konten-utama">Lompat ke konten</a>
    <?= $penyaji->komponen('header') ?>
    <main id="konten-utama" tabindex="-1">
        <?= $penyaji->komponen('pesan_kilat') ?>
        <?= $konten ?>
    </main>
    <?= $penyaji->komponen('footer') ?>
    <div class="wadah-toast" id="wadah-toast" aria-live="polite" aria-atomic="true"></div>
    <script src="<?= $penyaji->aset('js/toast.js') ?>" defer></script>
    <script src="<?= $penyaji->aset('js/keranjang.js') ?>" defer></script>
    <script src="<?= $penyaji->aset('js/stepper.js') ?>" defer></script>
    <script src="<?= $penyaji->aset('js/formulir.js') ?>" defer></script>
    <script src="<?= $penyaji->aset('js/menu.js') ?>" defer></script>
    <script src="<?= $penyaji->aset('js/filter.js') ?>" defer></script>
    <script src="<?= $penyaji->aset('js/kata-sandi.js') ?>" defer></script>
</body>
</html>
