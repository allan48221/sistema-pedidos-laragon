<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido enviado — {{ $store->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">

      <div class="text-center px-4">
        <div class="text-5xl mb-4">✅</div>
        <h1 class="text-xl font-bold text-gray-800 mb-2">Pedido enviado para a cozinha!</h1>
        <p class="text-gray-500 mb-6">{{ $table->name }} — {{ $store->name }}</p>

        @if ($order && $store->dine_in_estimated_time_min)
            @php
                $minutesToAdd = $store->dine_in_estimated_time_max ?? $store->dine_in_estimated_time_min;
                $estimatedReady = $order->created_at->copy()->addMinutes($minutesToAdd);
            @endphp
            <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-3 mb-6 inline-block">
                <p class="text-xs text-indigo-500 mb-0.5">Previsão para ficar pronto</p>
                <p class="text-lg font-bold text-indigo-700">
                    ⏱ {{ $estimatedReady->format('H:i') }}
                </p>
            </div>
        @endif

        <a href="{{ route('public.table.menu', ['slug' => $store->slug, 'code' => $table->code]) }}"
           class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold">
            Fazer novo pedido
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.saveOrderToHistory && @json($order !== null)) {
                window.saveOrderToHistory('{{ $store->slug }}', {
                    id: {{ $order->id }},
                    total: {{ $order->total }},
                    status: @js($order->status),
                    date: '{{ $order->created_at->format('d/m/Y H:i') }}',
                });
            }
        });
    </script>

</body>
</html>