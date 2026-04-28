<?php

namespace App\Services\AI\Drivers;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiDriver extends BaseDriver
{
    public function complete(string $prompt, array $options = []): string
    {
        return $this->chat([
            ['role' => 'user', 'content' => $prompt],
        ], $options);
    }

    public function chat(array $messages, array $options = []): string
    {
        $model = $options['model'] ?? $this->config['model'];
        $apiKey = $this->config['api_key'];
        $url = "{$this->config['base_url']}/models/{$model}:generateContent?key={$apiKey}";

        // Converte o formato padrão OpenAI para o formato Gemini
        $contents = [];
        $systemInstruction = null;

        foreach ($messages as $message) {
            if ($message['role'] === 'system') {
                $systemInstruction = ['parts' => [['text' => $message['content']]]];

                continue;
            }

            $contents[] = [
                'role' => $message['role'] === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => $message['content']]],
            ];
        }

        // Se não havia messages de usuário, injeta o system como user
        if (empty($contents)) {
            $contents[] = [
                'role' => 'user',
                'parts' => [['text' => $systemInstruction['parts'][0]['text'] ?? '']],
            ];
            $systemInstruction = null;
        }

        $body = [
            'contents' => $contents,
            'generationConfig' => [
                'maxOutputTokens' => $options['max_tokens'] ?? $this->config['max_tokens'],
                'temperature' => $options['temperature'] ?? $this->config['temperature'],
            ],
        ];

        if ($systemInstruction) {
            $body['systemInstruction'] = $systemInstruction;
        }

        $response = Http::timeout(30)->post($url, $body);

        if ($response->failed()) {
            throw new RuntimeException(
                "Gemini API error [{$response->status()}]: ".$response->body()
            );
        }

        return $response->json('candidates.0.content.parts.0.text', '');
    }

    public function driverName(): string
    {
        return 'gemini';
    }
}
