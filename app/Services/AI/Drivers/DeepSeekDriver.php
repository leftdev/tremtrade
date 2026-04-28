<?php

namespace App\Services\AI\Drivers;

// DeepSeek expõe a mesma API de Chat Completions do OpenAI —
// só diferem a base_url e o modelo padrão.
class DeepSeekDriver extends OpenAIDriver
{
    public function driverName(): string
    {
        return 'deepseek';
    }
}
