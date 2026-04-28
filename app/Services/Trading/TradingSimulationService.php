<?php

namespace App\Services\Trading;

use App\Models\BotDecision;
use App\Models\CryptoPackage;
use App\Models\TradeOrder;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class TradingSimulationService
{
    public function __construct(private readonly MercadoBitcoinClient $marketData) {}

    /**
     * @return Collection<int, BotDecision>
     */
    public function run(?User $user = null): Collection
    {
        $tickers = [];

        return $this->candidatePackages($user)
            ->get()
            ->map(function (CryptoPackage $package) use (&$tickers) {
                $crypto = $package->acquisitionBlock->cryptocurrency;

                $tickers[$crypto->id] ??= $this->marketData->ticker($crypto);

                return $this->evaluatePackage($package, $tickers[$crypto->id]);
            });
    }

    private function candidatePackages(?User $user): Builder
    {
        return CryptoPackage::query()
            ->with(['acquisitionBlock.cryptocurrency'])
            ->where('status', 'available')
            ->whereHas('acquisitionBlock.cryptocurrency', function (Builder $query) use ($user) {
                $query->where('is_active', true);

                if ($user !== null) {
                    $query->where('user_id', $user->id);
                }
            })
            ->orderBy('id');
    }

    private function evaluatePackage(CryptoPackage $package, ?array $ticker): BotDecision
    {
        $block = $package->acquisitionBlock;
        $crypto = $block->cryptocurrency;

        if ($ticker === null) {
            return BotDecision::create([
                'cryptocurrency_id' => $crypto->id,
                'acquisition_block_id' => $block->id,
                'crypto_package_id' => $package->id,
                'mode' => 'simulation',
                'decision' => 'blocked',
                'reason' => 'Cotacao indisponivel no momento da simulacao.',
                'context' => ['market_symbol' => $crypto->market_symbol],
                'decided_at' => now(),
            ]);
        }

        $marketPrice = (float) $ticker['last'];
        $cost = (float) $package->cost_unit_brl;
        $quantity = (float) $package->available_quantity;
        $targetMargin = (float) $package->target_profit_percent;
        $currentMargin = $cost > 0 ? (($marketPrice - $cost) / $cost) * 100 : 0;
        $grossReturn = $marketPrice * $quantity;
        $costTotal = $cost * $quantity;
        $feePercent = (float) config('trading.simulation.fee_percent', 0.2);
        $estimatedFee = $grossReturn * ($feePercent / 100);
        $netProfit = $grossReturn - $costTotal - $estimatedFee;
        $decision = $currentMargin >= $targetMargin ? 'sell_candidate' : 'hold';

        $botDecision = BotDecision::create([
            'cryptocurrency_id' => $crypto->id,
            'acquisition_block_id' => $block->id,
            'crypto_package_id' => $package->id,
            'mode' => 'simulation',
            'decision' => $decision,
            'market_price_brl' => $marketPrice,
            'current_margin_percent' => $currentMargin,
            'target_margin_percent' => $targetMargin,
            'estimated_fee_brl' => $estimatedFee,
            'reason' => $decision === 'sell_candidate'
                ? 'Margem simulada atingiu ou superou o alvo do pacote.'
                : 'Margem simulada ainda esta abaixo do alvo do pacote.',
            'context' => [
                'quantity' => $quantity,
                'cost_unit_brl' => $cost,
                'fee_percent' => $feePercent,
                'gross_return_brl' => $grossReturn,
                'estimated_net_profit_brl' => $netProfit,
                'ticker' => $ticker,
            ],
            'decided_at' => now(),
        ]);

        if ($decision === 'sell_candidate') {
            TradeOrder::create([
                'cryptocurrency_id' => $crypto->id,
                'acquisition_block_id' => $block->id,
                'crypto_package_id' => $package->id,
                'type' => 'sell',
                'origin' => 'bot_simulation',
                'status' => 'created',
                'requested_price_brl' => $marketPrice,
                'requested_quantity' => $quantity,
                'fees_brl' => $estimatedFee,
                'gross_return_brl' => $grossReturn,
                'net_profit_brl' => $netProfit,
                'raw_response' => [
                    'simulated' => true,
                    'bot_decision_id' => $botDecision->id,
                    'ticker' => $ticker,
                ],
            ]);
        }

        return $botDecision;
    }
}
