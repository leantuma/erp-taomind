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
        Schema::create('tax_withholdings', function (Blueprint $table): void {
            $table->id();
            $table->string('type', 64);
            $table->string('province', 64)->nullable();
            $table->decimal('amount', 14, 2);
            $table->decimal('rate', 8, 4)->nullable();
            $table->decimal('base_amount', 14, 2)->nullable();
            $table->date('withholding_date');
            $table->string('certificate_number', 64)->nullable();
            $table->nullableMorphs('subject');
            $table->string('direction', 16)->default('received'); // received (cliente nos retiene) | applied (nosotros retenemos)
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['type', 'withholding_date']);
            $table->index(['direction', 'withholding_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tax_withholdings');
    }
};
