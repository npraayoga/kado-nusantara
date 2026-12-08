<?php
/**
 * Pengatur jumlah (- / +). Tanpa JavaScript tetap berupa kolom angka biasa.
 * @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji
 * @var string $id
 * @var int $nilai
 * @var int $maks
 * @var string $label
 */
$minimal ??= 1;
?>
<div class="stepper" data-stepper>
    <label class="stepper__label" for="<?= $penyaji->esc($id) ?>"><?= $penyaji->esc($label) ?></label>
    <div class="stepper__kendali">
        <button class="stepper__tombol" type="button" data-stepper-kurang hidden aria-label="Kurangi jumlah">&minus;</button>
        <input class="stepper__angka" id="<?= $penyaji->esc($id) ?>" name="jumlah" type="number" inputmode="numeric"
               min="<?= $minimal ?>" max="<?= $maks ?>" value="<?= $nilai ?>">
        <button class="stepper__tombol" type="button" data-stepper-tambah hidden aria-label="Tambah jumlah">+</button>
    </div>
</div>
