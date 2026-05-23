<?php

namespace App\Enums;

enum JournalEntryStatus: string
{
    case Draft = 'borrador';
    case Posted = 'asentado';
    case Cancelled = 'anulado';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Borrador',
            self::Posted => 'Asentado',
            self::Cancelled => 'Anulado',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Draft => 'yellow',
            self::Posted => 'green',
            self::Cancelled => 'red',
        };
    }
}
