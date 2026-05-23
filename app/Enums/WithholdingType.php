<?php

namespace App\Enums;

enum WithholdingType: string
{
    case IibbPercepcion = 'iibb_percepcion';
    case IibbRetencion = 'iibb_retencion';
    case GananciasRetencion = 'ganancias_retencion';
    case SirtacRetencion = 'sirtac_retencion';
    case IvaRetencion = 'iva_retencion';
    case SussRetencion = 'suss_retencion';

    public function label(): string
    {
        return match ($this) {
            self::IibbPercepcion => 'Percepción IIBB',
            self::IibbRetencion => 'Retención IIBB',
            self::GananciasRetencion => 'Retención Ganancias',
            self::SirtacRetencion => 'Retención SIRTAC',
            self::IvaRetencion => 'Retención IVA',
            self::SussRetencion => 'Retención SUSS',
        };
    }

    public function isPercepcion(): bool
    {
        return $this === self::IibbPercepcion;
    }
}
