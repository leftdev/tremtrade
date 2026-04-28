<?php

use App\Models\User;
use App\Services\Trading\AIStrategyService;
use App\Services\Trading\TradingSimulationService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('bot:simulate {user_id?}', function (TradingSimulationService $simulation) {
    $userId = $this->argument('user_id');
    $user = $userId ? User::findOrFail($userId) : null;
    $decisions = $simulation->run($user);

    $this->info('Simulacao concluida.');
    $this->line('Pacotes analisados: '.$decisions->count());
    $this->line('Candidatos a venda: '.$decisions->where('decision', 'sell_candidate')->count());
    $this->line('Bloqueados: '.$decisions->where('decision', 'blocked')->count());
})->purpose('Run the trading bot in simulation mode');

Artisan::command('ai:strategy {user_id?}', function (AIStrategyService $strategy) {
    $userId = $this->argument('user_id');
    $user = $userId ? User::findOrFail($userId) : null;
    $recommendations = $strategy->run($user);

    $this->info('Estrategia de IA concluida.');
    $this->line('Ativos analisados: '.$recommendations->count());
    $this->line('Vender para recomprar: '.$recommendations->where('action', 'sell_to_rebuy')->count());
    $this->line('Observacao: '.$recommendations->where('action', 'watch')->count());
    $this->line('Bloqueadas: '.$recommendations->where('action', 'blocked')->count());
})->purpose('Run the AI recommendation strategy without executing orders');
