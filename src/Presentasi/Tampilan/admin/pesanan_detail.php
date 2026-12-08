<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var \KadoNusantara\Domain\Entitas\Pesanan $pesanan */
use KadoNusantara\Domain\Nilai\StatusPesanan;

$kodeUrl = rawurlencode($pesanan->kodePesanan);
$pembayaran = $pesanan->pembayaran;
$pilihan = $pesanan->status()->transisiTerbuka();
?>
<nav class="remah-roti" aria-label="Jejak halaman">
    <ol><li><a href="/admin/pesanan">Pesanan</a></li><li aria-current="page"><?= $penyaji->esc($pesanan->kodePesanan) ?></li></ol>
</nav>
<div class="admin-kepala">
    <h1>Pesanan <?= $penyaji->esc($pesanan->kodePesanan) ?></h1>
    <?= $penyaji->komponen('lencana_status', ['status' => $pesanan->status()]) ?>
</div>
<p class="teks-redup">Dibuat <?= $penyaji->esc($penyaji->tanggal($pesanan->dibuatPada)) ?> oleh <?= $penyaji->esc($pesanan->namaPemesan) ?></p>

<div class="tata-keranjang">
    <div>
        <section class="kartu-info" aria-labelledby="judul-item">
            <h2 id="judul-item">Barang</h2>
            <ul class="ringkasan__item">
                <?php foreach ($pesanan->daftarItem as $item): ?>
                    <li>
                        <span><?= $penyaji->esc($item->namaProduk) ?> <span class="teks-redup">&times; <?= $item->jumlah ?> (<?= $penyaji->esc($penyaji->rupiah($item->hargaSatuan)) ?>)</span></span>
                        <span><?= $penyaji->esc($penyaji->rupiah($item->hitungSubtotal())) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <dl class="ringkasan__baris">
                <dt>Subtotal</dt><dd><?= $penyaji->esc($penyaji->rupiah($pesanan->subtotal)) ?></dd>
                <dt>Ongkos kirim (<?= $penyaji->esc($pesanan->metodePengiriman->label()) ?>)</dt><dd><?= $penyaji->esc($penyaji->rupiah($pesanan->ongkosKirim)) ?></dd>
                <dt class="ringkasan__total">Total</dt><dd class="ringkasan__total"><?= $penyaji->esc($penyaji->rupiah($pesanan->total)) ?></dd>
            </dl>
        </section>
        <section class="kartu-info" aria-labelledby="judul-kirim">
            <h2 id="judul-kirim">Pengiriman dan pembayaran</h2>
            <dl class="daftar-detail">
                <dt>Penerima</dt><dd><?= $penyaji->esc($pesanan->namaPenerima) ?> (<?= $penyaji->esc($pesanan->teleponPenerima) ?>)</dd>
                <dt>Alamat</dt><dd><?= nl2br($penyaji->esc($pesanan->alamatPengiriman)) ?></dd>
                <?php if ($pesanan->kartuUcapan !== null): ?><dt>Kartu ucapan</dt><dd><?= nl2br($penyaji->esc($pesanan->kartuUcapan)) ?></dd><?php endif; ?>
                <?php if ($pesanan->nomorResi() !== null): ?><dt>Nomor resi</dt><dd><?= $penyaji->esc($pesanan->nomorResi()) ?></dd><?php endif; ?>
                <dt>Pembayaran</dt><dd><?= $penyaji->esc($pembayaran?->metode->label() ?? '-') ?> &middot; <?= $penyaji->esc($pembayaran?->status()->label() ?? '-') ?>
                    <?php if ($pembayaran?->dibayarPada() !== null): ?>(<?= $penyaji->esc($penyaji->tanggal($pembayaran->dibayarPada())) ?>)<?php endif; ?></dd>
            </dl>
        </section>
    </div>

    <aside>
        <section class="kartu-info" aria-labelledby="judul-ubah">
            <h2 id="judul-ubah">Ubah status</h2>
            <?php if ($pilihan === []): ?>
                <p>Status <strong><?= $penyaji->esc($pesanan->status()->label()) ?></strong> sudah final dan tidak bisa diubah lagi.</p>
            <?php else: ?>
                <form action="/admin/pesanan/<?= $kodeUrl ?>/status" method="post" data-form-status>
                    <?= $penyaji->bidangCsrf() ?>
                    <div class="bidang">
                        <label for="status-baru">Status baru</label>
                        <select class="bidang__isian" id="status-baru" name="status" required>
                            <?php foreach ($pilihan as $opsi): ?>
                                <option value="<?= $penyaji->esc($opsi->value) ?>"><?= $penyaji->esc($opsi->label()) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php if (in_array(StatusPesanan::Dikirim, $pilihan, true)): ?>
                        <div class="bidang" data-bidang-resi>
                            <label for="nomor_resi">Nomor resi <span class="bidang__penanda">(opsional)</span></label>
                            <input class="bidang__isian" id="nomor_resi" name="nomor_resi" type="text" maxlength="40" autocomplete="off">
                        </div>
                    <?php endif; ?>
                    <button class="tombol tombol--utama tombol--penuh" type="submit">Simpan Status</button>
                </form>
                <p class="bidang__bantuan">Alur: Menunggu Pembayaran &rarr; Dibayar &rarr; Diproses &rarr; Dikirim &rarr; Selesai. Pembatalan hanya bisa sampai tahap Diproses dan mengembalikan stok.</p>
            <?php endif; ?>
        </section>
    </aside>
</div>
