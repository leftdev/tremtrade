<?php

namespace App\Services\AI\Drivers;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class AnthropicDriver extends BaseDriver
{
    public function complete(string $prompt, array $options = []): string
    {
        return $this->chat([
            ['role' => 'user', 'content' => $prompt],
        ], $options);
    }

    public function chat(array $messages, array $options = []): string
    {
        // Anthropic separa o system prompt dos messages
        $systemMessage = $this->systemPrompt();
        $filteredMessages = array_values(
            array_filter($messages, fn ($m) => $m['role'] !== 'system')
        );

        // Captura e remove qualquer system passado explicitamente nas messages
        foreach ($messages as $m) {
            if ($m['role'] === 'system') {
                $systemMessage = $m['content'];
                break;
            }
        }

        $response = Http::withHeaders([
            'x-api-key' => $this->config['api_key'],
            'anthropic-version' => $this->config['version'] ?? '2023-06-01',
            'content-type' => 'application/json',
        ])
            ->timeout(30)
            ->post("{$this->config['base_url']}/messages", [
                'model' => $options['model'] ?? $this->config['model'],
                'system' => $systemMessage,
                'messages' => $filteredMessages,
                'max_tokens' => $options['max_tokens'] ?? $this->config['max_tokens'],
                // Anthropic aceita temperature via metadata
                ...(isset($options['temperature']) || isset($this->config['temperature'])
                    ? ['temperature' => $options['temperature'] ?? $this->config['temperature']]
                    : []),
            ]);

        if ($response->failed()) {
            throw new RuntimeException(
                "Anthropic API error [{$response->status()}]: ".$response->body()
            );
        }

        return $response->json('content.0.text', '');
    }

    public function driverName(): string
    {
        return 'anthropic';
    }
}
