@extends('layouts.app')

@section('title', 'Portfólio')
@section('page-title', 'Portfólio')
@section('page-subtitle', 'Cadastro de criptomoedas, blocos e pacotes')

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
    .form-label {
        display: block;
        font-size: 0.75rem;
        font-weight: 500;
        color: #9ca3af;
        margin-bottom: 0.375rem;
    }
    .form-input {
        width: 100%;
        background-color: #111226;
        border: 1px solid #2e3154;
        border-radius: 0.5rem;
        padding: 0.625rem 0.875rem;
        color: #F2F2F2;
        font-size: 0.875rem;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-input:focus {
        border-color: #74A651;
        box-shadow: 0 0 0 3px rgba(116, 166, 81, 0.12);
    }
    select.form-input option { background-color: #111226; }
    .alert-success {
        background-color: rgba(116,166,81,0.1);
        border: 1px solid rgba(116,166,81,0.3);
        color: #74A651;
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
        font-size: 0.875rem;
        margin-bottom: 1rem;
    }
    .alert-error {
        background-color: rgba(239,68,68,0.1);
        border: 1px solid rgba(239,68,68,0.25);
        color: #f87171;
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
    $statusLabels = [
        'active' => 'Ativo',
        'depleted' => 'Esgotado',
        'closed' => 'Encerrado',
    ];
@endphp

@if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert-error">
        {{ $errors->first() }}
    </div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <div class="stat-card">
        <p class="text-2xl font-bold" style="color: #F2F2F2;">{{ $stats['cryptocurrencies'] }}</p>
        <p class="text-xs mt-1" style="color: #6b7280;">Criptomoedas cadastradas</p>
    </div>
    <div class="stat-card">
        <p class="text-2xl font-bold" style="color: #F2F2F2;">{{ $stats['blocks'] }}</p>
        <p class="text-xs mt-1" style="color: #6b7280;">Blocos de aquisição</p>
    </div>
    <div class="stat-card">
        <p class="text-2xl font-bold" style="color: #F2F2F2;">{{ $stats['packages'] }}</p>
        <p class="text-xs mt-1" style="color: #6b7280;">Pacotes gerados</p>
    </div>
    <div class="stat-card">
        <p class="text-2xl font-bold" style="color: #F2F2F2;">{{ number_format($stats['available_quantity'], 8, ',', '.') }}</p>
        <p class="text-xs mt-1" style="color: #6b7280;">Quantidade disponível</p>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-4 mb-6">
    <div class="section-card">
        <div class="section-header">
            <div>
                <h2 class="text-sm font-semibold" style="color: #F2F2F2;">Nova criptomoeda</h2>
                <p class="text-xs" style="color: #6b7280;">Ativo monitorado pela estratégia</p>
            </div>
        </div>
        <div class="section-body">
            <form method="POST" action="{{ route('portfolio.cryptocurrencies.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="form-label">Símbolo</label>
                    <input class="form-input" name="symbol" value="{{ old('symbol') }}" placeholder="JASMY">
                </div>
                <div>
                    <label class="form-label">Nome</label>
                    <input class="form-input" name="name" value="{{ old('name') }}" placeholder="JasmyCoin">
                </div>
                <div>
                    <label class="form-label">Par na API</label>
                    <input class="form-input" name="market_symbol" value="{{ old('market_symbol') }}" placeholder="JASMY-BRL">
                </div>
                <div>
                    <label class="form-label">Precisão decimal</label>
                    <input class="form-input" type="number" min="0" max="18" name="decimal_precision" value="{{ old('decimal_precision', 8) }}">
                </div>
                <div class="sm:col-span-2 flex items-center justify-between gap-3">
                    <label class="inline-flex items-center gap-2 text-sm" style="color: #9ca3af;">
                        <input type="checkbox" name="is_active" value="1" checked>
                        Ativo para simulação
                    </label>
                    <button class="btn-primary" type="submit">Cadastrar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="section-card">
        <div class="section-header">
            <div>
                <h2 class="text-sm font-semibold" style="color: #F2F2F2;">Novo bloco</h2>
                <p class="text-xs" style="color: #6b7280;">Divide a aquisição em pacotes com margens escalonadas</p>
            </div>
        </div>
        <div class="section-body">
            <form method="POST" action="{{ route('portfolio.blocks.store') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="form-label">Criptomoeda</label>
                    <select class="form-input" name="cryptocurrency_id">
                        <option value="">Selecione</option>
                        @foreach($cryptocurrencies as $crypto)
                            <option value="{{ $crypto->id }}" @selected(old('cryptocurrency_id') == $crypto->id)>
                                {{ $crypto->symbol }} - {{ $crypto->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Nome do bloco</label>
                    <input class="form-input" name="label" value="{{ old('label') }}" placeholder="Entrada inicial">
                </div>
                <div>
                    <label class="form-label">Quantidade adquirida</label>
                    <input class="form-input" type="number" step="0.00000001" min="0" name="initial_quantity" value="{{ old('initial_quantity') }}" placeholder="50000">
                </div>
                <div>
                    <label class="form-label">Custo unitário em R$</label>
                    <input class="form-input" type="number" step="0.00000001" min="0" name="cost_unit_brl" value="{{ old('cost_unit_brl') }}" placeholder="0,04">
                </div>
                <div>
                    <label class="form-label">Quantidade de pacotes</label>
                    <input class="form-input" type="number" min="1" max="500" name="package_count" value="{{ old('package_count', 50) }}">
                </div>
                <div>
                    <label class="form-label">Data de aquisição</label>
                    <input class="form-input" type="date" name="acquired_at" value="{{ old('acquired_at', now()->toDateString()) }}">
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">Observações</label>
                    <textarea class="form-input" name="notes" rows="2" placeholder="Contexto da entrada">{{ old('notes') }}</textarea>
                </div>
                <div class="sm:col-span-2 flex justify-end">
                    <button class="btn-primary" type="submit">Criar bloco</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
    <div class="section-card">
        <div class="section-header">
            <h2 class="text-sm font-semibold" style="color: #F2F2F2;">Criptomoedas</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table w-full">
                <thead>
                    <tr>
                        <th>Símbolo</th>
                        <th>Par</th>
                        <th>Blocos</th>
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
                            <td>{{ $crypto->acquisition_blocks_count }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-state">Nenhuma criptomoeda cadastrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="section-card xl:col-span-2">
        <div class="section-header">
            <h2 class="text-sm font-semibold" style="color: #F2F2F2;">Blocos e pacotes</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="data-table w-full">
                <thead>
                    <tr>
                        <th>Bloco</th>
                        <th>Qtd.</th>
                        <th>Custo unit.</th>
                        <th>Pacotes</th>
                        <th>Margens</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($blocks as $block)
                        @php
                            $margins = $block->packages
                                ->groupBy(fn ($package) => (string) (float) $package->target_profit_percent)
                                ->map(fn ($items, $margin) => $items->count().'x '.$margin.'%')
                                ->values()
                                ->implode(' / ');
                        @endphp
                        <tr>
                            <td>
                                <div class="font-semibold" style="color: #F2F2F2;">
                                    {{ $block->label ?: 'Bloco #'.$block->id }}
                                </div>
                                <div class="text-xs" style="color: #6b7280;">{{ $block->cryptocurrency->symbol }} · {{ $block->acquired_at->format('d/m/Y') }}</div>
                            </td>
                            <td>{{ number_format((float) $block->initial_quantity, 8, ',', '.') }}</td>
                            <td>R$ {{ number_format((float) $block->cost_unit_brl, 8, ',', '.') }}</td>
                            <td>{{ $block->packages->count() }}</td>
                            <td>{{ $margins ?: '-' }}</td>
                            <td>
                                <span class="badge-win">{{ $statusLabels[$block->status] ?? $block->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">Nenhum bloco cadastrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
