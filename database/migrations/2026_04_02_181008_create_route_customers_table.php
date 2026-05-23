<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('route_customers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('route_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('visit_order')->default(0);
            $table->timestamps();

            $table->unique(['route_id', 'customer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('route_customers');
    }
};
