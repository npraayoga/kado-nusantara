<?php

declare(strict_types=1);

namespace KadoNusantara\Presentasi\Http;

final class ResponsHttp
{
    /** @param array<string, string> $header */
    public function __construct(
        private readonly string $isi,
        private readonly int $kodeStatus = 200,
        private readonly array $header = [],
    ) {
    }

    public static function html(string $isi, int $kodeStatus = 200): self
    {
        return new self($isi, $kodeStatus, ['Content-Type' => 'text/html; charset=utf-8']);
    }

    /** @param array<string, mixed> $data */
    public static function json(array $data, int $kodeStatus = 200): self
    {
        return new self(
            json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
            $kodeStatus,
            ['Content-Type' => 'application/json; charset=utf-8'],
        );
    }

    public static function alihkan(string $tujuan, int $kodeStatus = 303): self
    {
        return new self('', $kodeStatus, ['Location' => $tujuan]);
    }

    public function kirim(): void
    {
        http_response_code($this->kodeStatus);
        foreach ($this->header as $nama => $nilai) {
            header($nama . ': ' . $nilai);
        }
        header('X-Content-Type-Options: nosniff');
        echo $this->isi;
    }
}
