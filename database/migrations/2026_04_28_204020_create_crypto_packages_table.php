<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crypto_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('acquisition_block_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('sequence');
            $table->decimal('quantity', 32, 12);
            $table->decimal('available_quantity', 32, 12);
            $table->decimal('cost_unit_brl', 28, 12);
            $table->decimal('acquisition_total_brl', 18, 2);
            $table->decimal('target_profit_percent', 6, 3);
            $table->enum('status', [
                'available',
                'on_sale',
                'sold',
                'repurchased',
                'closed',
            ])->default('available');
            $table->timestamp('sold_at')->nullable();
            $table->decimal('sale_price_unit_brl', 28, 12)->nullable();
            $table->decimal('gross_profit_brl', 18, 2)->default(0);
            $table->decimal('net_profit_brl', 18, 2)->default(0);
            $table->decimal('accumulated_profit_brl', 18, 2)->default(0);
            $table->timestamps();

            $table->unique(['acquisition_block_id', 'sequence']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crypto_packages');
    }
};
