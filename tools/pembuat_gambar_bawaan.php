<?php

declare(strict_types=1);

/**
 * Membuat ilustrasi SVG bawaan untuk setiap produk dan gambar hero, sebagai pengganti sementara foto asli.
 * Jalankan: php tools/pembuat_gambar_bawaan.php
 *
 * Hasil ditulis ke public/assets/images/produk/{slug}.svg dan hero/beranda.svg. Foto sungguhan (.jpg)
 * dengan nama yang sama otomatis menggantikan ilustrasi ini; tidak ada kode yang perlu diubah.
 */

$akar = dirname(__DIR__);
$konfigurasi = require $akar . '/config/basis_data.php';
$namaDb = getenv('KADO_NAMA_DB');
if (is_string($namaDb) && $namaDb !== '') {
    $konfigurasi['nama_basis_data'] = $namaDb;
}
$pdo = new PDO(
    sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $konfigurasi['host'], $konfigurasi['port'], $konfigurasi['nama_basis_data'], $konfigurasi['charset']),
    $konfigurasi['pengguna'],
    $konfigurasi['kata_sandi'],
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC],
);

// Hanya produk yang berkas gambarnya memakai jalur bawaan (bukan unggahan admin).
$daftar = $pdo->query(
    "SELECT nama, slug, kategori_id FROM produk WHERE gambar LIKE 'assets/images/produk/%' ORDER BY id",
)->fetchAll();

$palet = [
    1 => ['latar' => '#F6E7D8', 'tepi' => '#E9CDB0', 'sorot' => '#C98B4B'],  // kue: krem biskuit
    2 => ['latar' => '#E6EDE3', 'tepi' => '#C3D3BD', 'sorot' => '#6E8F66'],  // minuman: hijau salvia
    3 => ['latar' => '#F4EAE7', 'tepi' => '#E0C6BF', 'sorot' => '#B07A70'],  // perawatan: blush netral
    4 => ['latar' => '#EEE7DA', 'tepi' => '#D2C2A2', 'sorot' => '#8A6B3F'],  // kriya: pasir
    5 => ['latar' => '#FBE8EC', 'tepi' => '#F2C9D3', 'sorot' => '#B8416A'],  // hampers: pink lembut
];

function esc(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES | ENT_XML1, 'UTF-8');
}

/** Variasi warna yang konsisten per produk (hash nama), agar tiap produk terlihat berbeda. */
function variasi(string $slug, array $pilihan): string
{
    return $pilihan[crc32($slug) % count($pilihan)];
}

function motifKue(string $slug, array $p): string
{
    $kue = variasi($slug, ['#D79B52', '#C98B4B', '#E0AC6B', '#B97A3E']);
    $s = '<rect x="290" y="140" width="220" height="44" rx="14" fill="#FFFFFF" stroke="' . $p['sorot'] . '" stroke-width="5"/>';
    $s .= '<rect x="255" y="184" width="290" height="270" rx="44" fill="#FFFFFF" fill-opacity="0.85" stroke="' . $p['sorot'] . '" stroke-width="5"/>';
    $posisi = [[330, 270], [400, 250], [470, 275], [350, 345], [425, 335], [490, 360], [395, 410]];
    foreach ($posisi as $i => [$x, $y]) {
        $s .= '<circle cx="' . $x . '" cy="' . $y . '" r="32" fill="' . $kue . '"/>';
        $s .= '<circle cx="' . ($x - 9) . '" cy="' . ($y - 8) . '" r="4" fill="#FFFFFF" fill-opacity="0.6"/>';
        $s .= '<circle cx="' . ($x + 10) . '" cy="' . ($y + 7) . '" r="3.5" fill="#FFFFFF" fill-opacity="0.6"/>';
    }

    return $s;
}

function motifMinuman(string $slug, array $p): string
{
    $isi = variasi($slug, ['#8A5A3B', '#C98B4B', '#B8416A', '#6E8F66']);
    $s = '<ellipse cx="400" cy="440" rx="190" ry="34" fill="' . $p['tepi'] . '"/>';
    $s .= '<path d="M285 235 H515 L495 395 Q490 430 455 430 H345 Q310 430 305 395 Z" fill="#FFFFFF" fill-opacity="0.9" stroke="' . $p['sorot'] . '" stroke-width="5"/>';
    $s .= '<path d="M300 262 H500 L488 380 Q485 412 455 412 H345 Q315 412 312 380 Z" fill="' . $isi . '" fill-opacity="0.85"/>';
    $s .= '<path d="M515 270 Q580 270 575 335 Q570 385 505 380" fill="none" stroke="' . $p['sorot'] . '" stroke-width="12" stroke-linecap="round"/>';
    foreach ([350, 400, 450] as $x) {
        $s .= '<path d="M' . $x . ' 205 Q' . ($x - 18) . ' 175 ' . $x . ' 150 Q' . ($x + 18) . ' 125 ' . $x . ' 100" fill="none" stroke="' . $p['sorot'] . '" stroke-opacity="0.55" stroke-width="7" stroke-linecap="round"/>';
    }

    return $s;
}

