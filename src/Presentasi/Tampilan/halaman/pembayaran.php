<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var \KadoNusantara\Domain\Entitas\Pesanan $pesanan */
use KadoNusantara\Domain\Nilai\MetodePembayaran;
use KadoNusantara\Domain\Nilai\StatusPesanan;

$pembayaran = $pesanan->pembayaran;
$sudahBayar = $pembayaran !== null && $pembayaran->apakahBerhasil();
$dibatalkan = $pesanan->status() === StatusPesanan::Dibatalkan;
$kodeUrl = rawurlencode($pesanan->kodePesanan);
?>
<div class="kontainer bagian">
    <?= $penyaji->komponen('langkah_checkout', ['langkah' => $sudahBayar ? 4 : 3]) ?>

    <div class="banner-simulasi" role="note">
        <strong>Mode simulasi.</strong> Halaman ini hanya contoh untuk tugas kuliah. Tidak ada pembayaran sungguhan dan tidak ada uang yang dipindahkan.
    </div>

    <?php if ($sudahBayar): ?>
        <h1>Pembayaran berhasil</h1>
        <p>Terima kasih. Pesanan <strong><?= $penyaji->esc($pesanan->kodePesanan) ?></strong> sudah dibayar dan akan segera diproses.</p>
        <p class="teks-redup">Dibayar pada <?= $pembayaran->dibayarPada() !== null ? $penyaji->esc($penyaji->tanggal($pembayaran->dibayarPada())) : '-' ?></p>
        <div class="baris-tombol">
            <a class="tombol tombol--utama" href="/pesanan/<?= $kodeUrl ?>">Lihat Pesanan</a>
            <a class="tombol tombol--sekunder" href="/produk">Lanjut Belanja</a>
        </div>
    <?php elseif ($dibatalkan): ?>
        <h1>Pesanan dibatalkan</h1>
        <p>Pesanan <strong><?= $penyaji->esc($pesanan->kodePesanan) ?></strong> sudah dibatalkan, jadi tidak bisa dibayar.</p>
        <a class="tombol tombol--utama" href="/produk">Belanja Lagi</a>
    <?php else: ?>
        <h1>Selesaikan pembayaran</h1>
        <p>Pesanan <strong><?= $penyaji->esc($pesanan->kodePesanan) ?></strong> sudah dibuat. Total yang harus dibayar:</p>
        <p class="total-bayar"><?= $penyaji->esc($penyaji->rupiah($pesanan->total)) ?></p>

        <section class="instruksi" aria-labelledby="judul-instruksi">
            <h2 id="judul-instruksi">Cara membayar (contoh)</h2>
            <?php if ($pembayaran?->metode === MetodePembayaran::TransferBank): ?>
                <p>Metode: <strong>Transfer Bank</strong>. Transfer ke nomor virtual account berikut:</p>
                <p class="kode-bayar"><?= $penyaji->esc($pembayaran->kodeReferensi) ?></p>
            <?php else: ?>
                <p>Metode: <strong>Dompet Digital</strong>. Pindai kode QR berikut dengan aplikasi dompet digital Anda:</p>
                <div class="qr-contoh" role="img" aria-label="Kode QR contoh, bukan kode sungguhan"><span>QR contoh</span></div>
                <p class="kode-bayar"><?= $penyaji->esc($pembayaran?->kodeReferensi) ?></p>
            <?php endif; ?>
            <p class="teks-redup">Karena ini simulasi, tekan tombol di bawah untuk menganggap pembayaran sudah diterima.</p>
        </section>

        <div class="baris-tombol">
            <form action="/pembayaran/<?= $kodeUrl ?>/simulasi" method="post">
                <?= $penyaji->bidangCsrf() ?>
                <button class="tombol tombol--utama" type="submit">Simulasikan Pembayaran</button>
            </form>
            <a class="tombol tombol--sekunder" href="/pesanan/<?= $kodeUrl ?>">Lihat Detail Pesanan</a>
        </div>
    <?php endif; ?>
</div>
