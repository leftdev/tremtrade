<?php

namespace App\Services\Trading;

use App\Contracts\AIServiceInterface;
use App\Models\AIRecommendation;
use App\Models\BotDecision;
use App\Models\Cryptocurrency;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use RuntimeException;

class AIStrategyService
{
    public function __construct(
        private readonly AIServiceInterface $ai,
        private readonly MercadoBitcoinClient $marketData
    ) {}

    /**
     * @return Collection<int, AIRecommendation>
     */
    public function run(?User $user = null): Collection
    {
        return $this->candidateCryptocurrencies($user)
            ->get()
            ->map(fn (Cryptocurrency $cryptocurrency) => $this->recommend($cryptocurrency));
    }

    public function recommend(Cryptocurrency $cryptocurrency): AIRecommendation
    {
        if (! config('trading.ai_strategy.enabled', true)) {
            return $this->blockedRecommendation($cryptocurrency, 'Estrategia de IA desabilitada por configuracao.');
        }

        $ticker = $this->marketData->ticker($cryptocurrency);

        if ($ticker === null) {
            return $this->blockedRecommendation($cryptocurrency, 'Cotacao indisponivel para montar estrategia de IA.');
        }

        $context = $this->buildContext($cryptocurrency, $ticker);

        if (empty($context['available_packages'])) {
            return $this->blockedRecommendation(
                $cryptocurrency,
                'Nao existem pacotes disponiveis para avaliar.',
                $context
            );
        }

        $prompt = $this->buildPrompt($context);

        try {
            $raw = $this->ai->complete($prompt, [
                'temperature' => 0.15,
                'max_tokens' => 1200,
            ]);
        } catch (\Throwable $exception) {
            return $this->blockedRecommendation(
                $cryptocurrency,
                'Falha ao consultar IA: '.$exception->getMessage(),
                $context,
                $prompt
            );
        }

        $parsed = $this->extractJson($raw);
        $validated = $this->validateRecommendation($parsed, $context);

        return AIRecommendation::create([
            'cryptocurrency_id' => $cryptocurrency->id,
            'action' => $validated['action'],
            'confidence' => $validated['confidence'],
            'market_price_brl' => $context['market']['last_price_brl'],
            'target_rebuy_price_brl' => $validated['target_rebuy_price_brl'],
            'max_loss_percent' => $validated['max_loss_percent'],
            'expected_quantity_gain_percent' => $validated['expected_quantity_gain_percent'],
            'fee_percent' => $context['guardrails']['fee_percent'],
            'reason' => $validated['reason'],
            'guardrails' => $context['guardrails'],
            'context' => $context,
            'raw_prompt' => $prompt,
            'raw_response' => $raw,
            'recommended_at' => now(),
        ]);
    }

    private function candidateCryptocurrencies(?User $user): Builder
    {
        return Cryptocurrency::query()
            ->where('is_active', true)
            ->whereHas('acquisitionBlocks.packages', fn (Builder $query) => $query->where('status', 'available'))
            ->when($user, fn (Builder $query) => $query->where('user_id', $user->id))
            ->with(['acquisitionBlocks.packages'])
            ->orderBy('symbol')
            ->limit((int) config('trading.ai_strategy.max_cryptocurrencies_per_run', 10));
    }

    private function buildContext(Cryptocurrency $cryptocurrency, array $ticker): array
    {
        $feePercent = (float) config('trading.exchange.trading_fee_percent', 0.2);
        $minQuantityGain = (float) config('trading.ai_strategy.min_quantity_gain_percent', 3);
        $maxLoss = (float) config('trading.ai_strategy.max_loss_percent', 4);
        $minConfidence = (float) config('trading.ai_strategy.min_confidence', 0.65);
        $marketPrice = (float) $ticker['last'];
        $lookback = (int) config('trading.ai_strategy.lookback_decisions', 20);

        $availablePackages = $cryptocurrency->acquisitionBlocks
            ->flatMap->packages
            ->where('status', 'available')
            ->values()
            ->map(function ($package) use ($marketPrice, $feePercent) {
                $cost = (float) $package->cost_unit_brl;
                $quantity = (float) $package->available_quantity;
                $grossReturn = $marketPrice * $quantity;
                $fees = $grossReturn * ($feePercent / 100);
                $margin = $cost > 0 ? (($marketPrice - $cost) / $cost) * 100 : 0;

                return [
                    'id' => $package->id,
                    'sequence' => $package->sequence,
                    'quantity' => $quantity,
                    'cost_unit_brl' => $cost,
                    'target_profit_percent' => (float) $package->target_profit_percent,
                    'current_margin_percent' => round($margin, 4),
                    'estimated_fee_brl' => round($fees, 2),
                    'estimated_net_profit_brl' => round($grossReturn - ($cost * $quantity) - $fees, 2),
                ];
            });

        $recentDecisions = BotDecision::query()
            ->where('cryptocurrency_id', $cryptocurrency->id)
            ->latest('decided_at')
            ->limit($lookback)
            ->get()
            ->map(fn (BotDecision $decision) => [
                'decision' => $decision->decision,
                'market_price_brl' => $decision->market_price_brl ? (float) $decision->market_price_brl : null,
                'current_margin_percent' => $decision->current_margin_percent ? (float) $decision->current_margin_percent : null,
                'target_margin_percent' => $decision->target_margin_percent ? (float) $decision->target_margin_percent : null,
                'decided_at' => $decision->decided_at->toDateTimeString(),
            ])
            ->values();

        return [
            'cryptocurrency' => [
                'id' => $cryptocurrency->id,
                'symbol' => $cryptocurrency->symbol,
                'name' => $cryptocurrency->name,
                'market_symbol' => $cryptocurrency->market_symbol,
            ],
            'market' => [
                'last_price_brl' => $marketPrice,
                'buy_price_brl' => $ticker['buy'],
                'sell_price_brl' => $ticker['sell'],
                'source_url' => $ticker['source_url'] ?? null,
            ],
            'available_packages' => $availablePackages->all(),
            'recent_bot_decisions' => $recentDecisions->all(),
            'guardrails' => [
                'fee_percent' => $feePercent,
                'round_trip_fee_percent' => $feePercent * 2,
                'min_confidence' => $minConfidence,
                'min_quantity_gain_percent' => $minQuantityGain,
                'max_loss_percent' => $maxLoss,
                'minimum_rebuy_discount_percent' => ($feePercent * 2) + $minQuantityGain,
                'execution' => 'recommendation_only',
            ],
        ];
    }

