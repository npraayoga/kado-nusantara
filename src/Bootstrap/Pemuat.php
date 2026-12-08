<?php

declare(strict_types=1);

namespace KadoNusantara\Bootstrap;

/**
 * Autoload PSR-4 manual (tanpa Composer): KadoNusantara\Foo\Bar -> src/Foo/Bar.php.
 */
final class Pemuat
{
    private const AWALAN = 'KadoNusantara\\';

    public static function daftarkan(string $folderSumber): void
    {
        spl_autoload_register(static function (string $kelas) use ($folderSumber): void {
            if (!str_starts_with($kelas, self::AWALAN)) {
                return;
            }
            $jalurRelatif = str_replace('\\', '/', substr($kelas, strlen(self::AWALAN)));
            $berkas = $folderSumber . '/' . $jalurRelatif . '.php';
            if (is_file($berkas)) {
                require $berkas;
            }
        });
    }
}
