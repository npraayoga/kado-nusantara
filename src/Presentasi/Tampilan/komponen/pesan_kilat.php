<?php /** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
$daftarPesan = $penyaji->pesanKilat();
if ($daftarPesan === []) {
    return;
}
$ikon = ['sukses' => 'Berhasil', 'galat' => 'Perhatian', 'info' => 'Info'];
?>
<div class="kontainer">
    <?php foreach ($daftarPesan as $pesan): ?>
        <div class="pesan pesan--<?= $penyaji->esc($pesan['jenis']) ?>" role="<?= $pesan['jenis'] === 'galat' ? 'alert' : 'status' ?>">
            <strong><?= $penyaji->esc($ikon[$pesan['jenis']] ?? 'Info') ?>:</strong>
            <?= $penyaji->esc($pesan['teks']) ?>
        </div>
    <?php endforeach; ?>
</div>
