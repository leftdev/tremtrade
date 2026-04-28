<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cryptocurrency_id')->constrained()->cascadeOnDelete();
            $table->enum('action', [
                'hold',
                'watch',
                'sell_to_rebuy',
                'buy_candidate',
                'blocked',
            ])->default('hold');
            $table->decimal('confidence', 5, 4)->default(0);
            $table->decimal('market_price_brl', 28, 12)->nullable();
            $table->decimal('target_rebuy_price_brl', 28, 12)->nullable();
            $table->decimal('max_loss_percent', 8, 4)->nullable();
            $table->decimal('expected_quantity_gain_percent', 8, 4)->nullable();
            $table->decimal('fee_percent', 8, 4)->default(0);
            $table->text('reason');
            $table->json('guardrails')->nullable();
            $table->json('context')->nullable();
            $table->longText('raw_prompt')->nullable();
            $table->longText('raw_response')->nullable();
            $table->timestamp('recommended_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_recommendations');
    }
};
