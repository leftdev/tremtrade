<?php

namespace App\Contracts;

interface AIServiceInterface
{
    /**
     * Envia um prompt simples e retorna o texto gerado.
     */
    public function complete(string $prompt, array $options = []): string;

    /**
     * Envia uma conversa multi-turn no formato padrão OpenAI:
     * [['role' => 'user'|'assistant'|'system', 'content' => '...']]
     */
    public function chat(array $messages, array $options = []): string;

    /**
     * Analisa candles + indicadores de um par e retorna estrutura padronizada.
     *
     * @param  array  $candles  Ex: [['time'=>..,'open'=>..,'high'=>..,'low'=>..,'close'=>..,'volume'=>..]]
     * @param  array  $indicators  Ex: ['rsi'=>62.4, 'macd'=>['value'=>..,'signal'=>..], 'ema_20'=>..., ...]
     * @return array{
     *     summary: string,
     *     trend: 'bullish'|'bearish'|'neutral',
     *     confidence: float,
     *     key_levels: array{support: float, resistance: float},
     *     risks: string[],
     *     raw: string
     * }
     */
    public function analyzeMarket(string $pair, array $candles, array $indicators = []): array;

    /**
     * Gera um sinal de entrada/saída baseado em dados de mercado.
     *
     * @return array{
     *     action: 'buy'|'sell'|'hold',
     *     confidence: float,
     *     entry_price: float|null,
     *     stop_loss: float|null,
     *     take_profit: float|null,
     *     reason: string,
     *     raw: string
     * }
     */
    public function generateSignal(string $pair, array $marketData): array;

    /**
     * Retorna o nome do driver em uso (ex: 'openai', 'anthropic', 'gemini').
     */
    public function driverName(): string;
}
