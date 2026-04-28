<?php

namespace App\Services\AI\Drivers;

use App\Contracts\AIServiceInterface;

abstract class BaseDriver implements AIServiceInterface
{
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    public function analyzeMarket(string $pair, array $candles, array $indicators = []): array
    {
        $prompt = $this->buildMarketAnalysisPrompt($pair, $candles, $indicators);

        $raw = $this->complete($prompt, ['temperature' => 0.3]);

        return array_merge(
            $this->parseMarketAnalysisResponse($raw),
            ['raw' => $raw]
        );
    }

    public function generateSignal(string $pair, array $marketData): array
    {
        $prompt = $this->buildSignalPrompt($pair, $marketData);

        $raw = $this->complete($prompt, ['temperature' => 0.2]);

        return array_merge(
            $this->parseSignalResponse($raw),
            ['raw' => $raw]
        );
    }

    // -------------------------------------------------------------------------
    // Prompt builders
    // -------------------------------------------------------------------------

    protected function buildMarketAnalysisPrompt(string $pair, array $candles, array $indicators): string
    {
        $lastCandles = array_slice($candles, -10);
        $candlesSummary = collect($lastCandles)->map(fn ($c) => "T:{$c['time']} O:{$c['open']} H:{$c['high']} L:{$c['low']} C:{$c['close']} V:{$c['volume']}"
        )->implode("\n");

        $indicatorsText = empty($indicators)
            ? 'Nenhum indicador fornecido.'
            : collect($indicators)->map(fn ($v, $k) => is_array($v) ? "$k: ".json_encode($v) : "$k: $v"
            )->implode(' | ');

        return <<<PROMPT
Você é um analista especializado em daytrade de criptomoedas.

Par: {$pair}
Últimas velas (OHLCV):
{$candlesSummary}

Indicadores técnicos: {$indicatorsText}

Responda APENAS em JSON válido com esta estrutura exata:
{
  "summary": "resumo da análise em pt-BR",
  "trend": "bullish|bearish|neutral",
  "confidence": 0.0 a 1.0,
  "key_levels": { "support": 0.0, "resistance": 0.0 },
  "risks": ["risco 1", "risco 2"]
}
PROMPT;
    }

    protected function buildSignalPrompt(string $pair, array $marketData): string
    {
        $dataText = collect($marketData)->map(fn ($v, $k) => is_array($v) ? "$k: ".json_encode($v) : "$k: $v"
        )->implode("\n");

        return <<<PROMPT
Você é um sistema de sinais para daytrade de criptomoedas.

Par: {$pair}
Dados de mercado:
{$dataText}

Com base nesses dados, gere um sinal de operação.
Responda APENAS em JSON válido com esta estrutura exata:
{
  "action": "buy|sell|hold",
  "confidence": 0.0 a 1.0,
  "entry_price": 0.0 ou null,
  "stop_loss": 0.0 ou null,
  "take_profit": 0.0 ou null,
  "reason": "justificativa curta em pt-BR"
}
PROMPT;
    }

    // -------------------------------------------------------------------------
    // Response parsers
    // -------------------------------------------------------------------------

    protected function parseMarketAnalysisResponse(string $raw): array
    {
        $defaults = [
            'summary' => '',
            'trend' => 'neutral',
            'confidence' => 0.0,
            'key_levels' => ['support' => 0.0, 'resistance' => 0.0],
            'risks' => [],
        ];

        $data = $this->extractJson($raw);

        return array_merge($defaults, $data);
    }

    protected function parseSignalResponse(string $raw): array
    {
        $defaults = [
            'action' => 'hold',
            'confidence' => 0.0,
            'entry_price' => null,
            'stop_loss' => null,
            'take_profit' => null,
            'reason' => '',
        ];

        $data = $this->extractJson($raw);

        return array_merge($defaults, $data);
    }

    protected function extractJson(string $text): array
    {
        // Tenta extrair JSON do bloco de código ou direto do texto
        if (preg_match('/```(?:json)?\s*(\{.*?\})\s*```/s', $text, $m)) {
            $text = $m[1];
        } elseif (preg_match('/(\{.*\})/s', $text, $m)) {
            $text = $m[1];
        }

        $decoded = json_decode(trim($text), true);

        return is_array($decoded) ? $decoded : [];
    }

    protected function systemPrompt(): string
    {
        return 'Você é um assistente especializado em daytrade automático de criptomoedas. '
             .'Responda sempre em português brasileiro. '
             .'Quando solicitado JSON, responda APENAS com o JSON, sem texto adicional.';
    }
}
