<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var \KadoNusantara\Domain\Entitas\Pesanan $pesanan */
use KadoNusantara\Domain\Nilai\StatusPesanan;

$kodeUrl = rawurlencode($pesanan->kodePesanan);
$pembayaran = $pesanan->pembayaran;
?>
<div class="kontainer bagian">
    <nav class="remah-roti" aria-label="Jejak halaman">
        <ol>
            <li><a href="/">Beranda</a></li>
            <li><a href="/pesanan">Pesanan Saya</a></li>
            <li aria-current="page"><?= $penyaji->esc($pesanan->kodePesanan) ?></li>
        </ol>
    </nav>

    <div class="bagian__kepala">
        <h1>Pesanan <?= $penyaji->esc($pesanan->kodePesanan) ?></h1>
        <?= $penyaji->komponen('lencana_status', ['status' => $pesanan->status()]) ?>
    </div>

    <div class="tata-keranjang">
        <div>
            <section class="kartu-info" aria-labelledby="judul-item">
                <h2 id="judul-item">Barang yang dipesan</h2>
                <ul class="ringkasan__item">
                    <?php foreach ($pesanan->daftarItem as $item): ?>
                        <li>
                            <span><?= $penyaji->esc($item->namaProduk) ?>
                                <span class="teks-redup">&times; <?= $item->jumlah ?> (<?= $penyaji->esc($penyaji->rupiah($item->hargaSatuan)) ?>)</span></span>
                            <span><?= $penyaji->esc($penyaji->rupiah($item->hitungSubtotal())) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <dl class="ringkasan__baris">
                    <dt>Subtotal</dt><dd><?= $penyaji->esc($penyaji->rupiah($pesanan->subtotal)) ?></dd>
                    <dt>Ongkos kirim</dt><dd><?= $penyaji->esc($penyaji->rupiah($pesanan->ongkosKirim)) ?></dd>
                    <dt class="ringkasan__total">Total</dt><dd class="ringkasan__total"><?= $penyaji->esc($penyaji->rupiah($pesanan->total)) ?></dd>
                </dl>
            </section>

            <section class="kartu-info" aria-labelledby="judul-pengiriman">
                <h2 id="judul-pengiriman">Pengiriman</h2>
                <dl class="daftar-detail">
                    <dt>Penerima</dt><dd><?= $penyaji->esc($pesanan->namaPenerima) ?> (<?= $penyaji->esc($pesanan->teleponPenerima) ?>)</dd>
                    <dt>Alamat</dt><dd><?= nl2br($penyaji->esc($pesanan->alamatPengiriman)) ?></dd>
                    <dt>Metode</dt><dd><?= $penyaji->esc($pesanan->metodePengiriman->label()) ?></dd>
                    <?php if ($pesanan->nomorResi() !== null): ?><dt>Nomor resi</dt><dd><?= $penyaji->esc($pesanan->nomorResi()) ?></dd><?php endif; ?>
                    <?php if ($pesanan->kartuUcapan !== null): ?><dt>Kartu ucapan</dt><dd><?= nl2br($penyaji->esc($pesanan->kartuUcapan)) ?></dd><?php endif; ?>
                </dl>
            </section>
        </div>

        <aside>
            <section class="kartu-info" aria-labelledby="judul-bayar">
                <h2 id="judul-bayar">Pembayaran</h2>
                <dl class="daftar-detail">
                    <dt>Metode</dt><dd><?= $penyaji->esc($pembayaran?->metode->label() ?? '-') ?></dd>
                    <dt>Status</dt><dd><?= $penyaji->esc($pembayaran?->status()->label() ?? '-') ?></dd>
                </dl>
                <?php if ($pesanan->status() === StatusPesanan::MenungguPembayaran): ?>
                    <a class="tombol tombol--utama tombol--penuh" href="/pembayaran/<?= $kodeUrl ?>">Bayar Sekarang</a>
                <?php endif; ?>
            </section>

            <section class="kartu-info" aria-labelledby="judul-riwayat">
                <h2 id="judul-riwayat">Riwayat singkat</h2>
                <ol class="riwayat">
                    <li><strong>Pesanan dibuat</strong><br><span class="teks-redup"><?= $penyaji->esc($penyaji->tanggal($pesanan->dibuatPada)) ?></span></li>
                    <?php if ($pembayaran?->dibayarPada() !== null): ?>
                        <li><strong>Pembayaran diterima</strong><br><span class="teks-redup"><?= $penyaji->esc($penyaji->tanggal($pembayaran->dibayarPada())) ?></span></li>
                    <?php endif; ?>
                    <?php if ($pesanan->diperbaruiPada > $pesanan->dibuatPada): ?>
                        <li><strong>Status: <?= $penyaji->esc($pesanan->status()->label()) ?></strong><br><span class="teks-redup"><?= $penyaji->esc($penyaji->tanggal($pesanan->diperbaruiPada)) ?></span></li>
                    <?php endif; ?>
                </ol>
            </section>

            <?php if ($pesanan->bisaDibatalkan(false)): ?>
                <form action="/pesanan/<?= $kodeUrl ?>/batal" method="post" data-konfirmasi="Batalkan pesanan ini? Stok produk akan dikembalikan.">
                    <?= $penyaji->bidangCsrf() ?>
                    <button class="tombol tombol--bahaya tombol--penuh" type="submit">Batalkan Pesanan</button>
                </form>
            <?php endif; ?>
        </aside>
    </div>
</div>
