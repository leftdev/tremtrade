<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('acquisition_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cryptocurrency_id')->constrained()->cascadeOnDelete();
            $table->string('label')->nullable();
            $table->decimal('initial_quantity', 32, 12);
            $table->decimal('available_quantity', 32, 12);
            $table->decimal('cost_unit_brl', 28, 12);
            $table->decimal('cost_total_brl', 18, 2);
            $table->date('acquired_at');
            $table->enum('status', ['active', 'depleted', 'closed'])->default('active');
            $table->decimal('last_sale_profit_brl', 18, 2)->default(0);
            $table->decimal('accumulated_profit_brl', 18, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('acquisition_blocks');
    }
};
