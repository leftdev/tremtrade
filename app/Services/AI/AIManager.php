<?php

namespace App\Services\AI;

use App\Contracts\AIServiceInterface;
use App\Services\AI\Drivers\AnthropicDriver;
use App\Services\AI\Drivers\DeepSeekDriver;
use App\Services\AI\Drivers\GeminiDriver;
use App\Services\AI\Drivers\OpenAIDriver;
use Illuminate\Support\Manager;
use InvalidArgumentException;

/**
 * Resolve o driver de IA configurado em AI_DRIVER.
 *
 * Uso via facade/container:
 *   app(AIServiceInterface::class)->complete('...')
 *   app(AIServiceInterface::class)->generateSignal('BTC/USDT', [...])
 */
class AIManager extends Manager implements AIServiceInterface
{
    public function getDefaultDriver(): string
    {
        return $this->config->get('ai.driver', 'openai');
    }

    protected function createOpenaiDriver(): OpenAIDriver
    {
        return new OpenAIDriver($this->driverConfig('openai'));
    }

    protected function createAnthropicDriver(): AnthropicDriver
    {
        return new AnthropicDriver($this->driverConfig('anthropic'));
    }

    protected function createGeminiDriver(): GeminiDriver
    {
        return new GeminiDriver($this->driverConfig('gemini'));
    }

    protected function createDeepseekDriver(): DeepSeekDriver
    {
        return new DeepSeekDriver($this->driverConfig('deepseek'));
    }

    // -------------------------------------------------------------------------
    // Implementação da interface — delega ao driver resolvido
    // -------------------------------------------------------------------------

    public function complete(string $prompt, array $options = []): string
    {
        return $this->driver()->complete($prompt, $options);
    }

    public function chat(array $messages, array $options = []): string
    {
        return $this->driver()->chat($messages, $options);
    }

    public function analyzeMarket(string $pair, array $candles, array $indicators = []): array
    {
        return $this->driver()->analyzeMarket($pair, $candles, $indicators);
    }

    public function generateSignal(string $pair, array $marketData): array
    {
        return $this->driver()->generateSignal($pair, $marketData);
    }

    public function driverName(): string
    {
        return $this->getDefaultDriver();
    }

    // -------------------------------------------------------------------------

    private function driverConfig(string $driver): array
    {
        $cfg = $this->config->get("ai.drivers.{$driver}", []);

        if (empty($cfg['api_key'])) {
            $keyName = $driver === 'deepseek' ? 'DEEPSEEK_API_KEY' : 'AI_API_KEY';

            throw new InvalidArgumentException(
                "{$keyName} não configurada para o driver [{$driver}]. Verifique o .env."
            );
        }

        return $cfg;
    }
}
