<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var \KadoNusantara\Aplikasi\KasusPenggunaan\Keranjang\RingkasanKeranjang $ringkasan */
?>
<div class="kontainer bagian">
    <?= $penyaji->komponen('langkah_checkout', ['langkah' => 1]) ?>
    <h1>Keranjang Belanja</h1>

    <?php foreach ($ringkasan->catatan as $catatan): ?>
        <div class="pesan pesan--info" role="status"><?= $penyaji->esc($catatan) ?></div>
    <?php endforeach; ?>

    <?php if ($ringkasan->apakahKosong()): ?>
        <div class="keadaan-kosong">
            <h2>Keranjang Anda masih kosong</h2>
            <p>Belum ada produk yang dipilih. Lihat katalog untuk mencari kue dan hampers favorit Anda.</p>
            <a class="tombol tombol--utama" href="/produk">Lihat Katalog</a>
        </div>
    <?php else: ?>
        <div class="tata-keranjang">
            <ul class="daftar-keranjang">
                <?php foreach ($ringkasan->baris as $baris): ?>
                    <?php $produk = $baris->produk; $urlGambar = $penyaji->urlGambar($produk->gambar); ?>
                    <li class="baris-keranjang">
                        <a class="baris-keranjang__gambar" href="/produk/<?= $penyaji->esc(rawurlencode($produk->slug)) ?>" tabindex="-1" aria-hidden="true">
                            <?php if ($urlGambar !== null): ?>
                                <img src="<?= $penyaji->esc($urlGambar) ?>" alt="" width="96" height="72" loading="lazy">
                            <?php endif; ?>
                        </a>
                        <div class="baris-keranjang__info">
                            <h2 class="baris-keranjang__nama"><a href="/produk/<?= $penyaji->esc(rawurlencode($produk->slug)) ?>"><?= $penyaji->esc($produk->nama) ?></a></h2>
                            <p class="teks-redup"><?= $penyaji->esc($penyaji->rupiah($produk->harga)) ?> per buah</p>
                            <?php if ($produk->apakahStokMenipis()): ?><p><span class="lencana lencana--peringatan">Stok menipis</span> tersisa <?= $produk->stok() ?></p><?php endif; ?>

                            <form class="baris-keranjang__ubah" action="/keranjang/ubah" method="post" data-ubah-otomatis>
                                <?= $penyaji->bidangCsrf() ?>
                                <input type="hidden" name="produk_id" value="<?= $produk->id ?>">
                                <?= $penyaji->komponen('stepper', ['id' => 'jumlah-' . $produk->id, 'nilai' => $baris->jumlah, 'maks' => $produk->stok(), 'label' => 'Jumlah ' . $produk->nama]) ?>
                                <button class="tombol tombol--sekunder tombol--kecil tanpa-js" type="submit">Perbarui</button>
                            </form>
                        </div>
                        <div class="baris-keranjang__kanan">
                            <p class="baris-keranjang__subtotal"><span class="sr-saja">Subtotal </span><?= $penyaji->esc($penyaji->rupiah($baris->subtotal())) ?></p>
                            <form action="/keranjang/hapus" method="post">
                                <?= $penyaji->bidangCsrf() ?>
                                <input type="hidden" name="produk_id" value="<?= $produk->id ?>">
                                <button class="tautan-aksi tautan-aksi--tombol" type="submit">Hapus<span class="sr-saja"> <?= $penyaji->esc($produk->nama) ?></span></button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>

            <aside class="ringkasan" aria-labelledby="judul-ringkasan">
                <h2 id="judul-ringkasan">Ringkasan</h2>
                <dl class="ringkasan__baris">
                    <dt>Jumlah barang</dt><dd><?= $ringkasan->jumlahItem() ?></dd>
                    <dt>Subtotal</dt><dd><?= $penyaji->esc($penyaji->rupiah($ringkasan->subtotal())) ?></dd>
                </dl>
                <p class="teks-redup">Ongkos kirim dihitung di langkah berikutnya.</p>
                <a class="tombol tombol--utama tombol--penuh" href="/checkout">Lanjut ke Checkout</a>
                <a class="tombol tombol--sekunder tombol--penuh" href="/produk">Tambah Produk Lain</a>
                <form action="/keranjang/kosongkan" method="post" data-konfirmasi="Kosongkan seluruh isi keranjang?">
                    <?= $penyaji->bidangCsrf() ?>
                    <button class="tautan-aksi tautan-aksi--tombol" type="submit">Kosongkan keranjang</button>
                </form>
            </aside>
        </div>
    <?php endif; ?>
</div>
