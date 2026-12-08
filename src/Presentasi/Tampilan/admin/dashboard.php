<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var \KadoNusantara\Aplikasi\KasusPenggunaan\Admin\DataDashboard $data */
use KadoNusantara\Domain\Nilai\StatusPesanan;
?>
<h1>Dashboard</h1>

<section aria-labelledby="judul-penjualan" class="admin-bagian">
    <h2 id="judul-penjualan">Ringkasan penjualan</h2>
    <p class="admin-angka-besar"><?= $penyaji->esc($penyaji->rupiah($data->totalPenjualan)) ?></p>
    <p class="teks-redup">Total dari pesanan yang sudah dibayar, diproses, dikirim, dan selesai. Pesanan yang menunggu pembayaran atau dibatalkan tidak dihitung.</p>
</section>

<section aria-labelledby="judul-status" class="admin-bagian">
    <h2 id="judul-status">Jumlah pesanan menurut status</h2>
    <ul class="admin-kartu-status">
        <?php foreach (StatusPesanan::cases() as $status): ?>
            <li>
                <a class="admin-kartu-status__isi" href="/admin/pesanan?status=<?= $penyaji->esc($status->value) ?>">
                    <span class="admin-kartu-status__angka"><?= (int) ($data->jumlahPerStatus[$status->value] ?? 0) ?></span>
                    <?= $penyaji->komponen('lencana_status', ['status' => $status]) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

<section aria-labelledby="judul-menipis" class="admin-bagian">
    <h2 id="judul-menipis">Stok menipis (5 atau kurang)</h2>
    <?php if ($data->stokMenipis === []): ?>
        <p>Tidak ada produk dengan stok menipis. Semua stok aman.</p>
    <?php else: ?>
        <div class="tabel-bungkus">
            <table class="tabel-admin tabel-admin--tumpuk">
                <thead><tr><th scope="col">Produk</th><th scope="col">Kategori</th><th scope="col">Stok</th><th scope="col"><span class="sr-saja">Aksi</span></th></tr></thead>
                <tbody>
                    <?php foreach ($data->stokMenipis as $produk): ?>
                        <tr>
                            <td data-label="Produk"><?= $penyaji->esc($produk->nama) ?></td>
                            <td data-label="Kategori"><?= $penyaji->esc($produk->namaKategori) ?></td>
                            <td data-label="Stok">
                                <?= $produk->stok() ?>
                                <?php if ($produk->stok() === 0): ?><span class="lencana lencana--redup">Habis</span><?php else: ?><span class="lencana lencana--peringatan">Menipis</span><?php endif; ?>
                            </td>
                            <td><a href="/admin/produk/<?= $produk->id ?>/ubah">Ubah stok</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
