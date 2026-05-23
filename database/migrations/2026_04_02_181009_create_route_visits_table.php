<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('route_visits', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('route_customer_id')->constrained()->cascadeOnDelete();
            $table->date('visit_date');
            $table->timestamp('visited_at')->nullable();
            $table->string('status', 32)->default('pending'); // pending, visited, not_attended
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('route_visits');
    }
};
