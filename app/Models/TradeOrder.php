<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TradeOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'cryptocurrency_id',
        'acquisition_block_id',
        'crypto_package_id',
        'type',
        'origin',
        'status',
        'requested_price_brl',
        'executed_price_brl',
        'requested_quantity',
        'executed_quantity',
        'fees_brl',
        'gross_return_brl',
        'net_profit_brl',
        'raw_response',
        'executed_at',
    ];

    protected function casts(): array
    {
        return [
            'requested_price_brl' => 'decimal:12',
            'executed_price_brl' => 'decimal:12',
            'requested_quantity' => 'decimal:12',
            'executed_quantity' => 'decimal:12',
            'fees_brl' => 'decimal:2',
            'gross_return_brl' => 'decimal:2',
            'net_profit_brl' => 'decimal:2',
            'raw_response' => 'array',
            'executed_at' => 'datetime',
        ];
    }

    public function cryptocurrency(): BelongsTo
    {
        return $this->belongsTo(Cryptocurrency::class);
    }

    public function acquisitionBlock(): BelongsTo
    {
        return $this->belongsTo(AcquisitionBlock::class);
    }

    public function cryptoPackage(): BelongsTo
    {
        return $this->belongsTo(CryptoPackage::class);
    }
}
