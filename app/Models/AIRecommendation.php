<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AIRecommendation extends Model
{
    use HasFactory;

    protected $table = 'ai_recommendations';

    protected $fillable = [
        'cryptocurrency_id',
        'action',
        'confidence',
        'market_price_brl',
        'target_rebuy_price_brl',
        'max_loss_percent',
        'expected_quantity_gain_percent',
        'fee_percent',
        'reason',
        'guardrails',
        'context',
        'raw_prompt',
        'raw_response',
        'recommended_at',
    ];

    protected function casts(): array
    {
        return [
            'confidence' => 'decimal:4',
            'market_price_brl' => 'decimal:12',
            'target_rebuy_price_brl' => 'decimal:12',
            'max_loss_percent' => 'decimal:4',
            'expected_quantity_gain_percent' => 'decimal:4',
            'fee_percent' => 'decimal:4',
            'guardrails' => 'array',
            'context' => 'array',
            'recommended_at' => 'datetime',
        ];
    }

    public function cryptocurrency(): BelongsTo
    {
        return $this->belongsTo(Cryptocurrency::class);
    }
}
