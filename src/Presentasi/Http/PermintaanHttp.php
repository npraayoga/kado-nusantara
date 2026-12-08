<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Http;

/** Gambaran permintaan HTTP yang sudah dinormalkan, agar pengendali tidak menyentuh superglobal. */
final class PermintaanHttp
{
    /**
     * @param array<string, mixed> $query
     * @param array<string, mixed> $isi
     */
    public function __construct(
        public readonly string $metode,
        public readonly string $jalur,
        public readonly array $query,
        public readonly array $isi,
        public readonly bool $inginJson,
    ) {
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
        );
    }
}
