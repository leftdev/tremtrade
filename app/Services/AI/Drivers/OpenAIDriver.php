<?php

namespace App\Services\AI\Drivers;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class OpenAIDriver extends BaseDriver
{
    public function complete(string $prompt, array $options = []): string
    {
        return $this->chat([
            ['role' => 'system', 'content' => $this->systemPrompt()],
            ['role' => 'user',   'content' => $prompt],
        ], $options);
    }

    public function chat(array $messages, array $options = []): string
    {
        $response = Http::withToken($this->config['api_key'])
            ->timeout(30)
            ->post("{$this->config['base_url']}/chat/completions", [
                'model' => $options['model'] ?? $this->config['model'],
                'messages' => $messages,
                'max_tokens' => $options['max_tokens'] ?? $this->config['max_tokens'],
                'temperature' => $options['temperature'] ?? $this->config['temperature'],
            ]);

        if ($response->failed()) {
            throw new RuntimeException(
                "OpenAI API error [{$response->status()}]: ".$response->body()
            );
        }

        return $response->json('choices.0.message.content', '');
    }

    public function driverName(): string
    {
        return 'openai';
    }
}
