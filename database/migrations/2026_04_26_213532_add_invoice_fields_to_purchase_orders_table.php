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
        Schema::table('purchase_orders', function (Blueprint $table): void {
            $table->string('invoice_type', 8)->nullable()->after('order_number');
            $table->string('invoice_number', 32)->nullable()->after('invoice_type');
            $table->decimal('iva_amount', 14, 2)->default(0)->after('tax');
            $table->decimal('net_amount', 14, 2)->default(0)->after('iva_amount');
        });
    }

    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table): void {
            $table->dropColumn(['invoice_type', 'invoice_number', 'iva_amount', 'net_amount']);
        });
    }
};
