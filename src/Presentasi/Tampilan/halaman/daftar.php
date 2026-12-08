<?php /** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */ ?>
<section class="kontainer bagian kartu-formulir">
    <h1>Buat akun baru</h1>
    <p class="teks-redup">Sudah punya akun? <a href="/masuk">Masuk di sini</a>.</p>

    <form action="/daftar" method="post" novalidate>
        <?= $penyaji->bidangCsrf() ?>
        <?= $penyaji->komponen('bidang', ['nama' => 'nama', 'label' => 'Nama lengkap', 'nilai' => $penyaji->nilaiLama('nama'), 'autolengkap' => 'name']) ?>
        <?= $penyaji->komponen('bidang', ['nama' => 'email', 'label' => 'Email', 'jenis' => 'email', 'nilai' => $penyaji->nilaiLama('email'), 'autolengkap' => 'email']) ?>
        <?= $penyaji->komponen('bidang', ['nama' => 'telepon', 'label' => 'Nomor telepon', 'jenis' => 'tel', 'nilai' => $penyaji->nilaiLama('telepon'), 'bantuan' => 'Contoh: 081234567890. Dipakai kurir untuk menghubungi Anda.', 'autolengkap' => 'tel']) ?>
        <?= $penyaji->komponen('bidang', ['nama' => 'kata_sandi', 'label' => 'Kata sandi', 'jenis' => 'password', 'bantuan' => 'Minimal 8 karakter.', 'autolengkap' => 'new-password']) ?>
        <?= $penyaji->komponen('bidang', ['nama' => 'kata_sandi_ulang', 'label' => 'Ulangi kata sandi', 'jenis' => 'password', 'autolengkap' => 'new-password']) ?>
        <button class="tombol tombol--utama tombol--penuh" type="submit">Buat Akun</button>
    </form>
</section>
