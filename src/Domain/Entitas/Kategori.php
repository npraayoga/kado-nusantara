<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Entitas;

final class Kategori
{
    public function __construct(
        public readonly int $id,
        public readonly string $nama,
        public readonly string $slug,
    ) {
    }
}
