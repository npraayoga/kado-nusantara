<?php /** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */ /** @var string|null $pesan */ ?>
<section class="kontainer halaman-galat">
    <p class="halaman-galat__kode">403</p>
    <h1>Akses ditolak</h1>
    <p><?= $penyaji->esc($pesan ?? 'Akun Anda tidak memiliki izin untuk membuka halaman ini.') ?></p>
    <a class="tombol tombol--utama" href="/">Kembali ke Beranda</a>
</section>
