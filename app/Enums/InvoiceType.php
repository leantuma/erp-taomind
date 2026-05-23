<?php

namespace App\Enums;

enum InvoiceType: string
{
    case FacturaA = 'FA';
    case FacturaB = 'FB';
    case FacturaC = 'FC';
    case FacturaX = 'FX';
    case NotaCreditoA = 'NCA';
    case NotaCreditoB = 'NCB';
    case NotaCreditoC = 'NCC';
    case NotaDebitoA = 'NDA';
    case NotaDebitoB = 'NDB';
    case NotaDebitoC = 'NDC';
    case ReciboA = 'RA';
    case ReciboB = 'RB';
    case ReciboX = 'RX';

    public function label(): string
    {
        return match ($this) {
            self::FacturaA => 'Factura A',
            self::FacturaB => 'Factura B',
            self::FacturaC => 'Factura C',
            self::FacturaX => 'Factura X (Interno)',
            self::NotaCreditoA => 'Nota de Crédito A',
            self::NotaCreditoB => 'Nota de Crédito B',
            self::NotaCreditoC => 'Nota de Crédito C',
            self::NotaDebitoA => 'Nota de Débito A',
            self::NotaDebitoB => 'Nota de Débito B',
            self::NotaDebitoC => 'Nota de Débito C',
            self::ReciboA => 'Recibo A',
            self::ReciboB => 'Recibo B',
            self::ReciboX => 'Recibo X (Interno)',
        };
    }

    public function isCreditNote(): bool
    {
        return in_array($this, [self::NotaCreditoA, self::NotaCreditoB, self::NotaCreditoC], true);
    }

    public function isDebitNote(): bool
    {
        return in_array($this, [self::NotaDebitoA, self::NotaDebitoB, self::NotaDebitoC], true);
    }

    /** @return self[] */
    public static function forSales(): array
    {
        return [self::FacturaA, self::FacturaB, self::FacturaC, self::FacturaX, self::NotaCreditoA, self::NotaCreditoB, self::NotaCreditoC];
    }

    /** @return self[] */
    public static function forPurchases(): array
    {
        return [self::FacturaA, self::FacturaB, self::FacturaC, self::FacturaX, self::NotaCreditoA, self::NotaCreditoB, self::NotaCreditoC];
    }
}
