<?php

namespace App\Http\Controllers;

use App\Models\AIRecommendation;
use App\Models\Cryptocurrency;
use App\Services\Trading\AIStrategyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AIStrategyController extends Controller
{
    public function index(Request $request): View
    {
        $cryptocurrencies = Cryptocurrency::query()
            ->where('user_id', $request->user()->id)
            ->where('is_active', true)
            ->whereHas('acquisitionBlocks.packages', fn ($query) => $query->where('status', 'available'))
            ->orderBy('symbol')
            ->get();

        $recommendations = AIRecommendation::query()
            ->whereHas('cryptocurrency', fn ($query) => $query->where('user_id', $request->user()->id))
            ->with('cryptocurrency')
            ->latest('recommended_at')
            ->limit(30)
            ->get();

        $stats = [
            'candidates' => $cryptocurrencies->count(),
            'sell_to_rebuy' => $recommendations->where('action', 'sell_to_rebuy')->count(),
            'watch' => $recommendations->where('action', 'watch')->count(),
            'blocked' => $recommendations->where('action', 'blocked')->count(),
            'fee_percent' => (float) config('trading.exchange.trading_fee_percent', 0.2),
            'min_confidence' => (float) config('trading.ai_strategy.min_confidence', 0.65),
            'min_quantity_gain_percent' => (float) config('trading.ai_strategy.min_quantity_gain_percent', 3),
            'max_loss_percent' => (float) config('trading.ai_strategy.max_loss_percent', 4),
        ];

        return view('ai-strategy.index', compact('cryptocurrencies', 'recommendations', 'stats'));
    }

    public function run(Request $request, AIStrategyService $strategy): RedirectResponse
    {
        $recommendations = $strategy->run($request->user());

        return back()->with(
            'success',
            'Estrategia de IA concluida: '
            .$recommendations->count().' ativos analisados, '
            .$recommendations->where('action', 'sell_to_rebuy')->count().' recomendacoes de venda para recompra, '
            .$recommendations->where('action', 'blocked')->count().' bloqueadas.'
        );
    }
}
