<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Layanan;

final class PembuatSlug
{
    public function buat(string $teks): string
    {
        $slug = strtolower(trim($teks));
        $slug = (string) preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-');

        return $slug === '' ? 'produk' : mb_substr($slug, 0, 120);
    }
}
