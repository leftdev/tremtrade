<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcquisitionBlock extends Model
{
    use HasFactory;

    protected $fillable = [
        'cryptocurrency_id',
        'label',
        'initial_quantity',
        'available_quantity',
        'cost_unit_brl',
        'cost_total_brl',
        'acquired_at',
        'status',
        'last_sale_profit_brl',
        'accumulated_profit_brl',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'initial_quantity' => 'decimal:12',
            'available_quantity' => 'decimal:12',
            'cost_unit_brl' => 'decimal:12',
            'cost_total_brl' => 'decimal:2',
            'acquired_at' => 'date',
            'last_sale_profit_brl' => 'decimal:2',
            'accumulated_profit_brl' => 'decimal:2',
        ];
    }

    public function cryptocurrency(): BelongsTo
    {
        return $this->belongsTo(Cryptocurrency::class);
    }

    public function packages(): HasMany
    {
        return $this->hasMany(CryptoPackage::class);
    }

    public function tradeOrders(): HasMany
    {
        return $this->hasMany(TradeOrder::class);
    }

    public function botDecisions(): HasMany
    {
        return $this->hasMany(BotDecision::class);
    }
}
