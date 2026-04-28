<?php

namespace App\Providers;

use App\Contracts\AIServiceInterface;
use App\Services\AI\AIManager;
use Illuminate\Support\ServiceProvider;

class AIServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AIManager::class, fn ($app) => new AIManager($app));

        // Resolve a interface pelo driver configurado no .env
        $this->app->bind(AIServiceInterface::class, AIManager::class);
    }
}
