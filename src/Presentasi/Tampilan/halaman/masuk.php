<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var string $lanjut */
$galatUmum = $penyaji->galat('umum');
$alamat = '/masuk' . ($lanjut === '' ? '' : '?lanjut=' . rawurlencode($lanjut));
?>
<section class="kontainer bagian kartu-formulir">
    <h1>Masuk ke akun Anda</h1>
    <p class="teks-redup">Belum punya akun? <a href="/daftar">Buat akun baru</a>.</p>

    <?php if ($galatUmum !== null): ?>
        <div class="pesan pesan--galat" role="alert"><strong>Gagal masuk:</strong> <?= $penyaji->esc($galatUmum) ?></div>
    <?php endif; ?>

    <form action="<?= $penyaji->esc($alamat) ?>" method="post" novalidate>
        <?= $penyaji->bidangCsrf() ?>
        <input type="hidden" name="lanjut" value="<?= $penyaji->esc($lanjut) ?>">
        <?= $penyaji->komponen('bidang', ['nama' => 'email', 'label' => 'Email', 'jenis' => 'email', 'nilai' => $penyaji->nilaiLama('email'), 'autolengkap' => 'email']) ?>
        <?= $penyaji->komponen('bidang', ['nama' => 'kata_sandi', 'label' => 'Kata sandi', 'jenis' => 'password', 'autolengkap' => 'current-password']) ?>
        <button class="tombol tombol--utama tombol--penuh" type="submit">Masuk</button>
    </form>
</section>
