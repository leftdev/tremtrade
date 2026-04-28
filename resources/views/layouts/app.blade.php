<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TremTrade') — TremTrade</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .sidebar { width: 240px; min-width: 240px; }
        @media (max-width: 768px) {
            .sidebar { width: 100%; min-width: unset; }
            .sidebar-desktop { display: none; }
        }
        .price-up { color: #74A651; }
        .price-down { color: #ef4444; }
    </style>
    @stack('styles')
</head>
<body style="background-color: #00010D; color: #F2F2F2; font-family: 'Inter', sans-serif; min-height: 100vh; display: flex;">

    {{-- Sidebar --}}
    <aside class="sidebar sidebar-desktop flex flex-col fixed top-0 left-0 h-full z-30" style="background-color: #0a0b1a; border-right: 1px solid #1a1c32;">

        {{-- Logo --}}
        <div class="p-5" style="border-bottom: 1px solid #1a1c32;">
            <img src="{{ asset('img/tremtrade_logo.png') }}" alt="TremTrade" class="h-10 object-contain">
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 p-3 space-y-1 overflow-y-auto">
            <p class="text-xs font-semibold px-3 pb-1 pt-2 uppercase tracking-wider" style="color: #4b5563;">Geral</p>

            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('portfolio.index') }}" class="sidebar-link {{ request()->routeIs('portfolio.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18"/>
                </svg>
                Portfólio
            </a>

            <a href="#" class="sidebar-link">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                </svg>
                Operações
            </a>

            <p class="text-xs font-semibold px-3 pb-1 pt-4 uppercase tracking-wider" style="color: #4b5563;">Automação</p>

            <a href="{{ route('bots.simulation') }}" class="sidebar-link {{ request()->routeIs('bots.simulation') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2h-2"/>
                </svg>
                Bots
                <span class="ml-auto text-xs px-1.5 py-0.5 rounded-full font-semibold" style="background-color: rgba(116,166,81,0.2); color: #74A651;">3</span>
            </a>

            <a href="{{ route('ai-strategy.index') }}" class="sidebar-link {{ request()->routeIs('ai-strategy.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
                Estratégias IA
            </a>

            <a href="#" class="sidebar-link">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                Alertas
            </a>

            <p class="text-xs font-semibold px-3 pb-1 pt-4 uppercase tracking-wider" style="color: #4b5563;">Conta</p>

            <a href="{{ route('profile') }}" class="sidebar-link {{ request()->routeIs('profile*') ? 'active' : '' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                Configurações
            </a>
        </nav>

        {{-- User info + logout --}}
        <div class="p-3" style="border-top: 1px solid #1a1c32;">
            <div class="flex items-center gap-3 p-2 rounded-lg" style="background-color: #111226;">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0" style="background: linear-gradient(135deg, #74A651, #F2A341);">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium truncate" style="color: #F2F2F2;">{{ auth()->user()->name }}</p>
                    <p class="text-xs truncate" style="color: #6b7280;">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Sair" class="p-1 rounded transition-colors" style="color: #6b7280;" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#6b7280'">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main area --}}
    <div class="flex-1 flex flex-col" style="margin-left: 240px; min-height: 100vh;">

        {{-- Top bar --}}
        <header class="sticky top-0 z-20 flex items-center justify-between px-6 py-3" style="background-color: rgba(10,11,26,0.9); border-bottom: 1px solid #1a1c32; backdrop-filter: blur(12px);">
            <div>
                <h1 class="text-base font-semibold" style="color: #F2F2F2;">@yield('page-title', 'Dashboard')</h1>
                <p class="text-xs" style="color: #6b7280;">@yield('page-subtitle', date('l, d \d\e F \d\e Y'))</p>
            </div>

            <div class="flex items-center gap-3">
                {{-- Market status --}}
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs" style="background-color: #111226; border: 1px solid #1a1c32;">
                    <div class="w-1.5 h-1.5 rounded-full animate-pulse" style="background-color: #74A651;"></div>
                    <span style="color: #9ca3af;">Mercado 24/7</span>
                </div>

                {{-- Price ticker --}}
                <div class="hidden md:flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium" style="background-color: #111226; border: 1px solid #1a1c32; color: #74A651;">
                    <span style="color: #6b7280;">BTC</span>
                    R$ 312.450
                    <span class="text-xs">▲ 2,4%</span>
                </div>

                {{-- Notifications --}}
                <button class="relative p-2 rounded-lg transition-colors" style="background-color: #111226; border: 1px solid #1a1c32; color: #9ca3af;" onmouseover="this.style.color='#F2F2F2'" onmouseout="this.style.color='#9ca3af'">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span class="absolute top-1 right-1 w-2 h-2 rounded-full" style="background-color: #F2A341;"></span>
                </button>
            </div>
        </header>

        {{-- Page content --}}
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
