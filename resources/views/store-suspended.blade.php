<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Acesso suspenso</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css'])

    <style>
        @keyframes wa-wiggle {
            0%, 60%, 100% { transform: rotate(0) scale(1); }
            10% { transform: rotate(-14deg) scale(1.15); }
            20% { transform: rotate(12deg) scale(1.15); }
            30% { transform: rotate(-10deg) scale(1.1); }
            40% { transform: rotate(8deg) scale(1.1); }
            50% { transform: rotate(0) scale(1); }
        }
        @keyframes wa-ping {
            0%   { transform: scale(1); opacity: .6; }
            80%, 100% { transform: scale(2); opacity: 0; }
        }
        .wa-icon { animation: wa-wiggle 2.4s ease-in-out infinite; }
        .wa-ring { animation: wa-ping 2.4s ease-out infinite; }
    </style>
</head>
<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-5 sm:pt-0 px-4"
         style="background-image: url('{{ asset('images/login-background.svg') }}'); background-size: cover; background-position: center; background-attachment: fixed;">

        <div class="bg-white rounded-full p-2 shadow-lg">
            <a href="/">
                <img src="{{ asset('images/logo.png') }}" class="w-20 h-20 rounded-full object-cover" alt="Logo">
            </a>
        </div>

        <p class="mt-3 text-white text-sm font-semibold italic tracking-wide">
            app.sistemapedidos.shop
        </p>

        <div class="w-full max-w-sm mt-5 px-6 py-6 bg-white shadow-md overflow-hidden rounded-2xl text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-amber-100">
                <svg class="h-7 w-7 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 9v3.75m0 3.75h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                </svg>
            </div>

            <h1 class="text-2xl font-bold text-gray-800">Acesso suspenso</h1>

            <p class="mt-3 text-gray-600">
                O prazo de pagamento do sistema da loja
                <strong>{{ $store->name }}</strong> venceu.
            </p>
            <p class="mt-2 text-gray-600">
                Entre em contato para regularizar e reativar o acesso.
            </p>

            <a href="https://wa.me/{{ $phone }}" target="_blank" rel="noopener"
               class="mt-6 inline-flex w-full items-center justify-center gap-3 rounded-xl bg-green-600 px-5 py-3 font-semibold text-white hover:bg-green-700">
                <span class="relative inline-flex h-6 w-6 items-center justify-center">
                    <span class="wa-ring absolute inset-0 rounded-full bg-white/60"></span>
                    <svg class="wa-icon relative h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 3C7 3 3 6.6 3 11c0 1.9.8 3.6 2.1 5L4 21l4.4-1.6c1.1.4 2.3.6 3.6.6 5 0 9-3.6 9-8s-4-8-9-8z"/>
                    </svg>
                </span>
                Falar no WhatsApp
            </a>
            <p class="mt-3 text-sm text-gray-500">{{ $phoneDisplay }}</p>

            <form method="POST" action="{{ route('logout') }}" class="mt-5">
                @csrf
                <button type="submit" class="text-sm text-gray-400 hover:text-gray-600 underline">
                    Sair
                </button>
            </form>
        </div>
    </div>
</body>
</html>