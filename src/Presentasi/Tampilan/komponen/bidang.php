<?php
/**
 * Satu kolom formulir lengkap: label, kolom isian, bantuan, dan galat.
 * @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji
 * @var string $nama
 * @var string $label
 * @var string $jenis
 */
$jenis ??= 'text';
$wajib ??= true;
$nilai ??= '';
$bantuan ??= null;
$autolengkap ??= null;
$batas ??= null;
$galatKolom = $penyaji->galat($nama);
$idBantuan = $nama . '-bantuan';
$idGalat = $nama . '-galat';
$deskripsi = trim(($bantuan !== null ? $idBantuan . ' ' : '') . ($galatKolom !== null ? $idGalat : ''));
?>
<div class="bidang<?= $galatKolom !== null ? ' bidang--galat' : '' ?>">
    <label for="<?= $penyaji->esc($nama) ?>">
        <?= $penyaji->esc($label) ?>
        <span class="bidang__penanda"><?= $wajib ? '(wajib)' : '(opsional)' ?></span>
    </label>
    <?php if ($bantuan !== null): ?><p class="bidang__bantuan" id="<?= $penyaji->esc($idBantuan) ?>"><?= $penyaji->esc($bantuan) ?></p><?php endif; ?>
    <?php
    $atribut = ($wajib ? 'required ' : '')
        . ($autolengkap !== null ? 'autocomplete="' . $penyaji->esc($autolengkap) . '" ' : '')
        . ($galatKolom !== null ? 'aria-invalid="true" ' : '')
        . ($deskripsi !== '' ? 'aria-describedby="' . $penyaji->esc($deskripsi) . '" ' : '')
        . ($batas !== null ? 'maxlength="' . (int) $batas . '" ' : '');
    ?>
    <?php if ($jenis === 'textarea'): ?>
        <textarea class="bidang__isian bidang__isian--area" id="<?= $penyaji->esc($nama) ?>" name="<?= $penyaji->esc($nama) ?>" rows="3" <?= $atribut ?>><?= $penyaji->esc($nilai) ?></textarea>
    <?php else: ?>
        <input class="bidang__isian" id="<?= $penyaji->esc($nama) ?>" name="<?= $penyaji->esc($nama) ?>"
               type="<?= $penyaji->esc($jenis) ?>" value="<?= $penyaji->esc($jenis === 'password' ? '' : $nilai) ?>" <?= $atribut ?>>
    <?php endif; ?>
    <?php if ($galatKolom !== null): ?>
        <p class="bidang__galat" id="<?= $penyaji->esc($idGalat) ?>"><?= $penyaji->esc($galatKolom) ?></p>
    <?php endif; ?>
</div>
