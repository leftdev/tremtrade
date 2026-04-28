<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trade_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cryptocurrency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('acquisition_block_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('crypto_package_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('type', ['buy', 'sell']);
            $table->enum('origin', ['manual', 'bot_simulation', 'bot_real', 'ai']);
            $table->enum('status', [
                'created',
                'sent',
                'executed',
                'partial',
                'cancelled',
                'error',
            ])->default('created');
            $table->decimal('requested_price_brl', 28, 12)->nullable();
            $table->decimal('executed_price_brl', 28, 12)->nullable();
            $table->decimal('requested_quantity', 32, 12)->nullable();
            $table->decimal('executed_quantity', 32, 12)->nullable();
            $table->decimal('fees_brl', 18, 2)->default(0);
            $table->decimal('gross_return_brl', 18, 2)->default(0);
            $table->decimal('net_profit_brl', 18, 2)->default(0);
            $table->json('raw_response')->nullable();
            $table->timestamp('executed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trade_orders');
    }
};
