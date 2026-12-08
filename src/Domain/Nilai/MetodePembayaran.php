<?php

declare(strict_types=1);

namespace KadoNusantara\Domain\Nilai;

enum MetodePembayaran: string
{
    case TransferBank = 'transfer_bank';
    case DompetDigital = 'dompet_digital';

    public function label(): string
    {
        return match ($this) {
            self::TransferBank => 'Transfer Bank',
            self::DompetDigital => 'Dompet Digital',
        };
    }
}
