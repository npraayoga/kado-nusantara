<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var string $konten */
/** @var string|null $judul */
/** @var string|null $menuAktif */
$menu = ['dashboard' => ['/admin', 'Dashboard'], 'produk' => ['/admin/produk', 'Produk'], 'pesanan' => ['/admin/pesanan', 'Pesanan']];
$judulHalaman = ($judul ?? 'Pengelola') . ' | Pengelola ' . $penyaji->namaToko();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= $penyaji->esc($judulHalaman) ?></title>
    <link rel="preload" href="<?= $penyaji->aset('fonts/dm-sans-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= $penyaji->aset('css/token.css') ?>">
    <link rel="stylesheet" href="<?= $penyaji->aset('css/dasar.css') ?>">
    <link rel="stylesheet" href="<?= $penyaji->aset('css/komponen.css') ?>">
    <link rel="stylesheet" href="<?= $penyaji->aset('css/halaman/admin.css') ?>">
    <script>document.documentElement.classList.add('js');</script>
</head>
<body class="tubuh-admin">
    <a class="lompat-ke-konten" href="#konten-utama">Lompat ke konten</a>
    <div class="tata-admin">
        <aside class="admin-samping">
            <a class="wordmark" href="/admin">Kado Nusantara <span class="admin-samping__label">Pengelola</span></a>
            <nav aria-label="Menu pengelola">
                <ul class="admin-menu">
                    <?php foreach ($menu as $kunci => [$url, $nama]): ?>
                        <li><a class="admin-menu__tautan<?= ($menuAktif ?? '') === $kunci ? ' admin-menu__tautan--aktif' : '' ?>" href="<?= $url ?>"<?= ($menuAktif ?? '') === $kunci ? ' aria-current="page"' : '' ?>><?= $nama ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <div class="admin-samping__bawah">
                <a class="admin-menu__tautan" href="/">Lihat toko</a>
                <form action="/keluar" method="post">
                    <?= $penyaji->bidangCsrf() ?>
                    <button class="admin-menu__tautan admin-menu__tautan--tombol" type="submit">Keluar</button>
                </form>
            </div>
        </aside>
        <main id="konten-utama" class="admin-isi" tabindex="-1">
            <?= $penyaji->komponen('pesan_kilat') ?>
            <?= $konten ?>
        </main>
    </div>
    <script src="<?= $penyaji->aset('js/formulir.js') ?>" defer></script>
    <script src="<?= $penyaji->aset('js/pratinjau-gambar.js') ?>" defer></script>
</body>
</html>
