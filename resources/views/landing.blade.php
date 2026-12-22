<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Sistema de Pedidos') }} — Gestão de pedidos para o seu negócio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-white">

    {{-- Cabeçalho --}}
    <header class="border-b border-slate-800">
        <div class="max-w-6xl mx-auto px-6 py-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-9 h-9 rounded-lg object-cover">
                <span class="font-semibold text-lg">{{ config('app.name', 'Sistema de Pedidos') }}</span>
            </div>

            <a href="{{ route('login') }}"
               class="bg-blue-600 hover:bg-blue-500 transition text-white text-sm font-medium px-5 py-2 rounded-lg">
                Entrar
            </a>
        </div>
    </header>

    {{-- Hero --}}
    <section class="max-w-6xl mx-auto px-6 py-24 text-center">
        <span class="inline-block bg-blue-500/10 text-blue-400 text-xs font-medium px-3 py-1 rounded-full border border-blue-500/30 mb-6">
            Feito para pizzarias, lanchonetes e restaurantes
        </span>

        <h1 class="text-4xl sm:text-5xl font-bold leading-tight max-w-3xl mx-auto">
            Gerencie pedidos, delivery e mesas em um único sistema
        </h1>

        <p class="text-slate-400 text-lg mt-6 max-w-xl mx-auto">
            Cardápio online, pedidos em tempo real na cozinha, rastreamento de entregador
            e muito mais — tudo em uma plataforma simples e rápida.
        </p>

        <div class="flex items-center justify-center gap-4 mt-10">
            <a href="{{ route('login') }}"
               class="bg-blue-600 hover:bg-blue-500 transition text-white font-medium px-6 py-3 rounded-lg">
                Acessar o sistema
            </a>
            <a href="#contato"
               class="border border-slate-700 hover:border-slate-500 transition text-white font-medium px-6 py-3 rounded-lg">
                Fale conosco
            </a>
        </div>
    </section>

    {{-- Funcionalidades --}}
    <section class="max-w-6xl mx-auto px-6 py-16 border-t border-slate-800">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
                <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center mb-4 text-xl">
                    🛵
                </div>
                <h3 class="font-semibold mb-2">Delivery online</h3>
                <p class="text-slate-400 text-sm">
                    Cardápio digital com link exclusivo, carrinho de compras e acompanhamento do pedido em tempo real.
                </p>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
                <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center mb-4 text-xl">
                    🍽️
                </div>
                <h3 class="font-semibold mb-2">Atendimento por QR Code</h3>
                <p class="text-slate-400 text-sm">
                    Cliente escaneia o código da mesa e faz o pedido direto pelo celular, sem esperar garçom.
                </p>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
                <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center mb-4 text-xl">
                    🍳
                </div>
                <h3 class="font-semibold mb-2">Painel da cozinha</h3>
                <p class="text-slate-400 text-sm">
                    Pedidos chegam em tempo real, com cronômetro, som de notificação e fluxo de status simples.
                </p>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
                <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center mb-4 text-xl">
                    📍
                </div>
                <h3 class="font-semibold mb-2">Rastreamento de entrega</h3>
                <p class="text-slate-400 text-sm">
                    Cliente acompanha o entregador em um mapa ao vivo, do momento em que sai da loja até a entrega.
                </p>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
                <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center mb-4 text-xl">
                    👥
                </div>
                <h3 class="font-semibold mb-2">Gestão de equipe</h3>
                <p class="text-slate-400 text-sm">
                    O lojista cria e gerencia os acessos da própria equipe de cozinha e entregadores.
                </p>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
                <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center mb-4 text-xl">
                    📊
                </div>
                <h3 class="font-semibold mb-2">Relatórios de vendas</h3>
                <p class="text-slate-400 text-sm">
                    Acompanhe pedidos, faturamento e os produtos mais vendidos por período.
                </p>
            </div>

        </div>
    </section>

    {{-- Contato --}}
    <section id="contato" class="max-w-3xl mx-auto px-6 py-20 text-center border-t border-slate-800">
        <h2 class="text-2xl font-bold mb-3">Quer usar o sistema no seu negócio?</h2>
        <p class="text-slate-400 mb-8">
            Entre em contato para conhecer os planos disponíveis.
        </p>
        <a href="https://wa.me/5591984305884" target="_blank"
           class="inline-block bg-blue-600 hover:bg-blue-500 transition text-white font-medium px-6 py-3 rounded-lg">
            Falar no WhatsApp
        </a>
    </section>

    {{-- Rodapé --}}
    <footer class="border-t border-slate-800 py-8">
        <p class="text-center text-slate-500 text-sm">
            © {{ date('Y') }} {{ config('app.name', 'Sistema de Pedidos') }}. Todos os direitos reservados.
        </p>
    </footer>

</body>
</html>