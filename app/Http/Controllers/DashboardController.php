<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'portfolio_total' => 'R$ 48.320,00',
            'portfolio_change' => '+12,4%',
            'profit_24h' => 'R$ 1.284,50',
            'profit_24h_change' => '+2,73%',
            'active_bots' => 3,
            'bots_running' => 2,
            'win_rate' => '68,5%',
            'total_trades' => 142,
        ];

        $recent_trades = [
            ['pair' => 'BTC/USDT', 'type' => 'COMPRA', 'amount' => '0.0142 BTC', 'price' => 'R$ 312.450', 'result' => '+R$ 284,30', 'status' => 'win', 'time' => '14:32'],
            ['pair' => 'ETH/USDT', 'type' => 'VENDA', 'amount' => '0.85 ETH', 'price' => 'R$ 18.320', 'result' => '-R$ 42,10', 'status' => 'loss', 'time' => '13:18'],
            ['pair' => 'SOL/USDT', 'type' => 'COMPRA', 'amount' => '12.5 SOL', 'price' => 'R$ 890', 'result' => '+R$ 156,75', 'status' => 'win', 'time' => '12:05'],
            ['pair' => 'BNB/USDT', 'type' => 'VENDA', 'amount' => '2.3 BNB', 'price' => 'R$ 3.240', 'result' => '+R$ 98,40', 'status' => 'win', 'time' => '11:47'],
            ['pair' => 'ADA/USDT', 'type' => 'COMPRA', 'amount' => '850 ADA', 'price' => 'R$ 2,84', 'result' => '-R$ 18,90', 'status' => 'loss', 'time' => '10:22'],
        ];

        return view('dashboard.index', compact('stats', 'recent_trades'));
    }
}
