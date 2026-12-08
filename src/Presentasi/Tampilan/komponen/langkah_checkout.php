<?php
/**
 * Indikator langkah checkout.
 * @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji
 * @var int $langkah 1..4
 */
$daftar = [1 => 'Keranjang', 2 => 'Pengiriman dan Pembayaran', 3 => 'Bayar', 4 => 'Selesai'];
?>
<nav class="langkah" aria-label="Langkah pemesanan">
    <ol>
        <?php foreach ($daftar as $nomor => $nama): ?>
            <li class="langkah__butir<?= $nomor === $langkah ? ' langkah__butir--aktif' : '' ?><?= $nomor < $langkah ? ' langkah__butir--lewat' : '' ?>"<?= $nomor === $langkah ? ' aria-current="step"' : '' ?>>
                <span class="langkah__nomor"><?= $nomor ?></span>
                <span class="langkah__nama"><?= $penyaji->esc($nama) ?><?= $nomor < $langkah ? '<span class="sr-saja"> (sudah)</span>' : '' ?></span>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
