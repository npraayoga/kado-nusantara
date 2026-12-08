<?php /** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
$identitas = $penyaji->identitas();
$jumlahKeranjang = $penyaji->jumlahKeranjang();
$kataCari = is_string($_GET['q'] ?? null) ? $_GET['q'] : '';
?>
<header class="header-situs">
    <div class="kontainer header-situs__baris">
        <a class="wordmark" href="/"><?= $penyaji->esc($penyaji->namaToko()) ?></a>

        <nav class="header-situs__aksi" aria-label="Keranjang dan akun">
            <a class="tautan-aksi" href="/keranjang">
                Keranjang
                <span class="lencana-angka" data-jumlah-keranjang><?= $jumlahKeranjang ?></span>
            </a>
            <?php if ($identitas === null): ?>
                <a class="tautan-aksi" href="/masuk">Masuk</a>
                <a class="tombol tombol--sekunder tombol--kecil" href="/daftar">Daftar</a>
            <?php else: ?>
                <?php if ($identitas->apakahAdmin()): ?>
                    <a class="tautan-aksi" href="/admin">Pengelola</a>
                <?php endif; ?>
                <a class="tautan-aksi" href="/pesanan">Pesanan Saya</a>
                <span class="sapaan">Halo, <?= $penyaji->esc($penyaji->namaDepan()) ?></span>
                <form action="/keluar" method="post" class="form-sebaris">
                    <?= $penyaji->bidangCsrf() ?>
                    <button type="submit" class="tautan-aksi tautan-aksi--tombol">Keluar</button>
                </form>
            <?php endif; ?>
        </nav>

        <form class="pencarian" action="/produk" method="get" role="search">
            <label class="sr-saja" for="kolom-cari">Cari produk</label>
            <input class="pencarian__kolom" id="kolom-cari" type="search" name="q" maxlength="100"
                   placeholder="Cari nastar, hampers..." value="<?= $penyaji->esc($kataCari) ?>">
            <button class="tombol tombol--utama" type="submit">Cari</button>
        </form>
    </div>

    <div class="nav-kategori">
        <div class="kontainer">
            <button class="nav-kategori__tombol" type="button" aria-expanded="false" aria-controls="daftar-kategori" hidden>Menu</button>
            <nav aria-label="Kategori produk">
                <ul class="nav-kategori__daftar" id="daftar-kategori">
                    <li><a href="/produk">Semua Produk</a></li>
                    <?php foreach ($penyaji->kategoriNavigasi() as $kategori): ?>
                        <li><a href="<?= $penyaji->esc($penyaji->urlKatalog(['kategori' => $kategori->slug])) ?>"><?= $penyaji->esc($kategori->nama) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </div>
    </div>
</header>
