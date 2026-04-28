<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TremTrade — Acesso</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .glow-green { box-shadow: 0 0 40px rgba(116, 166, 81, 0.15); }
        .grid-bg {
            background-image:
                linear-gradient(rgba(116,166,81,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(116,166,81,0.04) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .input-field {
            width: 100%;
            background-color: #111226;
            border: 1px solid #2e3154;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            color: #F2F2F2;
            font-size: 0.875rem;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .input-field:focus {
            border-color: #74A651;
            box-shadow: 0 0 0 3px rgba(116, 166, 81, 0.15);
        }
        .input-field::placeholder { color: #6b7280; }
    </style>
</head>
<body class="min-h-screen grid-bg flex items-center justify-center p-4" style="background-color: #00010D;">

    {{-- Background orbs --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -left-40 w-96 h-96 rounded-full opacity-10" style="background: radial-gradient(circle, #74A651, transparent);"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 rounded-full opacity-10" style="background: radial-gradient(circle, #F2A341, transparent);"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] rounded-full opacity-5" style="background: radial-gradient(circle, #F2B950, transparent);"></div>
    </div>

    <div class="relative w-full max-w-md">

        {{-- Card --}}
        <div class="rounded-2xl p-8 glow-green" style="background-color: #0a0b1a; border: 1px solid #1a1c32;">

            {{-- Logo --}}
            <div class="flex flex-col items-center mb-8">
                <img src="{{ asset('img/tremtrade_logo.png') }}" alt="TremTrade" class="h-16 mb-4 object-contain">
                <p class="text-sm" style="color: #6b7280;">Plataforma de DayTrade Automático com IA</p>
            </div>

            {{-- Error message --}}
            @if ($errors->any())
                <div class="mb-4 rounded-lg p-3 text-sm" style="background-color: rgba(239,68,68,0.12); border: 1px solid rgba(239,68,68,0.3); color: #f87171;">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        {{ $errors->first('email') }}
                    </div>
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('login.submit') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-medium mb-1.5" style="color: #9ca3af;">E-mail</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="seu@email.com"
                        required
                        autofocus
                        class="input-field"
                    >
                </div>

                <div>
                    <label class="block text-xs font-medium mb-1.5" style="color: #9ca3af;">Senha</label>
                    <div class="relative">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="••••••••"
                            required
                            class="input-field"
                            style="padding-right: 2.75rem;"
                        >
                        <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2" style="color: #6b7280;">
                            <svg id="eye-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded" style="accent-color: #74A651;">
                        <span class="text-xs" style="color: #9ca3af;">Lembrar acesso</span>
                    </label>
                </div>

                <button type="submit" class="btn-primary w-full mt-2" style="padding: 0.75rem;">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    Entrar na plataforma
                </button>
            </form>

            {{-- Footer --}}
            <div class="mt-6 pt-5 text-center" style="border-top: 1px solid #1a1c32;">
                <p class="text-xs" style="color: #4b5563;">
                    TremTrade &copy; {{ date('Y') }} — Uso pessoal
                </p>
            </div>
        </div>

        {{-- Status indicators --}}
        <div class="flex items-center justify-center gap-4 mt-4">
            <div class="flex items-center gap-1.5">
                <div class="w-1.5 h-1.5 rounded-full animate-pulse" style="background-color: #74A651;"></div>
                <span class="text-xs" style="color: #6b7280;">Bots online</span>
            </div>
            <div class="flex items-center gap-1.5">
                <div class="w-1.5 h-1.5 rounded-full" style="background-color: #F2B950;"></div>
                <span class="text-xs" style="color: #6b7280;">Mercado aberto</span>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
