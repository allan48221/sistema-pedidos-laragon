<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cozinha — {{ auth()->user()->store->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100 min-h-screen">

    <div x-data="kitchen()">

        {{-- Header com contadores --}}
        <header class="bg-gray-900 text-white p-4 sticky top-0 z-20 shadow-lg">
            <div class="flex justify-between items-center mb-3">
                <h1 class="text-xl font-bold">🍳 {{ auth()->user()->store->name }}</h1>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm text-gray-400 hover:text-white">Sair</button>
                </form>
            </div>

            <div class="grid grid-cols-3 gap-2">
                <div class="bg-yellow-500/20 border border-yellow-500 rounded-lg py-2 text-center">
                    <p class="text-2xl font-bold text-yellow-400" x-text="countByStatus('recebido')"></p>
                    <p class="text-xs text-yellow-200">Aguardando</p>
                </div>
                <div class="bg-blue-500/20 border border-blue-500 rounded-lg py-2 text-center">
                    <p class="text-2xl font-bold text-blue-400" x-text="countByStatus('em_preparo')"></p>
                    <p class="text-xs text-blue-200">Em preparo</p>
                </div>
                <div class="bg-green-500/20 border border-green-500 rounded-lg py-2 text-center">
                    <p class="text-2xl font-bold text-green-400" x-text="countByStatus('pronto')"></p>
                    <p class="text-xs text-green-200">Prontos</p>
                </div>
            </div>
        </header>

        <div class="p-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <template x-for="order in sortedOrders()" :key="order.id">
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-8 transition-all"
                         :class="{
                            'border-yellow-400': order.status === 'recebido',
                            'border-blue-500': order.status === 'em_preparo',
                            'border-green-500': order.status === 'pronto',
                            'ring-4 ring-red-400 animate-pulse': isLate(order),
                         }">

                        <div class="p-5">
                            {{-- Cabeçalho do card --}}
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <h2 class="text-xl font-black text-gray-800">#<span x-text="order.id"></span></h2>
                                    <p class="text-xs font-mono text-gray-400 mt-0.5" x-text="elapsedTime(order)"></p>
                                </div>
                                <span class="text-xs font-bold px-3 py-1.5 rounded-full"
                                      :class="order.type === 'delivery' ? 'bg-orange-100 text-orange-700' : 'bg-indigo-100 text-indigo-700'"
                                      x-text="order.type === 'delivery' ? '🛵 DELIVERY' : '🍽️ ' + (order.table_name || 'LOCAL')">
                                </span>
                            </div>

                            {{-- Barra de progresso visual --}}
                            <div class="flex gap-1 mb-3">
                                <div class="h-1.5 flex-1 rounded-full"
                                     :class="['recebido','em_preparo','pronto'].indexOf(order.status) >= 0 ? 'bg-yellow-400' : 'bg-gray-200'"></div>
                                <div class="h-1.5 flex-1 rounded-full"
                                     :class="['em_preparo','pronto'].indexOf(order.status) >= 0 ? 'bg-blue-500' : 'bg-gray-200'"></div>
                                <div class="h-1.5 flex-1 rounded-full"
                                     :class="order.status === 'pronto' ? 'bg-green-500' : 'bg-gray-200'"></div>
                            </div>

                            <template x-if="order.customer_name">
                                <p class="text-sm text-gray-500 mb-2 font-medium" x-text="order.customer_name"></p>
                            </template>

                            {{-- Itens --}}
                            <div class="bg-gray-50 rounded-lg p-3 mb-4 space-y-2">
                                <template x-for="(item, i) in order.items" :key="i">
                                    <div class="text-sm border-b border-gray-200 last:border-b-0 pb-2 last:pb-0">
                                        <p class="font-bold text-gray-800" x-text="item.quantity + 'x ' + item.product_name"></p>
                                        <template x-if="item.addons.length > 0">
                                            <p class="text-xs text-gray-500" x-text="item.addons.join(', ')"></p>
                                        </template>
                                        <template x-if="item.notes">
                                            <p class="text-xs text-red-600 italic font-semibold" x-text="'⚠ ' + item.notes"></p>
                                        </template>
                                    </div>
                                </template>
                            </div>

                            {{-- Ações --}}
                            <div class="flex flex-col gap-2">

                                {{-- Delivery sem pagamento tratado ainda --}}
                                <template x-if="order.status === 'recebido' && order.type === 'delivery' && !order.payment_status">
                                    <div class="flex flex-col gap-2">
                                        <p class="text-xs text-gray-500 font-bold">Confirmar pagamento:</p>
                                        <button @click="confirmPayment(order.id, 'confirmado')"
                                            class="w-full bg-green-600 hover:bg-green-700 text-white py-2.5 rounded-lg font-bold text-sm">
                                            ✅ Pagamento confirmado
                                        </button>
                                        <button @click="confirmPayment(order.id, 'pagamento_na_entrega')"
                                            class="w-full bg-amber-500 hover:bg-amber-600 text-white py-2.5 rounded-lg font-bold text-sm">
                                            💰 Pagamento será feito na entrega
                                        </button>
                                    </div>
                                </template>

                                {{-- Local, ou delivery já com pagamento tratado --}}
                                <template x-if="order.status === 'recebido' && (order.type === 'local' || order.payment_status)">
                                    <button @click="updateStatus(order.id, 'em_preparo')"
                                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-bold text-base transition">
                                        ✓ Aceitar Pedido
                                    </button>
                                </template>

                                <template x-if="order.status === 'em_preparo'">
                                    <button @click="updateStatus(order.id, 'pronto')"
                                        class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-bold text-base transition">
                                        ✓ Marcar Pronto
                                    </button>
                                </template>

                                <template x-if="order.status === 'pronto' && order.type === 'local'">
                                    <div class="w-full bg-green-50 text-green-700 py-3 rounded-lg font-bold text-sm text-center border-2 border-green-200">
                                        ✅ Aguardando retirada na mesa
                                    </div>
                                </template>

                                <template x-if="order.status === 'pronto' && order.type === 'delivery'">
                                    <div>
                                        <p class="text-xs text-gray-500 mb-1 font-bold">🛵 Escolha o entregador:</p>
                                        <div class="grid grid-cols-2 gap-2">
                                            <template x-for="entregador in entregadores" :key="entregador.id">
                                                <button @click="assignDelivery(order.id, entregador.id)"
                                                    class="bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg font-semibold text-sm">
                                                    <span x-text="entregador.name"></span>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </template>

                                <div class="flex gap-2 pt-1">
                                    <button @click="openChat(order.id)"
                                        class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 py-2 rounded-lg font-semibold text-xs">
                                        💬 Chat
                                    </button>
                                    <button @click="openCancelModal(order.id)"
                                        class="flex-1 bg-red-50 hover:bg-red-100 text-red-600 py-2 rounded-lg font-semibold text-xs">
                                        ✕ Cancelar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <template x-if="orders.length === 0">
                <div class="text-center py-24">
                    <p class="text-6xl mb-4">🍽️</p>
                    <p class="text-gray-400 text-lg font-medium">Nenhum pedido em andamento no momento.</p>
                </div>
            </template>
        </div>

        {{-- Modal de cancelamento --}}
        <div x-show="cancelModalOpen" x-cloak
             class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4"
             @click.self="cancelModalOpen = false">
            <div class="bg-white rounded-lg w-full max-w-sm p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Cancelar pedido #<span x-text="cancelOrderId"></span></h3>

                <div class="space-y-2 mb-4">
                    <template x-for="reason in cancelReasons" :key="reason">
                        <button @click="selectedCancelReason = reason"
                            class="w-full text-left px-3 py-2 rounded-lg border text-sm"
                            :class="selectedCancelReason === reason ? 'border-red-500 bg-red-50 text-red-700' : 'border-gray-200 text-gray-700'"
                            x-text="reason">
                        </button>
                    </template>

                    <button @click="selectedCancelReason = 'custom'"
                        class="w-full text-left px-3 py-2 rounded-lg border text-sm"
                        :class="selectedCancelReason === 'custom' ? 'border-red-500 bg-red-50 text-red-700' : 'border-gray-200 text-gray-700'">
                        ✏️ Mensagem personalizada
                    </button>

                    <template x-if="selectedCancelReason === 'custom'">
                        <textarea x-model="customCancelReason" rows="2" placeholder="Digite o motivo..."
                            class="w-full rounded-md border-gray-300 shadow-sm text-sm mt-1"></textarea>
                    </template>
                </div>

                <div class="flex gap-2">
                    <button @click="cancelModalOpen = false"
                        class="flex-1 border border-gray-300 text-gray-600 py-2 rounded-lg text-sm">
                        Voltar
                    </button>
                    <button @click="submitCancel()" :disabled="!canConfirmCancel()"
                        class="flex-1 bg-red-600 text-white py-2 rounded-lg text-sm disabled:opacity-40">
                        Confirmar cancelamento
                    </button>
                </div>
            </div>
        </div>

        {{-- Modal de chat --}}
        <div x-show="chatModalOpen" x-cloak
             class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4"
             @click.self="chatModalOpen = false">
            <div class="bg-white rounded-lg w-full max-w-sm p-4 flex flex-col" style="height: 500px;">
                <h3 class="font-bold text-gray-800 mb-3">Chat — Pedido #<span x-text="chatOrderId"></span></h3>

                <div class="flex-1 border rounded-lg overflow-y-auto p-3 space-y-2 mb-3 bg-gray-50" x-ref="chatBox">
                    <template x-for="(msg, i) in chatMessages" :key="i">
                        <div :class="msg.sender === 'cozinha' ? 'text-right' : 'text-left'">
                            <span class="inline-block px-3 py-1 rounded-lg text-sm"
                                  :class="msg.sender === 'cozinha' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-800'"
                                  x-text="msg.message"></span>
                            <p class="text-xs text-gray-400 mt-0.5" x-text="msg.time"></p>
                        </div>
                    </template>
                    <template x-if="chatMessages.length === 0">
                        <p class="text-gray-400 text-sm text-center py-6">Nenhuma mensagem ainda.</p>
                    </template>
                </div>

                <form @submit.prevent="sendChat()" class="flex gap-2">
                    <input type="text" x-model="chatNewMessage" placeholder="Mensagem..."
                        class="flex-1 rounded-md border-gray-300 shadow-sm text-sm">
                    <button type="submit" class="bg-indigo-600 text-white px-3 py-2 rounded-lg text-sm">Enviar</button>
                </form>
                <button @click="chatModalOpen = false" class="text-gray-500 text-sm mt-2">Fechar</button>
            </div>
        </div>

    </div>

    <script>
        function kitchen() {
            return {
                orders: @json($ordersForJs),
                entregadores: @json($entregadores),
                cancelModalOpen: false,
                cancelOrderId: null,
                selectedCancelReason: null,
                customCancelReason: '',
                cancelReasons: [
                    'Produto sem estoque',
                    'Produto indisponível no momento',
                    'Endereço fora da área de entrega',
                ],
                chatModalOpen: false,
                chatOrderId: null,
                chatMessages: [],
                chatNewMessage: '',
                chatChannel: null,
                now: Date.now(),

                init() {
                    setInterval(() => { this.now = Date.now(); }, 1000);

                    window.Echo.channel('store.{{ auth()->user()->store_id }}.orders')
                        .listen('.order.updated', (e) => {
                            const index = this.orders.findIndex(o => o.id === e.order.id);
                            const isNew = index === -1;

                            if (['saiu_para_entrega', 'entregue', 'cancelado'].includes(e.order.status)) {
                                if (index !== -1) this.orders.splice(index, 1);
                                return;
                            }

                            if (index !== -1) {
                                e.order.receivedAt = this.orders[index].receivedAt;
                                this.orders[index] = e.order;
                            } else {
                                e.order.receivedAt = Date.now();
                                this.orders.push(e.order);
                                this.playNotificationSound();
                            }
                        });

                    this.orders.forEach(o => { if (!o.receivedAt) o.receivedAt = Date.now(); });
                },

                playNotificationSound() {
                    try {
                        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                        const oscillator = audioCtx.createOscillator();
                        const gain = audioCtx.createGain();
                        oscillator.connect(gain);
                        gain.connect(audioCtx.destination);
                        oscillator.type = 'sine';
                        oscillator.frequency.setValueAtTime(880, audioCtx.currentTime);
                        gain.gain.setValueAtTime(0.3, audioCtx.currentTime);
                        gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.5);
                        oscillator.start();
                        oscillator.stop(audioCtx.currentTime + 0.5);

                        setTimeout(() => {
                            const osc2 = audioCtx.createOscillator();
                            const gain2 = audioCtx.createGain();
                            osc2.connect(gain2);
                            gain2.connect(audioCtx.destination);
                            osc2.type = 'sine';
                            osc2.frequency.setValueAtTime(1100, audioCtx.currentTime);
                            gain2.gain.setValueAtTime(0.3, audioCtx.currentTime);
                            gain2.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.5);
                            osc2.start();
                            osc2.stop(audioCtx.currentTime + 0.5);
                        }, 200);
                    } catch (e) {
                        console.warn('Não foi possível tocar o som de notificação.');
                    }
                },

                countByStatus(status) {
                    return this.orders.filter(o => o.status === status).length;
                },

                sortedOrders() {
                    return [...this.orders].sort((a, b) => (a.receivedAt || 0) - (b.receivedAt || 0));
                },

                elapsedTime(order) {
                    const seconds = Math.floor((this.now - (order.receivedAt || this.now)) / 1000);
                    const minutes = Math.floor(seconds / 60);
                    const secs = seconds % 60;
                    return `${minutes}m ${secs.toString().padStart(2, '0')}s atrás`;
                },

                isLate(order) {
                    const minutes = (this.now - (order.receivedAt || this.now)) / 1000 / 60;
                    return order.status === 'recebido' && minutes > 5;
                },

                updateStatus(orderId, status) {
                    fetch(`/cozinha/orders/${orderId}/status`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'X-HTTP-Method-Override': 'PATCH',
                        },
                        body: JSON.stringify({ status }),
                    });
                },

                confirmPayment(orderId, paymentStatus) {
                    fetch(`/cozinha/orders/${orderId}/payment`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ payment_status: paymentStatus }),
                    });
                },

                assignDelivery(orderId, deliveryUserId) {
                    fetch(`/cozinha/orders/${orderId}/assign-delivery`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ delivery_user_id: deliveryUserId }),
                    });
                },

                openCancelModal(orderId) {
                    this.cancelOrderId = orderId;
                    this.selectedCancelReason = null;
                    this.customCancelReason = '';
                    this.cancelModalOpen = true;
                },

                canConfirmCancel() {
                    if (!this.selectedCancelReason) return false;
                    if (this.selectedCancelReason === 'custom') return this.customCancelReason.trim().length > 0;
                    return true;
                },

                submitCancel() {
                    const reason = this.selectedCancelReason === 'custom'
                        ? this.customCancelReason.trim()
                        : this.selectedCancelReason;

                    fetch(`/cozinha/orders/${this.cancelOrderId}/status`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'X-HTTP-Method-Override': 'PATCH',
                        },
                        body: JSON.stringify({ status: 'cancelado', cancellation_reason: reason }),
                    });

                    this.cancelModalOpen = false;
                },

                openChat(orderId) {
                    this.chatOrderId = orderId;
                    this.chatMessages = [];
                    this.chatModalOpen = true;

                    if (this.chatChannel) {
                        window.Echo.leaveChannel('order.' + this.chatChannel + '.chat');
                    }

                    this.chatChannel = orderId;

                    fetch(`/pedido/${orderId}/chat/history`)
                        .then(res => res.json())
                        .then(data => {
                            this.chatMessages = data.messages;
                            this.$nextTick(() => {
                                this.$refs.chatBox.scrollTop = this.$refs.chatBox.scrollHeight;
                            });
                        });

                    window.Echo.channel('order.' + orderId + '.chat')
                        .listen('.chat.message', (e) => {
                            this.chatMessages.push(e);
                            this.$nextTick(() => {
                                this.$refs.chatBox.scrollTop = this.$refs.chatBox.scrollHeight;
                            });
                        });
                },

                sendChat() {
                    if (!this.chatNewMessage.trim()) return;

                    const message = this.chatNewMessage;
                    this.chatNewMessage = '';

                    fetch(`/cozinha/orders/${this.chatOrderId}/chat`, {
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

</body>
</html>