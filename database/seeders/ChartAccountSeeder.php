<?php

namespace Database\Seeders;

use App\Models\ChartAccount;
use Illuminate\Database\Seeder;

class ChartAccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = $this->accounts();

        foreach ($accounts as $account) {
            ChartAccount::query()->updateOrCreate(
                ['code' => $account['code']],
                $account,
            );
        }
    }

    /** @return array<int, array{code: string, name: string, type: string, allows_entries: bool, description?: string}> */
    private function accounts(): array
    {
        return [
            // ── 1 ACTIVO ─────────────────────────────────────────────────────────
            ['code' => '1', 'name' => 'ACTIVO', 'type' => 'activo', 'allows_entries' => false],
            ['code' => '1.1', 'name' => 'Activo Corriente', 'type' => 'activo', 'allows_entries' => false],
            ['code' => '1.1.01', 'name' => 'Caja', 'type' => 'activo', 'allows_entries' => true, 'description' => 'Efectivo en caja'],
            ['code' => '1.1.02', 'name' => 'Banco Nación – Cuenta Corriente', 'type' => 'activo', 'allows_entries' => true],
            ['code' => '1.1.03', 'name' => 'Cuentas a Cobrar – Clientes', 'type' => 'activo', 'allows_entries' => true, 'description' => 'Deudores por ventas a crédito'],
            ['code' => '1.1.04', 'name' => 'IVA Crédito Fiscal', 'type' => 'activo', 'allows_entries' => true, 'description' => 'IVA soportado en compras'],
            ['code' => '1.1.05', 'name' => 'Percepciones de IIBB a Recuperar', 'type' => 'activo', 'allows_entries' => true],
            ['code' => '1.1.06', 'name' => 'Mercaderías', 'type' => 'activo', 'allows_entries' => true, 'description' => 'Stock de productos para la venta'],
            ['code' => '1.1.07', 'name' => 'Otros Créditos', 'type' => 'activo', 'allows_entries' => true],
            ['code' => '1.1.08', 'name' => 'Gastos Pagados por Adelantado', 'type' => 'activo', 'allows_entries' => true],
            ['code' => '1.2', 'name' => 'Activo No Corriente', 'type' => 'activo', 'allows_entries' => false],
            ['code' => '1.2.01', 'name' => 'Rodados', 'type' => 'activo', 'allows_entries' => true],
            ['code' => '1.2.02', 'name' => 'Muebles y Útiles', 'type' => 'activo', 'allows_entries' => true],
            ['code' => '1.2.03', 'name' => 'Equipos Informáticos', 'type' => 'activo', 'allows_entries' => true],
            ['code' => '1.2.04', 'name' => 'Depreciación Acumulada', 'type' => 'activo', 'allows_entries' => true],

            // ── 2 PASIVO ─────────────────────────────────────────────────────────
            ['code' => '2', 'name' => 'PASIVO', 'type' => 'pasivo', 'allows_entries' => false],
            ['code' => '2.1', 'name' => 'Pasivo Corriente', 'type' => 'pasivo', 'allows_entries' => false],
            ['code' => '2.1.01', 'name' => 'Proveedores', 'type' => 'pasivo', 'allows_entries' => true, 'description' => 'Cuentas a pagar a proveedores'],
            ['code' => '2.1.02', 'name' => 'IVA Débito Fiscal', 'type' => 'pasivo', 'allows_entries' => true, 'description' => 'IVA cobrado en ventas'],
            ['code' => '2.1.03', 'name' => 'Percepciones IIBB a Pagar', 'type' => 'pasivo', 'allows_entries' => true],
            ['code' => '2.1.04', 'name' => 'Retenciones IIBB Recibidas', 'type' => 'pasivo', 'allows_entries' => true],
            ['code' => '2.1.05', 'name' => 'Retenciones Ganancias Recibidas', 'type' => 'pasivo', 'allows_entries' => true],
            ['code' => '2.1.06', 'name' => 'Sueldos y Jornales a Pagar', 'type' => 'pasivo', 'allows_entries' => true],
            ['code' => '2.1.07', 'name' => 'Cargas Sociales a Pagar', 'type' => 'pasivo', 'allows_entries' => true],
            ['code' => '2.1.08', 'name' => 'AFIP – Impuesto a Pagar', 'type' => 'pasivo', 'allows_entries' => true],
            ['code' => '2.1.09', 'name' => 'ARBA / Rentas a Pagar', 'type' => 'pasivo', 'allows_entries' => true],
            ['code' => '2.1.10', 'name' => 'Otros Pasivos Corrientes', 'type' => 'pasivo', 'allows_entries' => true],
            ['code' => '2.2', 'name' => 'Pasivo No Corriente', 'type' => 'pasivo', 'allows_entries' => false],
            ['code' => '2.2.01', 'name' => 'Préstamos Bancarios a LP', 'type' => 'pasivo', 'allows_entries' => true],

            // ── 3 PATRIMONIO NETO ─────────────────────────────────────────────────
            ['code' => '3', 'name' => 'PATRIMONIO NETO', 'type' => 'patrimonio', 'allows_entries' => false],
            ['code' => '3.1', 'name' => 'Capital', 'type' => 'patrimonio', 'allows_entries' => false],
            ['code' => '3.1.01', 'name' => 'Capital Social', 'type' => 'patrimonio', 'allows_entries' => true],
            ['code' => '3.2', 'name' => 'Resultados', 'type' => 'patrimonio', 'allows_entries' => false],
            ['code' => '3.2.01', 'name' => 'Resultados No Asignados', 'type' => 'patrimonio', 'allows_entries' => true],
            ['code' => '3.2.02', 'name' => 'Resultado del Ejercicio', 'type' => 'patrimonio', 'allows_entries' => true],

            // ── 4 INGRESOS ───────────────────────────────────────────────────────
            ['code' => '4', 'name' => 'INGRESOS', 'type' => 'ingreso', 'allows_entries' => false],
            ['code' => '4.1', 'name' => 'Ventas', 'type' => 'ingreso', 'allows_entries' => false],
            ['code' => '4.1.01', 'name' => 'Ventas de Mercaderías', 'type' => 'ingreso', 'allows_entries' => true],
            ['code' => '4.1.02', 'name' => 'Devoluciones sobre Ventas', 'type' => 'ingreso', 'allows_entries' => true],
            ['code' => '4.1.03', 'name' => 'Descuentos sobre Ventas', 'type' => 'ingreso', 'allows_entries' => true],
            ['code' => '4.2', 'name' => 'Otros Ingresos', 'type' => 'ingreso', 'allows_entries' => false],
            ['code' => '4.2.01', 'name' => 'Ingresos Financieros', 'type' => 'ingreso', 'allows_entries' => true],
            ['code' => '4.2.02', 'name' => 'Otros Ingresos Varios', 'type' => 'ingreso', 'allows_entries' => true],

            // ── 5 COSTOS ─────────────────────────────────────────────────────────
            ['code' => '5', 'name' => 'COSTOS', 'type' => 'costo', 'allows_entries' => false],
            ['code' => '5.1', 'name' => 'Costo de Ventas', 'type' => 'costo', 'allows_entries' => false],
            ['code' => '5.1.01', 'name' => 'Costo de Mercaderías Vendidas', 'type' => 'costo', 'allows_entries' => true],

            // ── 6 GASTOS ─────────────────────────────────────────────────────────
            ['code' => '6', 'name' => 'GASTOS', 'type' => 'gasto', 'allows_entries' => false],
            ['code' => '6.1', 'name' => 'Gastos de Comercialización', 'type' => 'gasto', 'allows_entries' => false],
            ['code' => '6.1.01', 'name' => 'Comisiones a Vendedores', 'type' => 'gasto', 'allows_entries' => true],
            ['code' => '6.1.02', 'name' => 'Fletes y Acarreos', 'type' => 'gasto', 'allows_entries' => true],
            ['code' => '6.1.03', 'name' => 'Publicidad y Marketing', 'type' => 'gasto', 'allows_entries' => true],
            ['code' => '6.2', 'name' => 'Gastos de Administración', 'type' => 'gasto', 'allows_entries' => false],
            ['code' => '6.2.01', 'name' => 'Sueldos y Jornales', 'type' => 'gasto', 'allows_entries' => true],
            ['code' => '6.2.02', 'name' => 'Cargas Sociales', 'type' => 'gasto', 'allows_entries' => true],
            ['code' => '6.2.03', 'name' => 'Alquileres', 'type' => 'gasto', 'allows_entries' => true],
            ['code' => '6.2.04', 'name' => 'Servicios Públicos', 'type' => 'gasto', 'allows_entries' => true],
            ['code' => '6.2.05', 'name' => 'Papelería y Útiles de Oficina', 'type' => 'gasto', 'allows_entries' => true],
            ['code' => '6.2.06', 'name' => 'Honorarios Profesionales', 'type' => 'gasto', 'allows_entries' => true],
            ['code' => '6.2.07', 'name' => 'Impuesto sobre los Ingresos Brutos', 'type' => 'gasto', 'allows_entries' => true],
            ['code' => '6.2.08', 'name' => 'Seguros', 'type' => 'gasto', 'allows_entries' => true],
            ['code' => '6.2.09', 'name' => 'Mantenimiento y Reparaciones', 'type' => 'gasto', 'allows_entries' => true],
            ['code' => '6.2.10', 'name' => 'Gastos de Librería y Papelería', 'type' => 'gasto', 'allows_entries' => true],
            ['code' => '6.3', 'name' => 'Gastos Financieros', 'type' => 'gasto', 'allows_entries' => false],
            ['code' => '6.3.01', 'name' => 'Intereses Perdidos', 'type' => 'gasto', 'allows_entries' => true],
            ['code' => '6.3.02', 'name' => 'Diferencia de Cambio', 'type' => 'gasto', 'allows_entries' => true],
            ['code' => '6.3.03', 'name' => 'Comisiones Bancarias', 'type' => 'gasto', 'allows_entries' => true],
        ];
    }
}
