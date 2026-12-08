<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Rute;

/** Mencocokkan metode + jalur dengan daftar rute; tidak tahu apa pun soal pengendali. */
final class Perute
{
    /** @param list<array{0: string, 1: string, 2: class-string, 3: string, 4?: list<class-string>}> $daftarRute */
    public function __construct(private readonly array $daftarRute)
    {
    }

    public function cocokkan(string $metode, string $jalur): ?HasilRute
    {
        foreach ($this->daftarRute as $rute) {
            [$metodeRute, $pola, $kelas, $metodePengendali] = $rute;
            if ($metodeRute !== $metode) {
                continue;
            }
            if (preg_match($this->polaKeRegex($pola), $jalur, $cocok) !== 1) {
                continue;
            }
            $parameter = array_filter($cocok, 'is_string', ARRAY_FILTER_USE_KEY);

            return new HasilRute($kelas, $metodePengendali, $parameter, $rute[4] ?? []);
        }

        return null;
    }

    private function polaKeRegex(string $pola): string
    {
        $regex = preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pola);

        return '#^' . $regex . '$#';
    }
}
