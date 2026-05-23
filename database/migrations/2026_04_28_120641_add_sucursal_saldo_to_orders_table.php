<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->foreignId('sucursal_id')->nullable()->after('seller_id')->constrained('sucursales')->nullOnDelete();
            $table->decimal('saldo', 14, 2)->default(0)->after('total');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropForeign(['sucursal_id']);
            $table->dropColumn(['sucursal_id', 'saldo']);
        });
    }
};
