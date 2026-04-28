<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cryptocurrency extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'symbol',
        'name',
        'market_symbol',
        'decimal_precision',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'decimal_precision' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function acquisitionBlocks(): HasMany
    {
        return $this->hasMany(AcquisitionBlock::class);
    }

    public function tradeOrders(): HasMany
    {
        return $this->hasMany(TradeOrder::class);
    }

    public function botDecisions(): HasMany
    {
        return $this->hasMany(BotDecision::class);
    }

    public function aiRecommendations(): HasMany
    {
        return $this->hasMany(AIRecommendation::class);
    }
}
