@extends('layouts.app')

@section('title', 'Perfil')
@section('page-title', 'Meu Perfil')
@section('page-subtitle', 'Gerencie suas informações pessoais e preferências')

@push('styles')
<style>
    .section-card {
        background-color: #0a0b1a;
        border: 1px solid #1a1c32;
        border-radius: 0.75rem;
        overflow: hidden;
        margin-bottom: 1.25rem;
    }
    .section-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #1a1c32;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .section-body {
        padding: 1.5rem;
    }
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
    .form-input::placeholder { color: #4b5563; }
    .form-input:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    select.form-input option { background-color: #111226; }
    .toggle-wrapper {
        position: relative;
        display: inline-block;
        width: 44px;
        height: 24px;
        flex-shrink: 0;
    }
    .toggle-wrapper input { opacity: 0; width: 0; height: 0; }
    .toggle-slider {
        position: absolute;
        inset: 0;
        background-color: #2e3154;
        border-radius: 9999px;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .toggle-slider:before {
        content: "";
        position: absolute;
        width: 18px;
        height: 18px;
        left: 3px;
        top: 3px;
        background-color: #6b7280;
        border-radius: 50%;
        transition: transform 0.2s, background-color 0.2s;
    }
    input:checked + .toggle-slider { background-color: rgba(116,166,81,0.3); }
    input:checked + .toggle-slider:before {
        transform: translateX(20px);
        background-color: #74A651;
    }
    .alert-success {
        background-color: rgba(116,166,81,0.1);
        border: 1px solid rgba(116,166,81,0.3);
        color: #74A651;
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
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
    .field-error {
        font-size: 0.75rem;
        color: #f87171;
        margin-top: 0.25rem;
    }
    .avatar-ring {
        background: linear-gradient(135deg, #74A651, #F2A341);
        padding: 3px;
        border-radius: 50%;
    }
    .avatar-inner {
        background-color: #0a0b1a;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: #F2F2F2;
    }
    .danger-zone {
        border-color: rgba(239,68,68,0.25) !important;
    }
    .danger-zone .section-header {
        border-color: rgba(239,68,68,0.15);
    }
    .stat-mini {
        background-color: #111226;
        border: 1px solid #1a1c32;
        border-radius: 0.625rem;
        padding: 1rem;
        text-align: center;
    }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto">

    {{-- Profile header --}}
    <div class="section-card mb-5">
        <div class="section-body">
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5">

                {{-- Avatar --}}
                <div class="avatar-ring w-20 h-20 flex-shrink-0">
                    <div class="avatar-inner w-full h-full" style="font-size: 1.75rem;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                </div>

                {{-- Info --}}
                <div class="flex-1 text-center sm:text-left">
                    <h2 class="text-xl font-bold" style="color: #F2F2F2;">{{ $user->name }}</h2>
                    <p class="text-sm mt-0.5" style="color: #9ca3af;">{{ $user->email }}</p>
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 mt-3">
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full" style="background-color: rgba(116,166,81,0.15); color: #74A651;">
                            <span class="w-1.5 h-1.5 rounded-full bg-current inline-block"></span>
                            Conta ativa
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full" style="background-color: rgba(242,185,80,0.12); color: #F2B950;">
                            Uso pessoal
                        </span>
                        <span class="text-xs" style="color: #4b5563;">
                            Membro desde {{ $user->created_at->format('M/Y') }}
                        </span>
                    </div>
                </div>

                {{-- Mini stats --}}
                <div class="grid grid-cols-3 gap-2 w-full sm:w-auto">
                    <div class="stat-mini">
                        <p class="text-lg font-bold" style="color: #74A651;">142</p>
                        <p class="text-xs mt-0.5" style="color: #6b7280;">Operações</p>
                    </div>
                    <div class="stat-mini">
                        <p class="text-lg font-bold" style="color: #F2B950;">3</p>
                        <p class="text-xs mt-0.5" style="color: #6b7280;">Bots</p>
                    </div>
                    <div class="stat-mini">
                        <p class="text-lg font-bold" style="color: #F2A341;">68%</p>
                        <p class="text-xs mt-0.5" style="color: #6b7280;">Acerto</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Informações Pessoais --}}
    <div class="section-card">
        <div class="section-header">
            <div class="p-1.5 rounded-lg" style="background-color: rgba(116,166,81,0.15);">
                <svg class="w-4 h-4" style="color: #74A651;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-semibold" style="color: #F2F2F2;">Informações Pessoais</h3>
                <p class="text-xs" style="color: #6b7280;">Nome, e-mail e contato</p>
            </div>
        </div>
        <div class="section-body">

            @if(session('success_info'))
            <div class="alert-success">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('success_info') }}
            </div>
            @endif

            <form method="POST" action="{{ route('profile.info') }}">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="form-label">Nome completo</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                               placeholder="Seu nome" class="form-input @error('name') border-red-500 @enderror">
                        @error('name')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="form-label">E-mail</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                               placeholder="seu@email.com" class="form-input @error('email') border-red-500 @enderror">
                        @error('email')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="form-label">Telefone <span style="color: #4b5563;">(opcional)</span></label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                               placeholder="+55 11 99999-9999" class="form-input @error('phone') border-red-500 @enderror">
                        @error('phone')<p class="field-error">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="form-label">Fuso horário</label>
                        <select name="timezone" class="form-input @error('timezone') border-red-500 @enderror">
                            @php
                                $timezones = [
                                    'America/Sao_Paulo'    => 'Brasília (GMT-3)',
                                    'America/Manaus'       => 'Manaus (GMT-4)',
                                    'America/Belem'        => 'Belém (GMT-3)',
                                    'America/Fortaleza'    => 'Fortaleza (GMT-3)',
                                    'America/Noronha'      => 'Fernando de Noronha (GMT-2)',
                                    'America/New_York'     => 'Nova York (GMT-5)',
                                    'America/Chicago'      => 'Chicago (GMT-6)',
                                    'America/Los_Angeles'  => 'Los Angeles (GMT-8)',
                                    'Europe/London'        => 'Londres (GMT+0)',
                                    'Europe/Berlin'        => 'Berlim (GMT+1)',
                                    'Asia/Tokyo'           => 'Tóquio (GMT+9)',
                                    'Asia/Singapore'       => 'Singapura (GMT+8)',
                                    'UTC'                  => 'UTC (GMT+0)',
                                ];
                                $current = old('timezone', $user->timezone ?? 'America/Sao_Paulo');
                            @endphp
                            @foreach($timezones as $tz => $label)
                                <option value="{{ $tz }}" @selected($current === $tz)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('timezone')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="btn-primary" style="padding: 0.5rem 1.25rem; font-size: 0.875rem;">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Salvar informações
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Segurança --}}
    <div class="section-card">
        <div class="section-header">
            <div class="p-1.5 rounded-lg" style="background-color: rgba(242,185,80,0.12);">
                <svg class="w-4 h-4" style="color: #F2B950;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-semibold" style="color: #F2F2F2;">Segurança</h3>
                <p class="text-xs" style="color: #6b7280;">Altere sua senha de acesso</p>
            </div>
        </div>
        <div class="section-body">

            @if(session('success_password'))
            <div class="alert-success">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('success_password') }}
            </div>
            @endif

            @if($errors->has('current_password'))
            <div class="alert-error">{{ $errors->first('current_password') }}</div>
            @endif

            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="form-label">Senha atual</label>
                        <input type="password" name="current_password" placeholder="••••••••"
                               class="form-input @error('current_password') border-red-500 @enderror">
                    </div>
                    <div>
                        <label class="form-label">Nova senha</label>
                        <input type="password" name="password" placeholder="••••••••"
                               class="form-input @error('password') border-red-500 @enderror">
                        @error('password')<p class="field-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="form-label">Confirmar nova senha</label>
                        <input type="password" name="password_confirmation" placeholder="••••••••"
                               class="form-input">
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <p class="text-xs" style="color: #4b5563;">Mín. 8 caracteres, letras maiúsculas, minúsculas e números.</p>
                    <button type="submit" class="btn-primary" style="padding: 0.5rem 1.25rem; font-size: 0.875rem; background-color: #F2B950; color: #00010D;">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                        </svg>
                        Alterar senha
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Chaves de Exchange --}}
    <div class="section-card">
        <div class="section-header">
            <div class="p-1.5 rounded-lg" style="background-color: rgba(242,163,65,0.12);">
                <svg class="w-4 h-4" style="color: #F2A341;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="text-sm font-semibold" style="color: #F2F2F2;">Chaves de Exchange</h3>
                <p class="text-xs" style="color: #6b7280;">Conecte suas exchanges para os bots operarem</p>
            </div>
            <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background-color: rgba(242,163,65,0.15); color: #F2A341;">Em breve</span>
        </div>
        <div class="section-body">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @foreach([
                    ['name' => 'Binance', 'color' => '#F2B950', 'connected' => false],
                    ['name' => 'Bybit', 'color' => '#F2A341', 'connected' => false],
                    ['name' => 'OKX', 'color' => '#74A651', 'connected' => false],
                ] as $exchange)
                <div class="rounded-lg p-4 flex items-center justify-between" style="background-color: #111226; border: 1px solid #1a1c32; opacity: 0.7;">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold" style="background-color: rgba(255,255,255,0.05); color: {{ $exchange['color'] }};">
                            {{ substr($exchange['name'], 0, 2) }}
                        </div>
                        <div>
                            <p class="text-sm font-medium" style="color: #F2F2F2;">{{ $exchange['name'] }}</p>
                            <p class="text-xs" style="color: #4b5563;">Não conectada</p>
                        </div>
                    </div>
                    <button disabled class="text-xs px-3 py-1.5 rounded-lg" style="background-color: #1a1c32; color: #4b5563; cursor: not-allowed;">
                        Conectar
                    </button>
                </div>
                @endforeach
            </div>
            <p class="text-xs mt-3 text-center" style="color: #4b5563;">Integração com exchanges disponível na próxima versão.</p>
        </div>
    </div>

    {{-- Notificações --}}
    <div class="section-card">
        <div class="section-header">
            <div class="p-1.5 rounded-lg" style="background-color: rgba(116,166,81,0.12);">
                <svg class="w-4 h-4" style="color: #74A651;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-semibold" style="color: #F2F2F2;">Notificações</h3>
                <p class="text-xs" style="color: #6b7280;">O que você quer ser avisado</p>
            </div>
        </div>
        <div class="section-body">

            @if(session('success_notifications'))
            <div class="alert-success">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('success_notifications') }}
            </div>
            @endif

            <form method="POST" action="{{ route('profile.notifications') }}" id="form-notifications">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <div class="flex items-center justify-between py-3" style="border-bottom: 1px solid #111226;">
                        <div>
                            <p class="text-sm font-medium" style="color: #F2F2F2;">Confirmação de operações</p>
                            <p class="text-xs mt-0.5" style="color: #6b7280;">Receber aviso a cada trade executado pelos bots</p>
                        </div>
                        <label class="toggle-wrapper">
                            <input type="checkbox" name="notify_trades" value="1"
                                   {{ $user->notify_trades ? 'checked' : '' }}
                                   onchange="document.getElementById('form-notifications').submit()">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="flex items-center justify-between py-3" style="border-bottom: 1px solid #111226;">
                        <div>
                            <p class="text-sm font-medium" style="color: #F2F2F2;">Alertas de mercado</p>
                            <p class="text-xs mt-0.5" style="color: #6b7280;">Notificações de variações bruscas e sinais da IA</p>
                        </div>
                        <label class="toggle-wrapper">
                            <input type="checkbox" name="notify_alerts" value="1"
                                   {{ $user->notify_alerts ? 'checked' : '' }}
                                   onchange="document.getElementById('form-notifications').submit()">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="flex items-center justify-between py-3" style="opacity: 0.45;">
                        <div>
                            <p class="text-sm font-medium" style="color: #F2F2F2;">Relatório semanal</p>
                            <p class="text-xs mt-0.5" style="color: #6b7280;">Resumo de performance toda segunda-feira</p>
                        </div>
                        <label class="toggle-wrapper" title="Em breve">
                            <input type="checkbox" disabled>
                            <span class="toggle-slider" style="cursor: not-allowed;"></span>
                        </label>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Sessão / Acesso --}}
    <div class="section-card">
        <div class="section-header">
            <div class="p-1.5 rounded-lg" style="background-color: rgba(116,166,81,0.12);">
                <svg class="w-4 h-4" style="color: #74A651;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-semibold" style="color: #F2F2F2;">Sessão atual</h3>
                <p class="text-xs" style="color: #6b7280;">Informações do acesso em curso</p>
            </div>
        </div>
        <div class="section-body">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="rounded-lg p-3" style="background-color: #111226; border: 1px solid #1a1c32;">
                    <p class="text-xs mb-1" style="color: #6b7280;">Último acesso</p>
                    <p class="text-sm font-medium" style="color: #F2F2F2;">{{ now()->format('d/m/Y H:i') }}</p>
                </div>
                <div class="rounded-lg p-3" style="background-color: #111226; border: 1px solid #1a1c32;">
                    <p class="text-xs mb-1" style="color: #6b7280;">Membro desde</p>
                    <p class="text-sm font-medium" style="color: #F2F2F2;">{{ $user->created_at->format('d/m/Y') }}</p>
                </div>
                <div class="rounded-lg p-3" style="background-color: #111226; border: 1px solid #1a1c32;">
                    <p class="text-xs mb-1" style="color: #6b7280;">Fuso horário</p>
                    <p class="text-sm font-medium" style="color: #F2F2F2;">{{ $user->timezone ?? 'America/Sao_Paulo' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Zona de perigo --}}
    <div class="section-card danger-zone">
        <div class="section-header">
            <div class="p-1.5 rounded-lg" style="background-color: rgba(239,68,68,0.12);">
                <svg class="w-4 h-4" style="color: #f87171;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-sm font-semibold" style="color: #f87171;">Zona de Perigo</h3>
                <p class="text-xs" style="color: #6b7280;">Ações irreversíveis na conta</p>
            </div>
        </div>
        <div class="section-body">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 p-4 rounded-lg" style="background-color: rgba(239,68,68,0.05); border: 1px solid rgba(239,68,68,0.15);">
                <div>
                    <p class="text-sm font-medium" style="color: #F2F2F2;">Encerrar conta</p>
                    <p class="text-xs mt-0.5" style="color: #6b7280;">Remove permanentemente todos os dados, bots e histórico de operações.</p>
                </div>
                <button
                    type="button"
                    onclick="document.getElementById('modal-delete').classList.remove('hidden')"
                    class="flex-shrink-0 text-sm font-medium px-4 py-2 rounded-lg transition-colors"
                    style="background-color: rgba(239,68,68,0.12); color: #f87171; border: 1px solid rgba(239,68,68,0.3);"
                    onmouseover="this.style.backgroundColor='rgba(239,68,68,0.2)'"
                    onmouseout="this.style.backgroundColor='rgba(239,68,68,0.12)'">
                    Excluir conta
                </button>
            </div>
        </div>
    </div>

