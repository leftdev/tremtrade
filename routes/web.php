<?php

use App\Http\Controllers\AIStrategyController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BotSimulationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
    Route::post('/portfolio/criptomoedas', [PortfolioController::class, 'storeCryptocurrency'])->name('portfolio.cryptocurrencies.store');
    Route::post('/portfolio/blocos', [PortfolioController::class, 'storeBlock'])->name('portfolio.blocks.store');

    Route::get('/bots/simulacao', [BotSimulationController::class, 'index'])->name('bots.simulation');
    Route::post('/bots/simulacao/executar', [BotSimulationController::class, 'run'])->name('bots.simulation.run');

    Route::get('/estrategias/ia', [AIStrategyController::class, 'index'])->name('ai-strategy.index');
    Route::post('/estrategias/ia/executar', [AIStrategyController::class, 'run'])->name('ai-strategy.run');

    Route::get('/perfil', [ProfileController::class, 'show'])->name('profile');
    Route::put('/perfil/info', [ProfileController::class, 'updateInfo'])->name('profile.info');
    Route::put('/perfil/senha', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::put('/perfil/notificacoes', [ProfileController::class, 'updateNotifications'])->name('profile.notifications');
});