    private function buildPrompt(array $context): string
    {
        $json = json_encode($context, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($json === false) {
            throw new RuntimeException('Nao foi possivel serializar o contexto da estrategia de IA.');
        }

        return <<<PROMPT
Você é a camada de estratégia de IA do TremTrade.

Objetivo: recomendar, sem executar ordens, se faz sentido manter, observar, comprar, ou vender em baixa para tentar recomprar mais barato e aumentar a quantidade de criptomoedas.

Regras obrigatórias:
- Nunca recomende execução direta. A saída é apenas recomendação.
- Considere a taxa de negociação do Mercado Bitcoin em ida e volta.
- A ação "sell_to_rebuy" só pode ser recomendada se o alvo de recompra permitir ganho de quantidade acima do mínimo configurado, depois das taxas.
- Respeite a perda máxima configurada.
- Se os dados forem insuficientes, use "hold" ou "watch".
- Seja conservador quando não houver histórico recente suficiente.

Contexto:
{$json}

Responda APENAS em JSON válido com esta estrutura exata:
{
  "action": "hold|watch|sell_to_rebuy|buy_candidate",
  "confidence": 0.0,
  "target_rebuy_price_brl": 0.0 ou null,
  "max_loss_percent": 0.0 ou null,
  "expected_quantity_gain_percent": 0.0 ou null,
  "reason": "justificativa objetiva em pt-BR"
}
PROMPT;
    }

    private function validateRecommendation(array $recommendation, array $context): array
    {
        $allowed = ['hold', 'watch', 'sell_to_rebuy', 'buy_candidate'];
        $action = in_array($recommendation['action'] ?? null, $allowed, true)
            ? $recommendation['action']
            : 'hold';

        $confidence = $this->clamp((float) ($recommendation['confidence'] ?? 0), 0, 1);
        $targetRebuy = $this->nullableFloat($recommendation['target_rebuy_price_brl'] ?? null);
        $maxLoss = $this->nullableFloat($recommendation['max_loss_percent'] ?? null);
        $quantityGain = $this->nullableFloat($recommendation['expected_quantity_gain_percent'] ?? null);
        $reason = trim((string) ($recommendation['reason'] ?? 'Recomendacao sem justificativa detalhada.'));
        $guardrails = $context['guardrails'];

        if ($confidence < $guardrails['min_confidence'] && in_array($action, ['sell_to_rebuy', 'buy_candidate'], true)) {
            $action = 'watch';
            $reason = 'Recomendacao rebaixada para observacao: confianca abaixo do minimo configurado. '.$reason;
        }

        if ($action === 'sell_to_rebuy') {
            $marketPrice = (float) $context['market']['last_price_brl'];
            $minimumRebuyPrice = $marketPrice * (1 - ($guardrails['minimum_rebuy_discount_percent'] / 100));

            if (
                $targetRebuy === null
                || $quantityGain === null
                || $quantityGain < $guardrails['min_quantity_gain_percent']
                || $targetRebuy > $minimumRebuyPrice
                || ($maxLoss !== null && $maxLoss > $guardrails['max_loss_percent'])
            ) {
                $action = 'watch';
                $reason = 'Recomendacao rebaixada para observacao: nao passou nos limites objetivos de taxa, ganho de quantidade ou perda maxima. '.$reason;
            }
        }

        return [
            'action' => $action,
            'confidence' => $confidence,
            'target_rebuy_price_brl' => $targetRebuy,
            'max_loss_percent' => $maxLoss,
            'expected_quantity_gain_percent' => $quantityGain,
            'reason' => $reason,
        ];
    }

    private function blockedRecommendation(
        Cryptocurrency $cryptocurrency,
        string $reason,
        ?array $context = null,
        ?string $prompt = null
    ): AIRecommendation {
        return AIRecommendation::create([
            'cryptocurrency_id' => $cryptocurrency->id,
            'action' => 'blocked',
            'confidence' => 0,
            'market_price_brl' => $context['market']['last_price_brl'] ?? null,
            'fee_percent' => (float) config('trading.exchange.trading_fee_percent', 0.2),
            'reason' => $reason,
            'guardrails' => $context['guardrails'] ?? null,
            'context' => $context,
            'raw_prompt' => $prompt,
            'recommended_at' => now(),
        ]);
    }

    private function extractJson(string $text): array
    {
        if (preg_match('/```(?:json)?\s*(\{.*?\})\s*```/s', $text, $match)) {
            $text = $match[1];
        } elseif (preg_match('/(\{.*\})/s', $text, $match)) {
            $text = $match[1];
        }

        $decoded = json_decode(trim($text), true);

        return is_array($decoded) ? $decoded : [];
    }

    private function nullableFloat(mixed $value): ?float
    {
        return is_numeric($value) ? (float) $value : null;
    }

    private function clamp(float $value, float $min, float $max): float
    {
        return max($min, min($max, $value));
    }
}
