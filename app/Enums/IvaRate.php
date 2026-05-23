<?php

namespace App\Enums;

enum IvaRate: string
{
    case Exento = 'exento';
    case TwentyOne = '21';
    case TenPointFive = '10.5';
    case TwentySeven = '27';
    case TwoPointFive = '2.5';

    public function label(): string
    {
        return match ($this) {
            self::Exento => 'Exento',
            self::TwentyOne => 'IVA 21%',
            self::TenPointFive => 'IVA 10,5%',
            self::TwentySeven => 'IVA 27%',
            self::TwoPointFive => 'IVA 2,5%',
        };
    }

    public function rate(): float
    {
        return match ($this) {
            self::Exento => 0.0,
            self::TwentyOne => 0.21,
            self::TenPointFive => 0.105,
            self::TwentySeven => 0.27,
            self::TwoPointFive => 0.025,
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return array_column(
            array_map(fn (self $e) => ['value' => $e->value, 'label' => $e->label()], self::cases()),
            'label',
            'value',
        );
    }
}
