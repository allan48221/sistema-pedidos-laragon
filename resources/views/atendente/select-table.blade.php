@php
    $busyCount = $cards->where('open_total', '>', 0)->count();
    $freeCount = $cards->count() - $busyCount;

    $nomePlural = $isComanda ? 'Comandas' : 'Mesas';
@endphp

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $nomePlural }} — {{ $store->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">

    @include('partials.staff-header')

    <main class="max-w-5xl mx-auto px-4 py-6" x-data="comandas()">

        {{-- Título e resumo --}}
        <div class="flex flex-wrap items-end justify-between gap-3 mb-5">
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $nomePlural }}</h2>
                <p class="text-sm text-gray-500">
                    @if ($isComanda)
                        Digite o número da comanda para lançar pedidos.
                    @else
                        Toque em uma mesa para lançar pedidos.
                    @endif
                </p>
            </div>

            @if ($isComanda)
                <div class="flex items-center gap-4 text-xs font-medium text-gray-600">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        Abertas ({{ $cards->count() }})
                    </span>
                </div>
            @else
                <div class="flex items-center gap-4 text-xs font-medium text-gray-600">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        Livre ({{ $freeCount }})
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        Ocupada ({{ $busyCount }})
                    </span>
                </div>
            @endif
        </div>

        {{-- Abrir comanda pelo número (só no modo comanda) --}}
        @if ($isComanda)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-4 mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Número da comanda
                </label>

                <div class="flex items-center gap-2">
                    <input
                        type="text"
                        x-model="newNumber"
                        @keydown.enter.prevent="openNew()"
                        maxlength="20"
                        placeholder="Ex: 15"
                        class="flex-1 h-12 rounded-xl border-gray-300 text-base shadow-sm"
                    >

                    <button
                        type="button"
                        @click="openNew()"
                        class="h-12 px-5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold transition"
                    >
                        Abrir
                    </button>
                </div>

                <p x-show="newError" x-text="newError" class="text-xs text-red-600 mt-2"></p>
            </div>
        @endif

        {{-- Grade --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
            @forelse ($cards as $card)
                @php $busy = $card['open_total'] > 0; @endphp

                <div class="bg-white rounded-2xl shadow-sm border overflow-hidden flex flex-col
                            {{ $busy ? 'border-amber-300' : 'border-gray-200' }}">

                    <a href="{{ $card['menuUrl'] }}"
                       class="flex-1 p-4 flex flex-col items-center justify-center text-center gap-2 hover:bg-gray-50 transition">
                        <span class="w-12 h-12 rounded-full flex items-center justify-center text-xl
                                     {{ $busy ? 'bg-amber-100' : 'bg-emerald-100' }}">
                            🍽️
                        </span>

                        <p class="font-bold text-gray-800 leading-tight">{{ $card['name'] }}</p>

                        @if ($card['sub'])
                            <p class="text-xs text-gray-400 -mt-1">{{ $card['sub'] }}</p>
                        @endif

                        @if ($busy)
                            <span class="text-xs font-bold text-amber-700 bg-amber-100 px-2.5 py-0.5 rounded-full">
                                Ocupada
                            </span>
                            <p class="text-sm font-bold text-gray-800">
                                R$ {{ number_format($card['open_total'], 2, ',', '.') }}
                            </p>
                        @else
                            <span class="text-xs font-bold text-emerald-700 bg-emerald-100 px-2.5 py-0.5 rounded-full">
                                Livre
                            </span>
                            <p class="text-sm text-gray-400">Sem consumo</p>
                        @endif
                    </a>

                    @if ($busy)
                        <button type="button"
                                @click="show(cards[{{ $loop->index }}])"
                                class="w-full h-10 border-t border-amber-200 bg-amber-50 text-amber-800 text-sm font-semibold hover:bg-amber-100 transition">
                            Ver comanda
                        </button>
                    @endif
                </div>
            @empty
                <div class="col-span-full text-center text-gray-500 py-10">
                    @if ($isComanda)
                        <p>Nenhuma comanda aberta.</p>
                        <p class="text-sm text-gray-400 mt-1">Digite um número acima para abrir uma nova.</p>
                    @else
                        <p>Nenhuma mesa cadastrada.</p>
                    @endif
                </div>
            @endforelse
        </div>

        {{-- Modal do consumo --}}
        <div x-show="open" x-cloak
             class="fixed inset-0 bg-black/50 flex items-end sm:items-center justify-center z-50"
             @click.self="open = false">

            <div class="bg-white rounded-t-2xl sm:rounded-2xl w-full sm:max-w-md p-6 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-800" x-text="name"></h3>
                    <button type="button" @click="open = false"
                            class="w-8 h-8 rounded-full hover:bg-gray-100 text-gray-400 text-lg leading-none">✕</button>
                </div>

                <p x-show="loading" class="text-sm text-gray-500">Carregando...</p>
                <p x-show="error" x-text="error" class="text-sm text-red-600"></p>

                <template x-for="order in (data ? data.orders : [])" :key="order.id">
                    <div class="border rounded-xl p-3 mb-3">
                        <div class="flex justify-between gap-2 text-xs text-gray-500 mb-1">
                            <span x-text="order.date + ' às ' + order.time"></span>
                            <span class="text-right" x-text="order.waiter"></span>
                        </div>

                        <p x-show="order.table_number"
                           x-text="'Mesa ' + order.table_number"
                           class="text-xs font-bold text-indigo-600 mb-2"></p>

                        <template x-for="item in order.items" :key="item.id">
                            <div class="flex justify-between gap-3 py-1 text-sm">
                                <div>
                                    <p class="font-semibold text-gray-800" x-text="item.quantity + 'x ' + item.name"></p>
                                    <p class="text-xs text-gray-500" x-show="item.addons.length" x-text="item.addons.join(', ')"></p>
                                    <p class="text-xs text-gray-400 italic" x-show="item.notes" x-text="item.notes"></p>
                                </div>
                                <p class="font-semibold shrink-0" x-text="money(item.total)"></p>
                            </div>
                        </template>
                    </div>
                </template>

                <div x-show="data" class="flex justify-between font-bold text-gray-800 border-t pt-3">
                    <span>Total</span>
                    <span x-text="data ? money(data.total) : ''"></span>
                </div>

                <a :href="menuUrl"
                   class="flex items-center justify-center h-12 mt-4 bg-indigo-600 text-white rounded-xl font-semibold hover:bg-indigo-700 transition">
                    Lançar pedido
                </a>
            </div>
        </div>
    </main>

    <script>
        function comandas() {
            return {
                cards: @js($cards->values()),

                open: false, loading: false, error: null, data: null, name: '', menuUrl: '#',

                // Abrir comanda pelo número
                newNumber: '',
                newError: null,
                comandaBase: '{{ url('/atendente/comanda') }}',

                openNew() {
                    this.newError = null;

                    const n = this.newNumber.trim();

                    if (!/^[A-Za-z0-9_-]{1,20}$/.test(n)) {
                        this.newError = 'Use só letras, números, - ou _ (até 20 caracteres).';
                        return;
                    }

                    window.location.href = this.comandaBase + '/' + encodeURIComponent(n);
                },

                async show(card) {
                    this.open = true;
                    this.name = card.name;
                    this.data = null;
                    this.error = null;
                    this.loading = true;
                    this.menuUrl = card.menuUrl;

                    try {
                        const r = await fetch(card.tabUrl, {
                            headers: { 'Accept': 'application/json' }
                        });
                        if (!r.ok) throw new Error();
                        this.data = await r.json();
                    } catch (e) {
                        this.error = 'Não foi possível carregar a comanda.';
                    }
                    this.loading = false;
                },

                money(v) {
                    return 'R$ ' + Number(v).toFixed(2).replace('.', ',');
                },
            };
        }
    </script>
</body>
</html>