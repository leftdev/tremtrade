@extends('layouts.app')

@section('title', 'Estratégia IA')
@section('page-title', 'Estratégia IA')
@section('page-subtitle', 'Recomendações auditáveis sem execução automática')

@push('styles')
<style>
    .section-card {
        background-color: #0a0b1a;
        border: 1px solid #1a1c32;
        border-radius: 0.75rem;
        overflow: hidden;
    }
    .section-header {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #1a1c32;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }
    .section-body { padding: 1.25rem; }
    .alert-success {
        background-color: rgba(116,166,81,0.1);
        border: 1px solid rgba(116,166,81,0.3);
        color: #74A651;
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
        font-size: 0.875rem;
        margin-bottom: 1rem;
    }
    .data-table th {
        color: #6b7280;
        font-size: 0.75rem;
        font-weight: 600;
        text-align: left;
        padding: 0.75rem;
        border-bottom: 1px solid #1a1c32;
    }
    .data-table td {
        color: #d1d5db;
        font-size: 0.875rem;
        padding: 0.75rem;
        border-bottom: 1px solid #111226;
        vertical-align: top;
    }
    .empty-state {
        color: #6b7280;
        font-size: 0.875rem;
        padding: 2rem;
        text-align: center;
    }
</style>
@endpush

@section('content')
@php
    $actionLabels = [
        'hold' => ['Manter', 'badge-buy'],
        'watch' => ['Observar', 'badge-buy'],
        'sell_to_rebuy' => ['Vender para recomprar', 'badge-sell'],
        'buy_candidate' => ['Compra candidata', 'badge-win'],
        'blocked' => ['Bloqueada', 'badge-loss'],
    ];
@endphp

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <div class="stat-card">
        <p class="text-2xl font-bold" style="color: #F2F2F2;">{{ $stats['candidates'] }}</p>
        <p class="text-xs mt-1" style="color: #6b7280;">Ativos candidatos</p>
    </div>
    <div class="stat-card">
        <p class="text-2xl font-bold" style="color: #F2F2F2;">{{ number_format($stats['fee_percent'], 3, ',', '.') }}%</p>
        <p class="text-xs mt-1" style="color: #6b7280;">Taxa MB por operação</p>
    </div>
    <div class="stat-card">
        <p class="text-2xl font-bold" style="color: #F2F2F2;">{{ number_format($stats['min_quantity_gain_percent'], 2, ',', '.') }}%</p>
        <p class="text-xs mt-1" style="color: #6b7280;">Ganho mínimo de quantidade</p>
    </div>
    <div class="stat-card">
        <p class="text-2xl font-bold" style="color: #F2F2F2;">{{ number_format($stats['max_loss_percent'], 2, ',', '.') }}%</p>
        <p class="text-xs mt-1" style="color: #6b7280;">Perda máxima permitida</p>
    </div>
</div>

<div class="section-card mb-6">
    <div class="section-body flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h2 class="text-sm font-semibold" style="color: #F2F2F2;">Rodar estratégia de IA</h2>
            <p class="text-xs mt-1" style="color: #6b7280;">
                A IA gera recomendação, mas não envia ordem. A resposta ainda passa por limites objetivos de taxa, confiança, perda e ganho de quantidade.
            </p>
        </div>
        <form method="POST" action="{{ route('ai-strategy.run') }}">
            @csrf
            <button class="btn-primary w-full lg:w-auto" type="submit">Executar IA</button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-6">
    <div class="section-card">
        <div class="section-header">
            <h2 class="text-sm font-semibold" style="color: #F2F2F2;">Ativos elegíveis</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table w-full">
                <thead>
                    <tr>
                        <th>Ativo</th>
                        <th>Par</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cryptocurrencies as $crypto)
                        <tr>
                            <td>
                                <div class="font-semibold" style="color: #F2F2F2;">{{ $crypto->symbol }}</div>
                                <div class="text-xs" style="color: #6b7280;">{{ $crypto->name }}</div>
                            </td>
                            <td>{{ $crypto->market_symbol }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="empty-state">Nenhum ativo com pacotes disponíveis.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="section-card xl:col-span-2">
        <div class="section-header">
            <div>
                <h2 class="text-sm font-semibold" style="color: #F2F2F2;">Recomendações recentes</h2>
                <p class="text-xs" style="color: #6b7280;">Camada de análise. Execução real continua bloqueada.</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table w-full">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Ativo</th>
                        <th>Ação</th>
                        <th>Conf.</th>
                        <th>Preço</th>
                        <th>Alvo recompra</th>
                        <th>Ganho qtd.</th>
                        <th>Motivo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recommendations as $recommendation)
                        @php($label = $actionLabels[$recommendation->action] ?? [$recommendation->action, 'badge-buy'])
                        <tr>
                            <td>{{ $recommendation->recommended_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $recommendation->cryptocurrency->symbol }}</td>
                            <td><span class="{{ $label[1] }}">{{ $label[0] }}</span></td>
                            <td>{{ number_format(((float) $recommendation->confidence) * 100, 1, ',', '.') }}%</td>
                            <td>
                                @if($recommendation->market_price_brl)
                                    R$ {{ number_format((float) $recommendation->market_price_brl, 8, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($recommendation->target_rebuy_price_brl)
                                    R$ {{ number_format((float) $recommendation->target_rebuy_price_brl, 8, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($recommendation->expected_quantity_gain_percent !== null)
                                    {{ number_format((float) $recommendation->expected_quantity_gain_percent, 2, ',', '.') }}%
                                @else
                                    -
                                @endif
                            </td>
                            <td style="min-width: 280px;">{{ $recommendation->reason }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-state">Nenhuma recomendação gerada ainda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
