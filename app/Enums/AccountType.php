<?php

namespace App\Enums;

enum AccountType: string
{
    case Asset = 'activo';
    case Liability = 'pasivo';
    case Equity = 'patrimonio';
    case Revenue = 'ingreso';
    case Cost = 'costo';
    case Expense = 'gasto';

    public function label(): string
    {
        return match ($this) {
            self::Asset => 'Activo',
            self::Liability => 'Pasivo',
            self::Equity => 'Patrimonio Neto',
            self::Revenue => 'Ingreso',
            self::Cost => 'Costo',
            self::Expense => 'Gasto',
        };
    }

    public function normalBalance(): string
    {
        return match ($this) {
            self::Asset, self::Cost, self::Expense => 'debit',
            self::Liability, self::Equity, self::Revenue => 'credit',
        };
    }
}
