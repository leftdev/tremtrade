@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Visão geral dos seus ativos e operações')

@push('styles')
<style>
    .chart-placeholder {
        background: linear-gradient(180deg, rgba(116,166,81,0.08) 0%, transparent 100%);
        border: 1px solid rgba(116,166,81,0.15);
        border-radius: 0.75rem;
        position: relative;
        overflow: hidden;
    }
    .chart-line {
        stroke: #74A651;
        stroke-width: 2;
        fill: none;
        filter: drop-shadow(0 0 4px rgba(116,166,81,0.5));
    }
    .chart-area {
        fill: url(#chartGradient);
        opacity: 0.3;
    }
    .bot-card {
        background-color: #111226;
        border: 1px solid #1a1c32;
        border-radius: 0.75rem;
        padding: 1rem;
        transition: border-color 0.2s;
    }
    .bot-card:hover { border-color: rgba(116,166,81,0.3); }
    .bot-running { border-left: 3px solid #74A651; }
    .bot-paused { border-left: 3px solid #F2B950; }
    .bot-stopped { border-left: 3px solid #4b5563; }
    .table-row:hover { background-color: #111226; }
    .pulse-dot {
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.4; }
    }
    .shimmer {
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.03), transparent);
        background-size: 200% 100%;
        animation: shimmer 3s infinite;
    }
    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }
</style>
@endpush

@section('content')

{{-- Stats cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

    {{-- Portfólio total --}}
    <div class="stat-card shimmer">
        <div class="flex items-start justify-between mb-3">
            <div class="p-2 rounded-lg" style="background-color: rgba(116,166,81,0.15);">
                <svg class="w-5 h-5" style="color: #74A651;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <span class="text-xs font-semibold px-2 py-0.5 rounded-full" style="background-color: rgba(116,166,81,0.15); color: #74A651;">
                {{ $stats['portfolio_change'] }}
            </span>
        </div>
        <p class="text-2xl font-bold mb-0.5" style="color: #F2F2F2;">{{ $stats['portfolio_total'] }}</p>
        <p class="text-xs" style="color: #6b7280;">Portfólio total</p>
    </div>

    {{-- Lucro 24h --}}
    <div class="stat-card shimmer">
        <div class="flex items-start justify-between mb-3">
            <div class="p-2 rounded-lg" style="background-color: rgba(242,185,80,0.15);">
                <svg class="w-5 h-5" style="color: #F2B950;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
            </div>
            <span class="text-xs font-semibold px-2 py-0.5 rounded-full" style="background-color: rgba(242,185,80,0.15); color: #F2B950;">
                {{ $stats['profit_24h_change'] }}
            </span>
        </div>
        <p class="text-2xl font-bold mb-0.5" style="color: #F2F2F2;">{{ $stats['profit_24h'] }}</p>
        <p class="text-xs" style="color: #6b7280;">Lucro nas últimas 24h</p>
    </div>

    {{-- Bots ativos --}}
    <div class="stat-card shimmer">
        <div class="flex items-start justify-between mb-3">
            <div class="p-2 rounded-lg" style="background-color: rgba(242,163,65,0.15);">
                <svg class="w-5 h-5" style="color: #F2A341;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2h-2"/>
                </svg>
            </div>
            <div class="flex items-center gap-1">
                <div class="w-1.5 h-1.5 rounded-full pulse-dot" style="background-color: #74A651;"></div>
                <span class="text-xs" style="color: #74A651;">{{ $stats['bots_running'] }} rodando</span>
            </div>
        </div>
        <p class="text-2xl font-bold mb-0.5" style="color: #F2F2F2;">{{ $stats['active_bots'] }}</p>
        <p class="text-xs" style="color: #6b7280;">Bots configurados</p>
    </div>

    {{-- Taxa de acerto --}}
    <div class="stat-card shimmer">
        <div class="flex items-start justify-between mb-3">
            <div class="p-2 rounded-lg" style="background-color: rgba(116,166,81,0.15);">
                <svg class="w-5 h-5" style="color: #74A651;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <span class="text-xs" style="color: #6b7280;">{{ $stats['total_trades'] }} ops</span>
        </div>
        <p class="text-2xl font-bold mb-0.5" style="color: #F2F2F2;">{{ $stats['win_rate'] }}</p>
        <p class="text-xs" style="color: #6b7280;">Taxa de acerto (IA)</p>
    </div>
</div>

{{-- Chart + Bots --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-6">

    {{-- Performance chart --}}
    <div class="xl:col-span-2 chart-placeholder p-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-sm font-semibold" style="color: #F2F2F2;">Performance do Portfólio</h3>
                <p class="text-xs mt-0.5" style="color: #6b7280;">Variação acumulada — últimos 30 dias</p>
            </div>
            <div class="flex gap-1">
                @foreach(['7D', '30D', '3M', '1A'] as $period)
                <button class="text-xs px-2.5 py-1 rounded-md transition-colors {{ $period === '30D' ? '' : '' }}"
                    style="{{ $period === '30D' ? 'background-color: #74A651; color: #fff;' : 'color: #6b7280;' }}"
                    onmouseover="if(this.getAttribute('data-active') !== '1') this.style.color='#F2F2F2'"
                    onmouseout="if(this.getAttribute('data-active') !== '1') this.style.color='#6b7280'"
                    {{ $period === '30D' ? 'data-active=1' : '' }}>
                    {{ $period }}
                </button>
                @endforeach
            </div>
        </div>

        {{-- SVG Chart --}}
        <div class="relative" style="height: 200px;">
            <svg width="100%" height="100%" viewBox="0 0 600 200" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="chartGradient" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#74A651" stop-opacity="0.4"/>
                        <stop offset="100%" stop-color="#74A651" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                {{-- Grid lines --}}
                @foreach([40, 80, 120, 160] as $y)
                <line x1="0" y1="{{ $y }}" x2="600" y2="{{ $y }}" stroke="#1a1c32" stroke-width="1"/>
                @endforeach
                {{-- Chart area --}}
                <path d="M0,160 L20,155 L40,148 L60,152 L80,140 L100,135 L120,138 L140,125 L160,118 L180,122 L200,110 L220,105 L240,112 L260,95 L280,88 L300,82 L320,78 L340,85 L360,70 L380,65 L400,72 L420,58 L440,52 L460,60 L480,45 L500,40 L520,48 L540,35 L560,30 L580,25 L600,20 L600,200 L0,200 Z" class="chart-area"/>
                {{-- Chart line --}}
                <path d="M0,160 L20,155 L40,148 L60,152 L80,140 L100,135 L120,138 L140,125 L160,118 L180,122 L200,110 L220,105 L240,112 L260,95 L280,88 L300,82 L320,78 L340,85 L360,70 L380,65 L400,72 L420,58 L440,52 L460,60 L480,45 L500,40 L520,48 L540,35 L560,30 L580,25 L600,20" class="chart-line"/>
                {{-- Data point --}}
                <circle cx="600" cy="20" r="4" fill="#74A651" filter="drop-shadow(0 0 6px #74A651)"/>
            </svg>
            {{-- Y labels --}}
            <div class="absolute top-0 right-0 h-full flex flex-col justify-between text-right" style="pointer-events: none;">
                @foreach(['R$52k', 'R$50k', 'R$48k', 'R$46k', 'R$44k'] as $label)
                <span class="text-xs" style="color: #4b5563;">{{ $label }}</span>
                @endforeach
            </div>
        </div>

        {{-- X labels --}}
        <div class="flex justify-between mt-2">
            @foreach(['01/04', '08/04', '15/04', '22/04', 'Hoje'] as $label)
            <span class="text-xs" style="color: #4b5563;">{{ $label }}</span>
            @endforeach
        </div>
    </div>

    {{-- Bots status --}}
    <div>
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-semibold" style="color: #F2F2F2;">Bots Ativos</h3>
            <button class="text-xs font-medium" style="color: #74A651;">Ver todos</button>
        </div>

        <div class="space-y-3">
            <div class="bot-card bot-running">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-semibold" style="color: #F2F2F2;">Scalper BTC</span>
                    <span class="badge-win">Rodando</span>
                </div>
                <div class="flex items-center justify-between text-xs" style="color: #9ca3af;">
                    <span>BTC/USDT · 5min</span>
                    <span style="color: #74A651;">+R$ 512,30</span>
                </div>
                <div class="mt-2 rounded-full overflow-hidden" style="height: 4px; background-color: #1a1c32;">
                    <div class="h-full rounded-full" style="width: 72%; background: linear-gradient(90deg, #74A651, #F2B950);"></div>
                </div>
                <p class="text-xs mt-1" style="color: #4b5563;">Confiança IA: 72%</p>
            </div>

            <div class="bot-card bot-running">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-semibold" style="color: #F2F2F2;">Trend ETH</span>
                    <span class="badge-win">Rodando</span>
                </div>
                <div class="flex items-center justify-between text-xs" style="color: #9ca3af;">
                    <span>ETH/USDT · 15min</span>
                    <span style="color: #74A651;">+R$ 284,10</span>
                </div>
                <div class="mt-2 rounded-full overflow-hidden" style="height: 4px; background-color: #1a1c32;">
                    <div class="h-full rounded-full" style="width: 58%; background: linear-gradient(90deg, #74A651, #F2B950);"></div>
                </div>
                <p class="text-xs mt-1" style="color: #4b5563;">Confiança IA: 58%</p>
            </div>

            <div class="bot-card bot-paused">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-semibold" style="color: #F2F2F2;">SOL Momentum</span>
                    <span class="badge-buy">Pausado</span>
                </div>
                <div class="flex items-center justify-between text-xs" style="color: #9ca3af;">
                    <span>SOL/USDT · 1h</span>
                    <span style="color: #6b7280;">R$ 0,00</span>
                </div>
                <div class="mt-2 rounded-full overflow-hidden" style="height: 4px; background-color: #1a1c32;">
                    <div class="h-full rounded-full" style="width: 0%; background: #F2B950;"></div>
                </div>
                <p class="text-xs mt-1" style="color: #4b5563;">Aguardando sinal</p>
            </div>
        </div>
    </div>
</div>

{{-- Crypto prices + Recent trades --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-4">

    {{-- Crypto prices --}}
    <div>
        <h3 class="text-sm font-semibold mb-3" style="color: #F2F2F2;">Mercado Crypto</h3>
        <div class="space-y-2">
            @php
            $cryptos = [
                ['name' => 'Bitcoin', 'symbol' => 'BTC', 'price' => 'R$ 312.450', 'change' => '+2,4%', 'up' => true],
                ['name' => 'Ethereum', 'symbol' => 'ETH', 'price' => 'R$ 18.320', 'change' => '+1,8%', 'up' => true],
                ['name' => 'Solana', 'symbol' => 'SOL', 'price' => 'R$ 892', 'change' => '-0,5%', 'up' => false],
                ['name' => 'BNB', 'symbol' => 'BNB', 'price' => 'R$ 3.245', 'change' => '+3,1%', 'up' => true],
                ['name' => 'Cardano', 'symbol' => 'ADA', 'price' => 'R$ 2,84', 'change' => '-1,2%', 'up' => false],
            ];
            @endphp
            @foreach($cryptos as $crypto)
            <div class="flex items-center justify-between p-3 rounded-lg transition-colors" style="background-color: #111226; border: 1px solid #1a1c32;">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold" style="background: linear-gradient(135deg, #1a1c32, #2e3154); color: {{ $crypto['up'] ? '#74A651' : '#ef4444' }};">
                        {{ substr($crypto['symbol'], 0, 2) }}
                    </div>
                    <div>
                        <p class="text-sm font-medium" style="color: #F2F2F2;">{{ $crypto['symbol'] }}</p>
                        <p class="text-xs" style="color: #6b7280;">{{ $crypto['name'] }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-medium" style="color: #F2F2F2;">{{ $crypto['price'] }}</p>
                    <p class="text-xs font-semibold" style="color: {{ $crypto['up'] ? '#74A651' : '#ef4444' }};">
                        {{ $crypto['change'] }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Recent trades --}}
    <div class="xl:col-span-2">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-semibold" style="color: #F2F2F2;">Operações Recentes</h3>
            <button class="text-xs font-medium" style="color: #74A651;">Ver histórico</button>
        </div>

        <div class="rounded-xl overflow-hidden" style="border: 1px solid #1a1c32;">
            <table class="w-full text-sm">
                <thead>
                    <tr style="background-color: #111226; border-bottom: 1px solid #1a1c32;">
                        <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wider" style="color: #4b5563;">Par</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wider" style="color: #4b5563;">Tipo</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wider hidden sm:table-cell" style="color: #4b5563;">Quantidade</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold uppercase tracking-wider hidden md:table-cell" style="color: #4b5563;">Preço</th>
                        <th class="text-right px-4 py-3 text-xs font-semibold uppercase tracking-wider" style="color: #4b5563;">Resultado</th>
                        <th class="text-right px-4 py-3 text-xs font-semibold uppercase tracking-wider hidden sm:table-cell" style="color: #4b5563;">Hora</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recent_trades as $trade)
                    <tr class="table-row transition-colors" style="border-bottom: 1px solid #111226;">
                        <td class="px-4 py-3.5">
                            <span class="font-semibold text-sm" style="color: #F2F2F2;">{{ $trade['pair'] }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            @if($trade['type'] === 'COMPRA')
                                <span class="badge-buy">{{ $trade['type'] }}</span>
                            @else
                                <span class="badge-sell">{{ $trade['type'] }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 hidden sm:table-cell">
                            <span class="text-xs" style="color: #9ca3af;">{{ $trade['amount'] }}</span>
                        </td>
                        <td class="px-4 py-3.5 hidden md:table-cell">
                            <span class="text-xs" style="color: #9ca3af;">{{ $trade['price'] }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            @if($trade['status'] === 'win')
                                <span class="font-semibold text-sm" style="color: #74A651;">{{ $trade['result'] }}</span>
                            @else
                                <span class="font-semibold text-sm" style="color: #ef4444;">{{ $trade['result'] }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-right hidden sm:table-cell">
                            <span class="text-xs" style="color: #6b7280;">{{ $trade['time'] }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Summary bar --}}
        <div class="flex items-center justify-between mt-3 px-1">
            <div class="flex items-center gap-4 text-xs" style="color: #6b7280;">
                <span>5 operações hoje</span>
                <span>3 ganhos · 2 perdas</span>
            </div>
            <div class="flex items-center gap-1.5 text-xs font-semibold" style="color: #74A651;">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                </svg>
                Lucro do dia: R$ 578,45
            </div>
        </div>
    </div>
</div>

@endsection
