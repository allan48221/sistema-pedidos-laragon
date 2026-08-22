<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entregas — {{ auth()->user()->store->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100 min-h-screen">

    <header class="bg-gray-800 text-white p-4 flex justify-between items-center">
        <h1 class="text-lg font-bold">🛵 Minhas entregas</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="text-sm text-gray-300 hover:text-white">Sair</button>
        </form>
    </header>

    <div class="p-4 space-y-4">
        @forelse ($deliveries as $delivery)
            <div class="bg-white rounded-lg shadow p-5">

                <div class="flex justify-between items-start mb-3">
                    <div>
                        <h2 class="font-bold text-gray-800">{{ $delivery->order->customer_name }}</h2>
                        <p class="text-sm text-gray-500">{{ $delivery->order->customer_whatsapp }}</p>
                    </div>
                    <span class="text-indigo-600 font-bold">
                        R$ {{ number_format($delivery->order->total, 2, ',', '.') }}
                    </span>
                </div>

                <p class="text-sm text-gray-700 mb-1">
                    📍 {{ $delivery->order->address }}, {{ $delivery->order->address_number }} — {{ $delivery->order->neighborhood }}
                </p>
                @if ($delivery->order->complement)
                    <p class="text-xs text-gray-500 mb-2">{{ $delivery->order->complement }}</p>
                @endif

                <p class="text-sm text-gray-700 mb-3">
                    💳 {{ ucfirst($delivery->order->payment_method) }}
                    @if ($delivery->order->change_for)
                        — Troco para R$ {{ number_format($delivery->order->change_for, 2, ',', '.') }}
                    @endif
                </p>

                <div class="border-t pt-3 mb-3 space-y-1 text-sm text-gray-600">
                    @foreach ($delivery->order->items as $item)
                        <p>{{ $item->quantity }}x {{ $item->product->name }}</p>
                    @endforeach
                </div>

                @if (!$delivery->started_at)
                    <form method="POST" action="{{ route('entregador.deliveries.start', $delivery) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold">
                            Iniciar entrega
                        </button>
                    </form>
                @else
                    <div class="location-tracker" data-delivery-id="{{ $delivery->id }}" data-location-url="{{ route('entregador.deliveries.location', $delivery) }}">
                        <p class="text-center text-sm text-green-600 font-semibold mb-2">📍 Compartilhando localização...</p>
                    </div>

                    <div class="order-chat mb-3" data-order-id="{{ $delivery->order_id }}" data-chat-url="{{ route('entregador.orders.chat', $delivery->order_id) }}" data-history-url="{{ route('order.chat.history', $delivery->order_id) }}">
                        <p class="text-xs font-semibold text-gray-600 mb-1">💬 Chat com o cliente</p>
                        <div class="border rounded-lg h-32 overflow-y-auto p-2 space-y-1 mb-2 bg-gray-50 chat-messages"></div>
                        <div class="flex gap-2">
                            <input type="text" placeholder="Mensagem ao cliente..." class="flex-1 rounded-md border-gray-300 shadow-sm text-sm chat-input">
                            <button type="button" class="bg-indigo-600 text-white px-3 py-2 rounded-lg text-sm chat-send">Enviar</button>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('entregador.deliveries.complete', $delivery) }}"
                          onsubmit="return confirm('Confirmar que a entrega foi concluída?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold">
                            Marcar como entregue
                        </button>
                    </form>
                @endif

            </div>
        @empty
            <p class="text-gray-400 text-center py-20">Nenhuma entrega no momento.</p>
        @endforelse
    </div>

    <script>
        // Para cada entrega já iniciada nesta página, começa a compartilhar localização
        document.querySelectorAll('.location-tracker').forEach(function (el) {
            const locationUrl = el.dataset.locationUrl;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
                ?? '{{ csrf_token() }}';

            if (!navigator.geolocation) {
                return;
            }

            navigator.geolocation.watchPosition(
                function (position) {
                    fetch(locationUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({
                            latitude: position.coords.latitude,
                            longitude: position.coords.longitude,
                        }),
                    });
                },
                function (error) {
                    console.error('Erro de geolocalização:', error);
                    alert('Não foi possível obter sua localização. Verifique se a permissão de localização está ativada para este site. Código do erro: ' + error.code);
                },
                { enableHighAccuracy: true, maximumAge: 5000, timeout: 10000 }
            );
        });

        // Chat com o cliente, para cada entrega em andamento
        document.querySelectorAll('.order-chat').forEach(function (el) {
            const orderId = el.dataset.orderId;
            const chatUrl = el.dataset.chatUrl;
            const historyUrl = el.dataset.historyUrl;
            const messagesBox = el.querySelector('.chat-messages');
            const input = el.querySelector('.chat-input');
            const sendBtn = el.querySelector('.chat-send');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content
                ?? '{{ csrf_token() }}';

            function renderMessage(msg) {
                const div = document.createElement('div');
                div.className = msg.sender === 'entregador' ? 'text-right' : 'text-left';
                div.innerHTML = `<span class="inline-block px-2 py-1 rounded text-xs ${msg.sender === 'entregador' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-800'}">${msg.message}</span>`;
                messagesBox.appendChild(div);
            }

            // Carrega o histórico de mensagens já existentes
            fetch(historyUrl)
                .then(res => res.json())
                .then(data => {
                    data.messages.forEach(renderMessage);
                    messagesBox.scrollTop = messagesBox.scrollHeight;
                });

            // Escuta novas mensagens em tempo real
            window.Echo.channel('order.' + orderId + '.chat')
                .listen('.chat.message', function (e) {
                    renderMessage(e);
                    messagesBox.scrollTop = messagesBox.scrollHeight;
                });

            function send() {
                const message = input.value.trim();
                if (!message) return;
                input.value = '';

                fetch(chatUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ message }),
                });
            }

            sendBtn.addEventListener('click', send);
            input.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') send();
            });
        });
    </script>

</body>
</html>