<?php

namespace App\Http\Controllers;

use App\Models\BotDecision;
use App\Models\CryptoPackage;
use App\Models\TradeOrder;
use App\Services\Trading\TradingSimulationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BotSimulationController extends Controller
{
    public function index(Request $request): View
    {
        $candidatePackages = CryptoPackage::query()
            ->where('status', 'available')
            ->whereHas('acquisitionBlock.cryptocurrency', function ($query) use ($request) {
                $query->where('user_id', $request->user()->id)
                    ->where('is_active', true);
            })
            ->count();

        $decisions = BotDecision::query()
            ->whereHas('cryptocurrency', fn ($query) => $query->where('user_id', $request->user()->id))
            ->with(['cryptocurrency', 'acquisitionBlock', 'cryptoPackage'])
            ->latest('decided_at')
            ->limit(30)
            ->get();

        $orders = TradeOrder::query()
            ->where('origin', 'bot_simulation')
            ->whereHas('cryptocurrency', fn ($query) => $query->where('user_id', $request->user()->id))
            ->with(['cryptocurrency', 'cryptoPackage'])
            ->latest()
            ->limit(15)
            ->get();

        $feePercent = (float) config('trading.simulation.fee_percent', 0.2);

        return view('bots.simulation', compact('candidatePackages', 'decisions', 'orders', 'feePercent'));
    }

    public function run(Request $request, TradingSimulationService $simulation): RedirectResponse
    {
        $decisions = $simulation->run($request->user());
        $sellCandidates = $decisions->where('decision', 'sell_candidate')->count();
        $blocked = $decisions->where('decision', 'blocked')->count();

        return back()->with(
            'success',
            "Simulacao concluida: {$decisions->count()} pacotes analisados, "
            ."{$sellCandidates} candidatos a venda, {$blocked} bloqueados."
        );
    }
}
