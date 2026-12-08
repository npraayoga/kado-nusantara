<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var \KadoNusantara\Domain\Entitas\Produk|null $produk */
/** @var list<\KadoNusantara\Domain\Entitas\Kategori> $daftarKategori */
$baru = $produk === null;
$alamat = $baru ? '/admin/produk/tambah' : '/admin/produk/' . $produk->id . '/ubah';
$kategoriDipilih = $penyaji->nilaiLama('kategori_id', $baru ? '' : (string) $produk->kategoriId);
$galatKategori = $penyaji->galat('kategori_id');
$galatGambar = $penyaji->galat('gambar');
$urlGambar = $baru ? null : $penyaji->urlGambar($produk->gambar);
?>
<nav class="remah-roti" aria-label="Jejak halaman">
    <ol><li><a href="/admin/produk">Produk</a></li><li aria-current="page"><?= $baru ? 'Tambah' : 'Ubah' ?></li></ol>
</nav>
<h1><?= $baru ? 'Tambah Produk' : 'Ubah Produk' ?></h1>

<?php if ($penyaji->semuaGalat() !== []): ?>
    <div class="pesan pesan--galat" role="alert">Ada isian yang perlu diperbaiki. Periksa kolom yang bertanda "Perhatian".</div>
<?php endif; ?>

<form class="admin-form" action="<?= $penyaji->esc($alamat) ?>" method="post" enctype="multipart/form-data" novalidate>
    <?= $penyaji->bidangCsrf() ?>
    <?= $penyaji->komponen('bidang', ['nama' => 'nama', 'label' => 'Nama produk', 'nilai' => $penyaji->nilaiLama('nama', $baru ? '' : $produk->nama)]) ?>

    <div class="bidang<?= $galatKategori !== null ? ' bidang--galat' : '' ?>">
        <label for="kategori_id">Kategori <span class="bidang__penanda">(wajib)</span></label>
        <select class="bidang__isian" id="kategori_id" name="kategori_id" required<?= $galatKategori !== null ? ' aria-invalid="true" aria-describedby="kategori_id-galat"' : '' ?>>
            <option value="">Pilih kategori</option>
            <?php foreach ($daftarKategori as $kategori): ?>
                <option value="<?= $kategori->id ?>"<?= $kategoriDipilih === (string) $kategori->id ? ' selected' : '' ?>><?= $penyaji->esc($kategori->nama) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if ($galatKategori !== null): ?><p class="bidang__galat" id="kategori_id-galat"><?= $penyaji->esc($galatKategori) ?></p><?php endif; ?>
    </div>

    <div class="admin-form__dua">
        <?= $penyaji->komponen('bidang', ['nama' => 'harga', 'label' => 'Harga (Rp)', 'jenis' => 'number', 'nilai' => $penyaji->nilaiLama('harga', $baru ? '' : (string) $produk->harga), 'bantuan' => 'Angka bulat tanpa titik, contoh: 65000.']) ?>
        <?= $penyaji->komponen('bidang', ['nama' => 'stok', 'label' => 'Stok', 'jenis' => 'number', 'nilai' => $penyaji->nilaiLama('stok', $baru ? '' : (string) $produk->stok()), 'bantuan' => 'Jumlah barang yang tersedia saat ini.']) ?>
    </div>

    <?= $penyaji->komponen('bidang', ['nama' => 'deskripsi', 'label' => 'Deskripsi', 'jenis' => 'textarea', 'nilai' => $penyaji->nilaiLama('deskripsi', $baru ? '' : $produk->deskripsi), 'bantuan' => 'Jelaskan isi, ukuran, dan keunggulan produk.']) ?>

    <div class="bidang<?= $galatGambar !== null ? ' bidang--galat' : '' ?>">
        <label for="gambar">Foto produk <span class="bidang__penanda">(opsional)</span></label>
        <p class="bidang__bantuan" id="gambar-bantuan">Format JPG, PNG, atau WebP. Maksimal 2 MB. Rasio 4:3 paling pas.<?= $baru ? '' : ' Kosongkan bila tidak ingin mengganti foto.' ?></p>
        <input class="bidang__isian" id="gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="gambar-bantuan<?= $galatGambar !== null ? ' gambar-galat' : '' ?>" data-pratinjau="pratinjau-gambar">
        <?php if ($galatGambar !== null): ?><p class="bidang__galat" id="gambar-galat"><?= $penyaji->esc($galatGambar) ?></p><?php endif; ?>
        <div class="pratinjau" id="pratinjau-gambar" aria-live="polite">
            <?php if ($urlGambar !== null): ?>
                <img src="<?= $penyaji->esc($urlGambar) ?>" alt="Foto produk saat ini" width="240" height="180">
                <span class="teks-redup">Foto saat ini</span>
            <?php endif; ?>
        </div>
    </div>

    <div class="baris-tombol">
        <button class="tombol tombol--utama" type="submit">Simpan</button>
        <a class="tombol tombol--sekunder" href="/admin/produk">Batal</a>
    </div>
</form>
