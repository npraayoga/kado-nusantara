<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var \KadoNusantara\Domain\Nilai\HalamanPesanan $hasil */
/** @var \KadoNusantara\Domain\Nilai\StatusPesanan|null $status */
/** @var string|null $kataKunci */
use KadoNusantara\Domain\Nilai\StatusPesanan;

$dasar = ['q' => $kataKunci, 'status' => $status?->value];
?>
<h1>Kelola Pesanan</h1>

<form class="admin-filter" action="/admin/pesanan" method="get" role="search">
    <div class="bidang">
        <label for="f-kode">Cari kode pesanan</label>
        <input class="bidang__isian" id="f-kode" name="q" type="search" placeholder="Contoh: KN-20261201" value="<?= $penyaji->esc($kataKunci) ?>">
    </div>
    <div class="bidang">
        <label for="f-status">Status</label>
        <select class="bidang__isian" id="f-status" name="status">
            <option value="">Semua status</option>
            <?php foreach (StatusPesanan::cases() as $opsi): ?>
                <option value="<?= $penyaji->esc($opsi->value) ?>"<?= $opsi === $status ? ' selected' : '' ?>><?= $penyaji->esc($opsi->label()) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="admin-filter__tombol"><button class="tombol tombol--sekunder" type="submit">Terapkan</button></div>
</form>

<p class="teks-redup" role="status"><?= $hasil->totalPesanan ?> pesanan</p>

<?php if ($hasil->daftarPesanan === []): ?>
    <div class="keadaan-kosong"><h2>Tidak ada pesanan</h2><p>Belum ada pesanan yang cocok dengan penyaring ini.</p></div>
<?php else: ?>
    <div class="tabel-bungkus">
        <table class="tabel-admin tabel-admin--tumpuk">
            <thead><tr><th scope="col">Kode</th><th scope="col">Tanggal</th><th scope="col">Pemesan</th><th scope="col">Total</th><th scope="col">Status</th><th scope="col"><span class="sr-saja">Aksi</span></th></tr></thead>
            <tbody>
                <?php foreach ($hasil->daftarPesanan as $pesanan): ?>
                    <tr>
                        <td data-label="Kode"><a href="/admin/pesanan/<?= $penyaji->esc(rawurlencode($pesanan->kodePesanan)) ?>"><strong><?= $penyaji->esc($pesanan->kodePesanan) ?></strong></a></td>
                        <td data-label="Tanggal"><?= $penyaji->esc($penyaji->tanggal($pesanan->dibuatPada)) ?></td>
                        <td data-label="Pemesan"><?= $penyaji->esc($pesanan->namaPemesan) ?></td>
                        <td data-label="Total"><?= $penyaji->esc($penyaji->rupiah($pesanan->total)) ?></td>
                        <td data-label="Status"><?= $penyaji->komponen('lencana_status', ['status' => $pesanan->status()]) ?></td>
                        <td><a class="tombol tombol--sekunder tombol--kecil" href="/admin/pesanan/<?= $penyaji->esc(rawurlencode($pesanan->kodePesanan)) ?>">Detail<span class="sr-saja"> <?= $penyaji->esc($pesanan->kodePesanan) ?></span></a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?= $penyaji->komponen('paginasi_admin', ['halaman' => $hasil->halaman, 'totalHalaman' => $hasil->totalHalaman(), 'parameter' => $dasar, 'dasarUrl' => '/admin/pesanan']) ?>
<?php endif; ?>