function motifPerawatan(string $slug, array $p): string
{
    $lilin = variasi($slug, ['#F3D9D2', '#E9E1C8', '#DDE6D8', '#E8D6EA']);
    $s = '<rect x="285" y="250" width="230" height="200" rx="26" fill="#FFFFFF" fill-opacity="0.85" stroke="' . $p['sorot'] . '" stroke-width="5"/>';
    $s .= '<rect x="300" y="300" width="200" height="135" rx="14" fill="' . $lilin . '"/>';
    $s .= '<path d="M400 190 Q440 235 400 275 Q360 235 400 190 Z" fill="#E8A33D"/>';
    $s .= '<path d="M400 218 Q418 242 400 262 Q382 242 400 218 Z" fill="#FFE29A"/>';
    $s .= '<rect x="396" y="268" width="8" height="34" rx="3" fill="' . $p['sorot'] . '"/>';
    $s .= '<rect x="545" y="380" width="150" height="70" rx="22" fill="' . $lilin . '" stroke="' . $p['sorot'] . '" stroke-width="5" transform="rotate(-8 620 415)"/>';
    $s .= '<rect x="105" y="395" width="140" height="56" rx="20" fill="#FFFFFF" fill-opacity="0.85" stroke="' . $p['sorot'] . '" stroke-width="5" transform="rotate(6 175 423)"/>';

    return $s;
}

function motifKriya(string $slug, array $p): string
{
    $daun = variasi($slug, ['#6E8F66', '#587A57', '#7C9A6B']);
    $s = '<circle cx="400" cy="300" r="150" fill="none" stroke="' . $p['tepi'] . '" stroke-width="40"/>';
    for ($i = 0; $i < 16; $i++) {
        $sudut = $i * 22.5;
        $s .= '<ellipse cx="400" cy="150" rx="17" ry="40" fill="' . $daun . '" transform="rotate(' . $sudut . ' 400 300)"/>';
    }
    for ($i = 0; $i < 8; $i++) {
        $sudut = $i * 45 + 11;
        $s .= '<circle cx="400" cy="160" r="9" fill="#B8416A" transform="rotate(' . $sudut . ' 400 300)"/>';
    }
    $s .= '<path d="M355 430 L400 395 L445 430 L400 470 Z" fill="#B8416A"/><circle cx="400" cy="432" r="14" fill="#9C3157"/>';

    return $s;
}

function motifHampers(string $slug, array $p): string
{
    $pita = variasi($slug, ['#B8416A', '#9C3157', '#C25579']);
    $s = '<rect x="215" y="250" width="370" height="60" rx="12" fill="#FFFFFF" fill-opacity="0.95" stroke="' . $p['sorot'] . '" stroke-width="5"/>';
    $s .= '<rect x="235" y="310" width="330" height="170" rx="12" fill="#FFFFFF" fill-opacity="0.85" stroke="' . $p['sorot'] . '" stroke-width="5"/>';
    $s .= '<rect x="372" y="250" width="56" height="230" fill="' . $pita . '"/>';
    $s .= '<path d="M400 250 Q330 150 295 210 Q270 255 400 250 Z" fill="' . $pita . '"/>';
    $s .= '<path d="M400 250 Q470 150 505 210 Q530 255 400 250 Z" fill="' . $pita . '"/>';
    $s .= '<circle cx="400" cy="248" r="18" fill="#9C3157"/>';

    return $s;
}

$motif = [1 => 'motifKue', 2 => 'motifMinuman', 3 => 'motifPerawatan', 4 => 'motifKriya', 5 => 'motifHampers'];
$folder = $akar . '/public/assets/images/produk';
@mkdir($folder, 0755, true);

foreach ($daftar as $baris) {
    $kat = (int) $baris['kategori_id'];
    $p = $palet[$kat];
    $isi = $motif[$kat]($baris['slug'], $p);

    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="800" height="600" role="img" aria-label="Ilustrasi ' . esc($baris['nama']) . '">'
        . '<rect width="800" height="600" fill="' . $p['latar'] . '"/>'
        . '<circle cx="690" cy="110" r="150" fill="' . $p['tepi'] . '" fill-opacity="0.55"/>'
        . '<circle cx="90" cy="360" r="110" fill="' . $p['tepi'] . '" fill-opacity="0.4"/>'
        . $isi . '</svg>';
    file_put_contents($folder . '/' . $baris['slug'] . '.svg', $svg);
}

// Hero: ilustrasi lebar dengan motif di sisi kanan; teks hero berada di sisi kiri halaman.
$hero = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1600 420" preserveAspectRatio="xMaxYMid slice">'
    . '<rect width="1600" height="420" fill="#FBE8EC"/>'
    . '<circle cx="1330" cy="60" r="230" fill="#F4D3DB" fill-opacity="0.7"/>'
    . '<circle cx="1020" cy="440" r="150" fill="#F4D3DB" fill-opacity="0.55"/>'
    . '<g transform="translate(850 44) scale(0.7)">' . motifHampers('hero', $palet[5]) . '</g>'
    . '<g transform="translate(1177 108) scale(0.6)">' . motifKue('hero-kue', $palet[1]) . '</g>'
    . '</svg>';
@mkdir($akar . '/public/assets/images/hero', 0755, true);
file_put_contents($akar . '/public/assets/images/hero/beranda.svg', $hero);

echo 'Selesai: ' . count($daftar) . " ilustrasi produk + 1 hero.\n";
