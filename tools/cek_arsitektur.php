<?php

declare(strict_types=1);

/**
 * Cek aturan arsitektur (PRD Bagian 12 dan 16). Jalankan: php tools/cek_arsitektur.php
 * Keluar dengan kode 1 bila ada pelanggaran.
 */

$akar = dirname(__DIR__);
$pelanggaran = [];

// Lapisan => pola yang dilarang muncul di berkas lapisan itu.
$aturan = [
    'Domain' => [
        '#use\s+KadoNusantara\\\\(Aplikasi|Infrastruktur|Presentasi|Bootstrap)\\\\#' => 'Domain tidak boleh mengimpor lapisan lain',
        '#\bPDO\b#' => 'Domain tidak boleh memakai PDO',
        '#\$_(SESSION|GET|POST|SERVER|COOKIE|FILES|REQUEST)\b#' => 'Domain tidak boleh memakai superglobal',
        '#\b(header|http_response_code|setcookie|session_start)\s*\(#' => 'Domain tidak boleh memakai fungsi HTTP/sesi',
    ],
    'Aplikasi' => [
        '#use\s+KadoNusantara\\\\(Infrastruktur|Presentasi|Bootstrap)\\\\#' => 'Aplikasi hanya boleh mengenal Domain dan kontraknya',
        '#\bPDO\b#' => 'Aplikasi tidak boleh memakai PDO',
        '#\$_(SESSION|GET|POST|SERVER|COOKIE|FILES|REQUEST)\b#' => 'Aplikasi tidak boleh memakai superglobal',
    ],
    'Infrastruktur' => [
        '#use\s+KadoNusantara\\\\(Presentasi|Bootstrap)\\\\#' => 'Infrastruktur tidak boleh mengimpor Presentasi/Bootstrap',
    ],
    'Presentasi' => [
        '#use\s+KadoNusantara\\\\(Infrastruktur|Bootstrap)\\\\#' => 'Presentasi tidak boleh mengimpor Infrastruktur/Bootstrap (pakai kontrak Aplikasi)',
        '#\bPDO\b#' => 'Presentasi tidak boleh memakai PDO',
    ],
];

// SQL hanya boleh ada di Infrastruktur/BasisData (kata kunci huruf besar, gaya penulisan proyek).
$polaSql = '#\b(SELECT\s.+\sFROM\s|INSERT\s+INTO\s|UPDATE\s+\w+\s+SET\s|DELETE\s+FROM\s)#s';

$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($akar . '/src', FilesystemIterator::SKIP_DOTS));

foreach ($iterator as $berkas) {
    if (!$berkas->isFile() || $berkas->getExtension() !== 'php') {
        continue;
    }
    $relatif = str_replace('\\', '/', substr($berkas->getPathname(), strlen($akar) + 1));
    $bagian = explode('/', $relatif);
    $lapisan = $bagian[1] ?? '';
    $isi = (string) file_get_contents($berkas->getPathname());

    // Templat tampilan adalah campuran HTML+PHP, jadi dikecualikan dari kewajiban strict_types.
    if (!str_contains($relatif, '/Tampilan/') && !str_contains($isi, 'declare(strict_types=1);')) {
        $pelanggaran[] = "$relatif: tidak memakai declare(strict_types=1)";
    }

    foreach ($aturan[$lapisan] ?? [] as $pola => $pesan) {
        if (preg_match($pola, $isi) === 1) {
            $pelanggaran[] = "$relatif: $pesan";
        }
    }

    if (!str_starts_with($relatif, 'src/Infrastruktur/BasisData/') && preg_match($polaSql, $isi) === 1) {
        $pelanggaran[] = "$relatif: SQL hanya boleh ada di Infrastruktur/BasisData";
    }
}

if ($pelanggaran === []) {
    echo "Cek arsitektur lolos.\n";
    exit(0);
}

echo "Cek arsitektur GAGAL:\n";
foreach ($pelanggaran as $baris) {
    echo " - $baris\n";
}
exit(1);
