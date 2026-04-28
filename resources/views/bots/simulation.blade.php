@extends('layouts.app')

@section('title', 'Simulação do Bot')
@section('page-title', 'Simulação do Bot')
@section('page-subtitle', 'Análise de pacotes sem envio de ordens reais')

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
    $decisionLabels = [
        'hold' => ['Aguardar', 'badge-buy'],
        'sell_candidate' => ['Candidato a venda', 'badge-sell'],
        'buy_candidate' => ['Candidato a compra', 'badge-win'],
        'blocked' => ['Bloqueado', 'badge-loss'],
    ];
@endphp

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 xl:grid-cols-4 gap-4 mb-6">
    <div class="stat-card">
        <p class="text-2xl font-bold" style="color: #F2F2F2;">{{ $candidatePackages }}</p>
        <p class="text-xs mt-1" style="color: #6b7280;">Pacotes disponíveis</p>
    </div>
    <div class="stat-card">
        <p class="text-2xl font-bold" style="color: #F2F2F2;">{{ $decisions->where('decision', 'sell_candidate')->count() }}</p>
        <p class="text-xs mt-1" style="color: #6b7280;">Últimos candidatos a venda</p>
    </div>
    <div class="stat-card">
        <p class="text-2xl font-bold" style="color: #F2F2F2;">{{ $orders->count() }}</p>
        <p class="text-xs mt-1" style="color: #6b7280;">Ordens simuladas recentes</p>
    </div>
    <div class="stat-card">
        <p class="text-2xl font-bold" style="color: #F2F2F2;">{{ number_format($feePercent, 3, ',', '.') }}%</p>
        <p class="text-xs mt-1" style="color: #6b7280;">Taxa MB usada no cálculo</p>
    </div>
</div>

<div class="section-card mb-6">
    <div class="section-body flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-sm font-semibold" style="color: #F2F2F2;">Executar análise simulada</h2>
            <p class="text-xs mt-1" style="color: #6b7280;">Calcula margem, taxa de negociação e lucro líquido estimado sem enviar ordem real.</p>
        </div>
        <form method="POST" action="{{ route('bots.simulation.run') }}">
            @csrf
            <button class="btn-primary w-full sm:w-auto" type="submit">Executar simulação</button>
        </form>
    </div>
</div>

<div class="section-card mb-6">
    <div class="section-header">
        <div>
            <h2 class="text-sm font-semibold" style="color: #F2F2F2;">Decisões recentes</h2>
            <p class="text-xs" style="color: #6b7280;">Resultado das últimas análises do bot</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="data-table w-full">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Pacote</th>
                    <th>Preço mercado</th>
                    <th>Margem</th>
                    <th>Alvo</th>
                    <th>Decisão</th>
                    <th>Motivo</th>
                </tr>
            </thead>
            <tbody>
                @forelse($decisions as $decision)
                    @php($label = $decisionLabels[$decision->decision] ?? [$decision->decision, 'badge-buy'])
                    <tr>
                        <td>{{ $decision->decided_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="font-semibold" style="color: #F2F2F2;">{{ $decision->cryptocurrency->symbol }}</div>
                            <div class="text-xs" style="color: #6b7280;">Pacote #{{ $decision->cryptoPackage?->sequence ?? '-' }}</div>
                        </td>
                        <td>
                            @if($decision->market_price_brl)
                                R$ {{ number_format((float) $decision->market_price_brl, 8, ',', '.') }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if($decision->current_margin_percent !== null)
                                {{ number_format((float) $decision->current_margin_percent, 2, ',', '.') }}%
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if($decision->target_margin_percent !== null)
                                {{ number_format((float) $decision->target_margin_percent, 2, ',', '.') }}%
                            @else
                                -
                            @endif
                        </td>
                        <td><span class="{{ $label[1] }}">{{ $label[0] }}</span></td>
                        <td style="max-width: 360px;">{{ $decision->reason }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">Nenhuma simulação executada ainda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="section-card">
    <div class="section-header">
        <div>
            <h2 class="text-sm font-semibold" style="color: #F2F2F2;">Ordens simuladas</h2>
            <p class="text-xs" style="color: #6b7280;">Registros criados quando um pacote atinge a margem</p>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="data-table w-full">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Ativo</th>
                    <th>Tipo</th>
                    <th>Quantidade</th>
                    <th>Preço</th>
                    <th>Taxa estimada</th>
                    <th>Lucro líquido estimado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $order->cryptocurrency->symbol }}</td>
                        <td><span class="badge-sell">{{ strtoupper($order->type) }}</span></td>
                        <td>{{ number_format((float) $order->requested_quantity, 8, ',', '.') }}</td>
                        <td>R$ {{ number_format((float) $order->requested_price_brl, 8, ',', '.') }}</td>
                        <td>R$ {{ number_format((float) $order->fees_brl, 2, ',', '.') }}</td>
                        <td>R$ {{ number_format((float) $order->net_profit_brl, 2, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">Nenhuma ordem simulada criada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
