<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CryptoPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'acquisition_block_id',
        'sequence',
        'quantity',
        'available_quantity',
        'cost_unit_brl',
        'acquisition_total_brl',
        'target_profit_percent',
        'status',
        'sold_at',
        'sale_price_unit_brl',
        'gross_profit_brl',
        'net_profit_brl',
        'accumulated_profit_brl',
    ];

    protected function casts(): array
    {
        return [
            'sequence' => 'integer',
            'quantity' => 'decimal:12',
            'available_quantity' => 'decimal:12',
            'cost_unit_brl' => 'decimal:12',
            'acquisition_total_brl' => 'decimal:2',
            'target_profit_percent' => 'decimal:3',
            'sold_at' => 'datetime',
            'sale_price_unit_brl' => 'decimal:12',
            'gross_profit_brl' => 'decimal:2',
            'net_profit_brl' => 'decimal:2',
            'accumulated_profit_brl' => 'decimal:2',
        ];
    }

    public function acquisitionBlock(): BelongsTo
    {
        return $this->belongsTo(AcquisitionBlock::class);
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
