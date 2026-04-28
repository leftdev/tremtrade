<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bot_decisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cryptocurrency_id')->constrained()->cascadeOnDelete();
            $table->foreignId('acquisition_block_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('crypto_package_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('mode', ['simulation', 'real'])->default('simulation');
            $table->enum('decision', [
                'hold',
                'sell_candidate',
                'buy_candidate',
                'blocked',
            ]);
            $table->decimal('market_price_brl', 28, 12)->nullable();
            $table->decimal('current_margin_percent', 8, 4)->nullable();
            $table->decimal('target_margin_percent', 8, 4)->nullable();
            $table->decimal('estimated_fee_brl', 18, 2)->default(0);
            $table->text('reason');
            $table->json('context')->nullable();
            $table->timestamp('decided_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bot_decisions');
    }
};
