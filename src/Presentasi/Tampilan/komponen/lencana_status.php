<?php
/** @var \KadoNusantara\Presentasi\Penyaji\PenyajiTampilan $penyaji */
/** @var \KadoNusantara\Domain\Nilai\StatusPesanan $status */
?>
<span class="lencana <?= $penyaji->esc($penyaji->kelasStatus($status)) ?>"><?= $penyaji->esc($status->label()) ?></span>
