<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Http;

use KadoNusantara\Aplikasi\Kontrak\BerkasUnggahan;

/** Gambaran permintaan HTTP yang sudah dinormalkan, agar pengendali tidak menyentuh superglobal. */
final class PermintaanHttp
{
    /**
     * @param array<string, mixed> $query
     * @param array<string, mixed> $isi
     * @param array<string, mixed> $berkas
     */
    public function __construct(
        public readonly string $metode,
        public readonly string $jalur,
        public readonly array $query,
        public readonly array $isi,
        public readonly bool $inginJson,
        public readonly array $berkas = [],
    ) {
    }

    public function nilaiQuery(string $kunci): string
    {
        $nilai = $this->query[$kunci] ?? '';

        return is_string($nilai) ? trim($nilai) : '';
    }

    /** Berkas unggahan pada kolom $kunci; null bila tidak ada berkas yang dipilih. */
    public function berkasUnggahan(string $kunci): ?BerkasUnggahan
    {
        $data = $this->berkas[$kunci] ?? null;
        if (!is_array($data) || !isset($data['error']) || is_array($data['error'])) {
            return null;
        }
        if ((int) $data['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        return new BerkasUnggahan(
            (string) ($data['tmp_name'] ?? ''),
            (string) ($data['name'] ?? ''),
            (int) ($data['size'] ?? 0),
            (int) $data['error'],
        );
    }

    public function nilaiIsi(string $kunci): string
    {
        $nilai = $this->isi[$kunci] ?? '';

        return is_string($nilai) ? trim($nilai) : '';
    }

    /** URL penuh (jalur + query) untuk dipakai sebagai tujuan kembali setelah login. */
    public function urlSaatIni(): string
    {
        return $this->jalur . ($this->query === [] ? '' : '?' . http_build_query($this->query));
    }

    public static function dariGlobal(): self
    {
        $jalur = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $jalur = is_string($jalur) && $jalur !== '' ? rawurldecode($jalur) : '/';
        if ($jalur !== '/') {
            $jalur = rtrim($jalur, '/');
        }

        return new self(
            strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'),
            $jalur,
            $_GET,
            $_POST,
            str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json'),
            $_FILES,
        );
    }
}
