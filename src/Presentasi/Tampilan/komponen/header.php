<?php /** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */ ?>
<header class="header-situs">
    <div class="kontainer header-situs__baris">
        <a class="wordmark" href="/"><?= $penyaji->esc($penyaji->namaToko()) ?></a>

        <form class="pencarian" action="/produk" method="get" role="search">
            <label class="sr-saja" for="kolom-cari">Cari produk</label>
            <input class="pencarian__kolom" id="kolom-cari" type="search" name="q" placeholder="Cari nastar, hampers, lilin...">
            <button class="tombol tombol--utama" type="submit">Cari</button>
        </form>

        <nav class="header-situs__aksi" aria-label="Akun dan keranjang">
            <a class="tautan-aksi" href="/keranjang">Keranjang <span class="lencana-angka">0</span></a>
            <a class="tautan-aksi" href="/masuk">Masuk</a>
        </nav>
    </div>
</header>
