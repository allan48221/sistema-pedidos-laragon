<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acompanhar Pedido — {{ $order->store->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-50 min-h-screen">

    <div class="max-w-md mx-auto px-4 py-8">
        <h1 class="text-xl font-bold text-gray-800 mb-1">{{ $order->store->name }}</h1>
        <p class="text-gray-500 text-sm mb-6">Pedido #{{ $order->id }}</p>

        @php
            $steps = ['recebido' => 'Pedido recebido', 'em_preparo' => 'Em preparo', 'pronto' => 'Pronto', 'saiu_para_entrega' => 'Saiu para entrega', 'entregue' => 'Entregue'];
            $currentIndex = array_search($order->status, array_keys($steps));
        @endphp

        <div class="bg-white rounded-lg shadow p-6 mb-6">
            @if ($order->status === 'cancelado')
                <div class="text-center">
                    <p class="text-red-600 font-semibold mb-2">❌ Pedido cancelado</p>
                    @if ($order->cancellation_reason)
                        <p class="text-sm text-gray-600 bg-red-50 rounded-lg p-3">{{ $order->cancellation_reason }}</p>
                    @endif
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($steps as $key => $label)
                        <div class="flex items-center gap-3">
                            <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold
                                {{ $loop->index <= $currentIndex ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-400' }}">
                                {{ $loop->index <= $currentIndex ? '✓' : '' }}
                            </div>
                            <span class="{{ $loop->index <= $currentIndex ? 'text-gray-800 font-medium' : 'text-gray-400' }}">
                                {{ $label }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Mapa (só aparece quando o pedido saiu para entrega) --}}
        @if ($order->status === 'saiu_para_entrega' && $order->delivery)
            <div class="bg-white rounded-lg shadow p-4 mb-6">
                <h2 class="font-semibold text-gray-800 mb-3">🛵 Acompanhe seu entregador</h2>
                @if ($order->delivery->latitude && $order->delivery->longitude)
                    <div id="map" style="height: 300px; border-radius: 8px;"></div>
                @else
                    <p class="text-sm text-gray-500 text-center py-10">
                        Aguardando o entregador compartilhar a localização...
                    </p>
                @endif
            </div>
        @endif

        {{-- Chat --}}
        @if (in_array($order->status, ['recebido', 'em_preparo', 'pronto', 'saiu_para_entrega']))
            <div class="bg-white rounded-lg shadow p-4 mb-6" x-data="orderChat({{ $order->id }}, '{{ route('public.order.chat', $order) }}')">
                <h2 class="font-semibold text-gray-800 mb-3">
                    💬 Falar com <span x-text="chatTarget"></span>
                </h2>

                <div class="border rounded-lg h-48 overflow-y-auto p-3 space-y-2 mb-3 bg-gray-50" x-ref="messagesBox">
                    <template x-for="(msg, i) in messages" :key="i">
                        <div :class="msg.sender === 'cliente' ? 'text-right' : 'text-left'">
                            <span class="inline-block px-3 py-1 rounded-lg text-sm"
                                  :class="msg.sender === 'cliente' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-800'"
                                  x-text="msg.message"></span>
                            <p class="text-xs text-gray-400 mt-0.5" x-text="msg.time"></p>
                        </div>
                    </template>
                    <template x-if="messages.length === 0">
                        <p class="text-gray-400 text-sm text-center py-6">Nenhuma mensagem ainda.</p>
                    </template>
                </div>

                <form @submit.prevent="send()" class="flex gap-2">
                    <input type="text" x-model="newMessage" placeholder="Digite sua mensagem..."
                        class="flex-1 rounded-md border-gray-300 shadow-sm text-sm">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                        Enviar
                    </button>
                </form>
            </div>
        @endif

        <div class="bg-white rounded-lg shadow p-6">
    <h2 class="font-semibold text-gray-800 mb-3">Itens do pedido</h2>
    <div class="space-y-3 text-sm">
        @foreach ($order->items as $item)
            <div class="border-b pb-2 last:border-b-0 last:pb-0">
                <div class="flex justify-between">
                    <span>{{ $item->quantity }}x {{ $item->product->name }}</span>
                    <span>R$ {{ number_format($item->price * $item->quantity, 2, ',', '.') }}</span>
                </div>

                @if ($item->addons->isNotEmpty())
    <div class="text-xs text-gray-500 mt-1">
        @foreach ($item->addons as $addon)
            <p>+ {{ $addon->productAddon->name }} (R$ {{ number_format($addon->price, 2, ',', '.') }})</p>
        @endforeach
    </div>
@endif

                @if ($item->notes)
                    <p class="text-xs text-gray-400 italic mt-1">
                        Obs: {{ $item->notes }}
                    </p>
                @endif
            </div>
        @endforeach
    </div>
    <div class="flex justify-between font-bold mt-3 pt-3 border-t">
        <span>Total</span>
        <span>R$ {{ number_format($order->total, 2, ',', '.') }}</span>
    </div>
</div>
    </div>

    <script>
        function orderChat(orderId, chatUrl) {
            return {
                messages: [],
                newMessage: '',
                chatTarget: '{{ $order->status === "saiu_para_entrega" ? "o entregador" : "a cozinha" }}',

                init() {
    fetch(`/pedido/${orderId}/chat/history`)
        .then(res => res.json())
        .then(data => {
            this.messages = data.messages;
            this.$nextTick(() => {
                this.$refs.messagesBox.scrollTop = this.$refs.messagesBox.scrollHeight;
            });
        });

    window.Echo.channel('order.' + orderId + '.chat')
        .listen('.chat.message', (e) => {
            this.messages.push(e);
            this.$nextTick(() => {
                this.$refs.messagesBox.scrollTop = this.$refs.messagesBox.scrollHeight;
            });
        });
},

                send() {
                    if (!this.newMessage.trim()) return;

                    const message = this.newMessage;
                    this.newMessage = '';

                    fetch(chatUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ message }),
                    });
                },
            };
        }
    </script>

    @if ($order->status === 'saiu_para_entrega' && $order->delivery && $order->delivery->latitude && $order->delivery->longitude)
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const initialLat = {{ $order->delivery->latitude }};
                const initialLng = {{ $order->delivery->longitude }};

                const map = L.map('map').setView([initialLat, initialLng], 15);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors',
                }).addTo(map);

                const deliveryIcon = L.divIcon({
                    html: '🛵',
                    className: 'text-2xl',
                    iconSize: [30, 30],
                });

                let marker = L.marker([initialLat, initialLng], { icon: deliveryIcon }).addTo(map);

                window.Echo.channel('order.{{ $order->id }}.tracking')
                    .listen('.location.updated', (e) => {
                        const newLatLng = [e.latitude, e.longitude];
                        marker.setLatLng(newLatLng);
                        map.panTo(newLatLng);
                    });
            });
        </script>
    @endif

</body>
</html>