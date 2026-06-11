<?php

namespace App\Enums;

enum DocumentType: string
{
    case SURAT_JALAN = 'surat_jalan';
    case INVOICE = 'invoice';
    case POD = 'pod';

    public function label(): string
    {
        return match ($this) {
            self::SURAT_JALAN => 'Surat Jalan',
            self::INVOICE => 'Invoice',
            self::POD => 'Bukti Pengiriman',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::SURAT_JALAN => 'info',
            self::INVOICE => 'info',
            self::POD => 'success',
        };
    }

    public function prefix(): string
    {
        return match ($this) {
            self::SURAT_JALAN => 'SJ',
            self::INVOICE => 'INV',
            self::POD => 'POD',
        };
    }
}
