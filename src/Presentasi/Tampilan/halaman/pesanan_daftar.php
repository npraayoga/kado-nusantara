<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var list<\KadoNusantara\Domain\Entitas\Pesanan> $daftarPesanan */
?>
<div class="kontainer bagian">
    <h1>Pesanan Saya</h1>

    <?php if ($daftarPesanan === []): ?>
        <div class="keadaan-kosong">
            <h2>Belum ada pesanan</h2>
            <p>Pesanan yang Anda buat akan muncul di sini. Mulai dengan memilih kue atau hampers favorit.</p>
            <a class="tombol tombol--utama" href="/produk">Lihat Katalog</a>
        </div>
    <?php else: ?>
        <ul class="daftar-pesanan">
            <?php foreach ($daftarPesanan as $pesanan): ?>
                <li class="kartu-pesanan">
                    <div class="kartu-pesanan__kepala">
                        <a class="kartu-pesanan__kode" href="/pesanan/<?= $penyaji->esc(rawurlencode($pesanan->kodePesanan)) ?>"><?= $penyaji->esc($pesanan->kodePesanan) ?></a>
                        <?= $penyaji->komponen('lencana_status', ['status' => $pesanan->status()]) ?>
                    </div>
                    <p class="teks-redup"><?= $penyaji->esc($penyaji->tanggal($pesanan->dibuatPada)) ?> &middot; <?= $pesanan->jumlahBarang() ?> barang</p>
                    <p class="kartu-pesanan__total"><?= $penyaji->esc($penyaji->rupiah($pesanan->total)) ?></p>
                    <a class="tombol tombol--sekunder tombol--kecil" href="/pesanan/<?= $penyaji->esc(rawurlencode($pesanan->kodePesanan)) ?>">Lihat Detail</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