</div>

{{-- Modal de confirmação de exclusão --}}
<div id="modal-delete" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" style="background-color: rgba(0,0,0,0.7); backdrop-filter: blur(4px);">
    <div class="w-full max-w-sm rounded-2xl p-6" style="background-color: #0a0b1a; border: 1px solid rgba(239,68,68,0.3);">
        <div class="flex items-center gap-3 mb-4">
            <div class="p-2 rounded-full" style="background-color: rgba(239,68,68,0.12);">
                <svg class="w-5 h-5" style="color: #f87171;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h4 class="text-base font-semibold" style="color: #F2F2F2;">Excluir conta?</h4>
        </div>
        <p class="text-sm mb-5" style="color: #9ca3af;">
            Esta ação é permanente. Todos os seus dados, bots e histórico serão excluídos sem possibilidade de recuperação.
        </p>
        <div class="flex gap-3">
            <button type="button"
                onclick="document.getElementById('modal-delete').classList.add('hidden')"
                class="flex-1 py-2 rounded-lg text-sm font-medium transition-colors"
                style="background-color: #1a1c32; color: #9ca3af;"
                onmouseover="this.style.backgroundColor='#2e3154'"
                onmouseout="this.style.backgroundColor='#1a1c32'">
                Cancelar
            </button>
            <button type="button"
                class="flex-1 py-2 rounded-lg text-sm font-medium"
                style="background-color: rgba(239,68,68,0.15); color: #f87171; border: 1px solid rgba(239,68,68,0.3); cursor: not-allowed; opacity: 0.6;"
                title="Funcionalidade em desenvolvimento">
                Confirmar exclusão
            </button>
        </div>
    </div>
</div>

@endsection
