<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BotDecision extends Model
{
    use HasFactory;

    protected $fillable = [
        'cryptocurrency_id',
        'acquisition_block_id',
        'crypto_package_id',
        'mode',
        'decision',
        'market_price_brl',
        'current_margin_percent',
        'target_margin_percent',
        'estimated_fee_brl',
        'reason',
        'context',
        'decided_at',
    ];

    protected function casts(): array
    {
        return [
            'market_price_brl' => 'decimal:12',
            'current_margin_percent' => 'decimal:4',
            'target_margin_percent' => 'decimal:4',
            'estimated_fee_brl' => 'decimal:2',
            'context' => 'array',
            'decided_at' => 'datetime',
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
