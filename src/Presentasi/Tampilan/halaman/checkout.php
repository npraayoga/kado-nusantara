<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var \KadoNusantara\Aplikasi\KasusPenggunaan\Pesanan\DataFormulirCheckout $data */
use KadoNusantara\Domain\Nilai\MetodePembayaran;
use KadoNusantara\Domain\Nilai\MetodePengiriman;

$pilihanPengiriman = $penyaji->nilaiLama('metode_pengiriman', MetodePengiriman::Reguler->value);
$pilihanPembayaran = $penyaji->nilaiLama('metode_pembayaran', MetodePembayaran::TransferBank->value);
$ongkosTerpilih = $data->ongkosKirim[$pilihanPengiriman] ?? $data->ongkosKirim[MetodePengiriman::Reguler->value];
$subtotal = $data->ringkasan->subtotal();
$galatKirim = $penyaji->galat('metode_pengiriman');
$galatBayar = $penyaji->galat('metode_pembayaran');
?>
<div class="kontainer bagian">
    <?= $penyaji->komponen('langkah_checkout', ['langkah' => 2]) ?>
    <h1>Pengiriman dan Pembayaran</h1>

    <?php if ($penyaji->semuaGalat() !== []): ?>
        <div class="pesan pesan--galat" role="alert">Ada isian yang perlu diperbaiki. Periksa kolom yang bertanda "Perhatian" di bawah.</div>
    <?php endif; ?>

    <form class="tata-keranjang" action="/checkout" method="post" novalidate>
        <?= $penyaji->bidangCsrf() ?>
        <div class="formulir-checkout">
            <fieldset class="kelompok">
                <legend>Data penerima</legend>
                <?= $penyaji->komponen('bidang', ['nama' => 'nama_penerima', 'label' => 'Nama penerima', 'nilai' => $penyaji->nilaiLama('nama_penerima', $data->pengguna->nama), 'autolengkap' => 'name']) ?>
                <?= $penyaji->komponen('bidang', ['nama' => 'telepon_penerima', 'label' => 'Nomor telepon penerima', 'jenis' => 'tel', 'nilai' => $penyaji->nilaiLama('telepon_penerima', $data->pengguna->telepon), 'bantuan' => 'Contoh: 081234567890', 'autolengkap' => 'tel']) ?>
                <?= $penyaji->komponen('bidang', ['nama' => 'alamat_pengiriman', 'label' => 'Alamat lengkap', 'jenis' => 'textarea', 'nilai' => $penyaji->nilaiLama('alamat_pengiriman'), 'bantuan' => 'Tulis nama jalan, nomor rumah, kelurahan, kota, dan kode pos.', 'autolengkap' => 'street-address']) ?>
            </fieldset>

            <fieldset class="kelompok">
                <legend>Metode pengiriman <span class="bidang__penanda">(wajib)</span></legend>
                <?php foreach (MetodePengiriman::cases() as $metode): ?>
                    <label class="pilihan">
                        <input type="radio" name="metode_pengiriman" value="<?= $penyaji->esc($metode->value) ?>"
                               data-ongkos="<?= $data->ongkosKirim[$metode->value] ?>"<?= $pilihanPengiriman === $metode->value ? ' checked' : '' ?>>
                        <span class="pilihan__teks">
                            <strong><?= $penyaji->esc($metode->label()) ?></strong>
                            <span><?= $penyaji->esc($penyaji->rupiah($data->ongkosKirim[$metode->value])) ?></span>
                        </span>
                    </label>
                <?php endforeach; ?>
                <?php if ($galatKirim !== null): ?><p class="bidang__galat"><?= $penyaji->esc($galatKirim) ?></p><?php endif; ?>
            </fieldset>

            <fieldset class="kelompok">
                <legend>Metode pembayaran <span class="bidang__penanda">(wajib)</span></legend>
                <?php foreach (MetodePembayaran::cases() as $metode): ?>
                    <label class="pilihan">
                        <input type="radio" name="metode_pembayaran" value="<?= $penyaji->esc($metode->value) ?>"<?= $pilihanPembayaran === $metode->value ? ' checked' : '' ?>>
                        <span class="pilihan__teks">
                            <strong><?= $penyaji->esc($metode->label()) ?></strong>
                            <span><?= $metode === MetodePembayaran::TransferBank ? 'Bayar ke nomor virtual account' : 'Bayar dengan kode QR' ?></span>
                        </span>
                    </label>
                <?php endforeach; ?>
                <p class="bidang__bantuan">Pembayaran di situs ini hanya simulasi, tidak ada uang yang dipindahkan.</p>
                <?php if ($galatBayar !== null): ?><p class="bidang__galat"><?= $penyaji->esc($galatBayar) ?></p><?php endif; ?>
            </fieldset>

            <fieldset class="kelompok">
                <legend>Kartu ucapan</legend>
                <?= $penyaji->komponen('bidang', ['nama' => 'kartu_ucapan', 'label' => 'Pesan untuk penerima', 'jenis' => 'textarea', 'wajib' => false, 'nilai' => $penyaji->nilaiLama('kartu_ucapan'), 'bantuan' => 'Maksimal 200 karakter. Akan dicetak pada kartu dalam paket kado.', 'batas' => 200]) ?>
            </fieldset>
        </div>

        <aside class="ringkasan ringkasan--menempel" aria-labelledby="judul-ringkasan">
            <h2 id="judul-ringkasan">Ringkasan pesanan</h2>
            <ul class="ringkasan__item">
                <?php foreach ($data->ringkasan->baris as $baris): ?>
                    <li>
                        <span><?= $penyaji->esc($baris->produk->nama) ?> <span class="teks-redup">&times; <?= $baris->jumlah ?></span></span>
                        <span><?= $penyaji->esc($penyaji->rupiah($baris->subtotal())) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <dl class="ringkasan__baris">
                <dt>Subtotal</dt><dd><?= $penyaji->esc($penyaji->rupiah($subtotal)) ?></dd>
                <dt>Ongkos kirim</dt><dd data-ringkasan-ongkos><?= $penyaji->esc($penyaji->rupiah($ongkosTerpilih)) ?></dd>
                <dt class="ringkasan__total">Total</dt><dd class="ringkasan__total" data-ringkasan-total data-subtotal="<?= $subtotal ?>"><?= $penyaji->esc($penyaji->rupiah($subtotal + $ongkosTerpilih)) ?></dd>
            </dl>
            <button class="tombol tombol--utama tombol--penuh" type="submit">Buat Pesanan</button>
            <a class="tombol tombol--sekunder tombol--penuh" href="/keranjang">Kembali ke Keranjang</a>
        </aside>
    </form>
</div>
