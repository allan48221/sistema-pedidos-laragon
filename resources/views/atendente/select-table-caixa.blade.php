@php
    $busyCount = $cards->where('open_total', '>', 0)->count();
    $freeCount = $cards->count() - $busyCount;
    $openSum = (float) $cards->sum('open_total');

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

<body class="bg-gray-100 h-screen flex flex-col overflow-hidden">

    @include('partials.staff-header', ['wide' => true])

    <div
        x-data="caixaMesas()"
        x-init="init()"
        class="flex-1 min-h-0 flex overflow-hidden"
    >

        {{-- =========================================================
             LADO ESQUERDO
             MESAS / COMANDAS
        ========================================================== --}}
        <main class="flex-1 min-w-0 flex flex-col overflow-hidden">

            {{-- Cabeçalho --}}
            <div class="shrink-0 bg-white border-b border-gray-200 px-5 py-4">

                <div class="flex flex-wrap items-center justify-between gap-4">

                    <div>
                        <h2 class="text-xl font-bold text-gray-800">
                            {{ $nomePlural }}
                        </h2>

                        <p class="text-sm text-gray-500 mt-0.5">
                            Em aberto:
                            <span class="font-bold text-gray-700">
                                R$ {{ number_format($openSum, 2, ',', '.') }}
                            </span>
                        </p>
                    </div>

                    @if ($isComanda)

                        {{-- Abrir / lançar em uma comanda pelo número --}}
                        <div>
                            <div class="flex items-center gap-2">
                                <input
                                    type="text"
                                    x-model="newNumber"
                                    @keydown.enter.prevent="openNew()"
                                    maxlength="20"
                                    placeholder="Nº da comanda"
                                    class="h-10 w-44 rounded-xl border-gray-300 text-sm shadow-sm"
                                >

                                <button
                                    type="button"
                                    @click="openNew()"
                                    class="h-10 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition"
                                >
                                    Abrir comanda
                                </button>
                            </div>

                            <p
                                x-show="newError"
                                x-text="newError"
                                class="text-xs text-red-600 mt-1"
                            ></p>
                        </div>

                    @else

                        {{-- Filtros --}}
                        <div class="inline-flex bg-gray-100 border border-gray-200 rounded-xl p-1 text-sm font-semibold">

                            <button
                                type="button"
                                @click="filter = 'all'"
                                :class="filter === 'all'
                                    ? 'bg-indigo-600 text-white shadow-sm'
                                    : 'text-gray-600 hover:bg-white'"
                                class="h-9 px-4 rounded-lg transition"
                            >
                                Todas ({{ $cards->count() }})
                            </button>

                            <button
                                type="button"
                                @click="filter = 'busy'"
                                :class="filter === 'busy'
                                    ? 'bg-indigo-600 text-white shadow-sm'
                                    : 'text-gray-600 hover:bg-white'"
                                class="h-9 px-4 rounded-lg transition"
                            >
                                Ocupadas ({{ $busyCount }})
                            </button>

                            <button
                                type="button"
                                @click="filter = 'free'"
                                :class="filter === 'free'
                                    ? 'bg-indigo-600 text-white shadow-sm'
                                    : 'text-gray-600 hover:bg-white'"
                                class="h-9 px-4 rounded-lg transition"
                            >
                                Livres ({{ $freeCount }})
                            </button>

                        </div>

                    @endif

                </div>

                {{-- Aviso caixa fechado --}}
                @if (! $cashRegister)
                    <div class="mt-4 bg-amber-50 border border-amber-200 text-amber-800 text-sm rounded-xl px-4 py-3">
                        O caixa está fechado.

                        <a
                            href="{{ route('caixa.index') }}"
                            class="font-bold underline hover:no-underline"
                        >
                            Abra o caixa
                        </a>

                        para lançar pedidos e receber pagamentos.
                    </div>
                @endif

            </div>


            {{-- =====================================================
                 ÁREA DOS CARDS (sempre 6 colunas)
            ====================================================== --}}
            <div class="flex-1 min-h-0 overflow-y-auto p-4">

                <div class="grid gap-3" style="grid-template-columns: repeat(6, minmax(0, 1fr));">

                    @forelse ($cards as $card)

                        @php
                            $busy = $card['open_total'] > 0;
                        @endphp

                        <button
                            type="button"

                            data-key="{{ $card['key'] }}"

                            x-show="
                                filter === 'all'
                                || (filter === 'busy' && {{ $busy ? 'true' : 'false' }})
                                || (filter === 'free' && {{ $busy ? 'false' : 'true' }})
                            "

                            @click="select(cards[{{ $loop->index }}])"

                            :class="
                                selected && selected.key === '{{ $card['key'] }}'
                                    ? 'ring-2 ring-indigo-500 border-indigo-500 shadow-md'
                                    : '{{ $busy
                                        ? 'border-amber-300 hover:border-amber-400'
                                        : 'border-gray-200 hover:border-gray-300'
                                    }}'
                            "

                            class="min-w-0 bg-white rounded-xl border p-2 flex flex-col items-center text-center gap-1.5 hover:shadow-md transition min-h-[110px]"
                        >

                            {{-- Ícone --}}
                            <span
                                class="w-9 h-9 rounded-full flex items-center justify-center shrink-0
                                {{ $busy
                                    ? 'bg-amber-100 text-amber-700'
                                    : 'bg-emerald-100 text-emerald-700'
                                }}"
                            >

                                <svg
                                    class="w-5 h-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M5 8h14"/>
                                    <path d="M8 12l-1.5 7"/>
                                    <path d="M16 12l1.5 7"/>
                                    <path d="M5 19h4"/>
                                    <path d="M15 19h4"/>
                                </svg>

                            </span>


                            {{-- Nome --}}
                            <div class="w-full min-w-0">
                                <p class="font-bold text-gray-800 leading-tight text-base truncate">
                                    {{ $card['name'] }}
                                </p>

                                @if ($card['sub'])
                                    <p class="text-[11px] text-gray-400 leading-tight">
                                        {{ $card['sub'] }}
                                    </p>
                                @endif
                            </div>


                            {{-- Status --}}
                            @if ($busy)

                                <span class="text-[11px] font-bold text-amber-700 bg-amber-100 px-2 py-0.5 rounded-full">
                                    Ocupada
                                </span>

                                <p class="text-xs font-bold text-gray-800">
                                    R$ {{ number_format($card['open_total'], 2, ',', '.') }}
                                </p>

                            @else

                                <span class="text-[12px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full">
                                    Livre
                                </span>

                                <p class="text-[12px] text-gray-500">
                                    Sem consumo
                                </p>

                            @endif

                        </button>

                    @empty

                        <div class="col-span-full flex flex-col items-center justify-center py-20 text-gray-400 text-center">

                            <svg
                                class="w-12 h-12 mb-3"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.4"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M5 8h14"/>
                                <path d="M8 12l-1.5 7"/>
                                <path d="M16 12l1.5 7"/>
                                <path d="M5 19h4"/>
                                <path d="M15 19h4"/>
                            </svg>

                            <p class="font-semibold">
                                @if ($isComanda)
                                    Nenhuma comanda aberta.
                                @else
                                    Nenhuma mesa cadastrada.
                                @endif
                            </p>

                            @if ($isComanda)
                                <p class="text-sm mt-1">
                                    Digite o número acima e clique em "Abrir comanda" para lançar um pedido.
                                </p>
                            @endif

                        </div>

                    @endforelse

                </div>

            </div>

        </main>


        {{-- =========================================================
             LADO DIREITO
             PAINEL DA COMANDA (largura fixa)
        ========================================================== --}}
        <aside
            class="shrink-0 bg-white border-l border-gray-200 flex flex-col overflow-hidden"
            style="width: 560px; flex: 0 0 560px;"
        >

            {{-- Nenhuma selecionada --}}
            <div
                x-show="!selected"
                class="flex-1 flex flex-col items-center justify-center text-center p-8 text-gray-400"
            >

                <div class="w-16 h-16 rounded-2xl bg-gray-100 flex items-center justify-center mb-4">

                    <svg
                        class="w-9 h-9 text-gray-400"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M5 8h14"/>
                        <path d="M8 12l-1.5 7"/>
                        <path d="M16 12l1.5 7"/>
                        <path d="M5 19h4"/>
                        <path d="M15 19h4"/>
                    </svg>

                </div>

                <p class="font-bold text-gray-600">
                    Selecione {{ $isComanda ? 'uma comanda' : 'uma mesa' }}
                </p>

                <p class="text-sm mt-1 max-w-xs">
                    @if ($isComanda)
                        Clique em uma comanda aberta ou digite um número para abrir uma nova.
                    @else
                        Clique em uma mesa para visualizar o consumo e as opções da comanda.
                    @endif
                </p>

            </div>


            {{-- Selecionada --}}
            <template x-if="selected">

                <div class="flex-1 min-h-0 flex flex-col">


                    {{-- Cabeçalho --}}
                    <div class="shrink-0 px-5 py-4 border-b border-gray-200">

                        <div class="flex items-center gap-3">

                            <div class="w-11 h-11 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">

                                <svg
                                    class="w-6 h-6"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.6"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                >
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M5 8h14"/>
                                    <path d="M8 12l-1.5 7"/>
                                    <path d="M16 12l1.5 7"/>
                                    <path d="M5 19h4"/>
                                    <path d="M15 19h4"/>
                                </svg>

                            </div>

                            <div class="min-w-0">

                                <p
                                    class="text-xs text-gray-500"
                                    x-text="selected.label"
                                ></p>

                                <h3
                                    class="text-lg font-bold text-gray-800 truncate"
                                    x-text="selected.name"
                                ></h3>

                            </div>

                        </div>

                    </div>


                    {{-- Conteúdo --}}
                    <div class="flex-1 min-h-0 overflow-y-auto p-5">

                        {{-- Carregando --}}
                        <p
                            x-show="loading"
                            class="text-sm text-gray-500 text-center py-8"
                        >
                            Carregando consumo...
                        </p>


                        {{-- Erro --}}
                        <p
                            x-show="error"
                            x-text="error"
                            class="text-sm text-red-600 bg-red-50 border border-red-100 rounded-xl p-3"
                        ></p>


                        {{-- Sem consumo --}}
                        <template x-if="data && data.orders.length === 0">

                            <div class="flex flex-col items-center justify-center text-center py-12">

                                <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center mb-3">

                                    <svg
                                        class="w-6 h-6 text-gray-400"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    >
                                        <path d="M6 3v7"/>
                                        <path d="M9 3v7"/>
                                        <path d="M6 7h3"/>
                                        <path d="M7.5 10v11"/>
                                        <path d="M17 3v18"/>
                                        <path d="M17 3c-2 2-3 4-3 7 0 1.7 1.3 3 3 3"/>
                                    </svg>

                                </div>

                                <p class="text-sm font-semibold text-gray-500">
                                    Nenhum consumo aqui.
                                </p>

                                <p class="text-xs text-gray-400 mt-1">
                                    Use o botão abaixo para lançar um pedido.
                                </p>

                            </div>

                        </template>


                        {{-- Pedidos --}}
                        <template
                            x-for="order in (data ? data.orders : [])"
                            :key="order.id"
                        >

                            <div class="border border-gray-200 rounded-xl p-4 mb-3 bg-white">

                                <div class="flex justify-between gap-2 text-xs text-gray-500 mb-1">

                                    <span
                                        x-text="order.date + ' às ' + order.time"
                                    ></span>

                                    <span
                                        class="text-right"
                                        x-text="order.waiter"
                                    ></span>

                                </div>

                                <p
                                    x-show="order.table_number"
                                    x-text="'Mesa ' + order.table_number"
                                    class="text-sm font-bold text-indigo-600 mb-2"
                                ></p>

                                <div class="mb-2"></div>


                                {{-- Itens --}}
                                <template
                                    x-for="item in order.items"
                                    :key="item.id"
                                >

                                    <div class="flex justify-between items-start gap-3 py-2 border-t border-gray-100 first:border-t-0">

                                        <div class="min-w-0">

                                            <p
                                                class="font-semibold text-gray-800 text-sm"
                                                x-text="item.quantity + 'x ' + item.name"
                                            ></p>

                                            <p
                                                class="text-xs text-gray-500 mt-0.5"
                                                x-show="item.addons.length"
                                                x-text="item.addons.join(', ')"
                                            ></p>

                                            <p
                                                class="text-xs text-gray-400 italic mt-0.5"
                                                x-show="item.notes"
                                                x-text="item.notes"
                                            ></p>

                                        </div>


                                        <div class="text-right shrink-0">

                                            <p
                                                class="font-semibold text-sm text-gray-800"
                                                x-text="money(item.total)"
                                            ></p>

                                            <form
                                                method="POST"
                                                :action="itemUrl + '/' + item.id"
                                                @submit="
                                                    if (!confirm('Remover este item da comanda?'))
                                                        $event.preventDefault()
                                                "
                                            >

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="text-red-500 hover:text-red-700 text-xs font-semibold mt-1"
                                                >
                                                    Remover
                                                </button>

                                            </form>

                                        </div>

                                    </div>

                                </template>

                            </div>

                        </template>

                    </div>


                    {{-- Rodapé --}}
                    <div class="shrink-0 border-t border-gray-200 bg-gray-50 p-5 space-y-3">


                        {{-- Total --}}
                        <template x-if="data && data.orders.length > 0">

                            <div class="flex justify-between items-center">

                                <span
                                    class="font-bold text-gray-800"
                                    x-text="'Total da ' + selected.label.toLowerCase()"
                                ></span>

                                <span
                                    class="text-xl font-bold text-gray-900"
                                    x-text="money(data.total)"
                                ></span>

                            </div>

                        </template>


                        {{-- Lançar pedido --}}
                        <a
                            :href="menuUrl"
                            class="w-full flex items-center justify-center h-12 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold transition shadow-sm"
                        >
                            Lançar pedido
                        </a>


                        {{-- Pagamento --}}
                        <template x-if="data && data.orders.length > 0">

                            <div>

                                @if ($cashRegister)

                                    <form
                                        method="POST"
                                        :action="payUrl"
                                        class="space-y-3"
                                        @submit="
                                            if (!confirm('Confirmar o recebimento e fechar a comanda?'))
                                                $event.preventDefault()
                                        "
                                    >

                                        @csrf

                                        <p class="text-sm font-semibold text-gray-700">
                                            Forma de pagamento
                                        </p>


                                        <div class="grid grid-cols-2 gap-2">

                                            @foreach (\App\Models\Payment::METHODS as $key => $label)

                                                <button
                                                    type="button"
                                                    @click="payMethod = '{{ $key }}'"

                                                    :class="
                                                        payMethod === '{{ $key }}'
                                                            ? 'bg-indigo-600 text-white border-indigo-600'
                                                            : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50'
                                                    "

                                                    class="h-11 rounded-xl border text-sm font-semibold transition"
                                                >
                                                    {{ $label }}
                                                </button>

                                            @endforeach

                                        </div>


                                        <input
                                            type="hidden"
                                            name="method"
                                            :value="payMethod"
                                        >


                                        <button
                                            type="submit"
                                            class="w-full h-12 rounded-xl bg-green-600 hover:bg-green-700 text-white font-semibold transition"
                                        >
                                            Receber e fechar comanda
                                        </button>

                                    </form>

                                @else

                                    <a
                                        href="{{ route('caixa.index') }}"
                                        class="flex items-center justify-center h-12 rounded-xl bg-amber-100 text-amber-800 font-semibold"
                                    >
                                        Abra o caixa para receber
                                    </a>

                                @endif

                            </div>

                        </template>

                    </div>

                </div>

            </template>

        </aside>

    </div>


    {{-- =============================================================
         JAVASCRIPT
    ============================================================== --}}
    <script>

        function caixaMesas() {

            return {

                cards: @js($cards->values()),

                filter: 'all',

                selected: null,

                loading: false,

                error: null,

                data: null,

                payMethod: 'dinheiro',

                itemUrl: '{{ url('/atendente/itens') }}',

                // Abrir comanda pelo número
                newNumber: '',

                newError: null,

                comandaBase: '{{ url('/atendente/comanda') }}',


                // URL para lançar pedido no card selecionado
                get menuUrl() {

                    return this.selected
                        ? this.selected.menuUrl
                        : '#';

                },


                // URL para pagar o card selecionado
                get payUrl() {

                    return this.selected
                        ? this.selected.payUrl
                        : '#';

                },


                init() {

                    const params = new URLSearchParams(window.location.search);

                    let key = params.get('sel');

                    // Compatibilidade com links antigos (?mesa=ID)
                    if (!key && params.get('mesa')) {
                        key = 'm' + params.get('mesa');
                    }

                    if (!key) {
                        return;
                    }

                    const card = this.cards.find(c => c.key === key);

                    if (card) {
                        this.select(card);
                    }

                },


                openNew() {

                    this.newError = null;

                    const n = this.newNumber.trim();

                    if (!/^[A-Za-z0-9_-]{1,20}$/.test(n)) {
                        this.newError = 'Use só letras, números, - ou _ (até 20 caracteres).';
                        return;
                    }

                    const existing = this.cards.find(c => c.key === 'c' + n);

                    if (existing) {
                        this.newNumber = '';
                        this.select(existing);
                        return;
                    }

                    window.location.href = this.comandaBase + '/' + encodeURIComponent(n);

                },


                async select(card) {

                    this.selected = card;

                    this.data = null;

                    this.error = null;

                    this.loading = true;


                    history.replaceState(
                        null,
                        '',
                        '?sel=' + encodeURIComponent(card.key)
                    );


                    try {

                        const r = await fetch(
                            card.tabUrl,
                            {
                                headers: {
                                    'Accept': 'application/json'
                                }
                            }
                        );


                        if (!r.ok) {
                            throw new Error();
                        }


                        const json = await r.json();


                        if (
                            this.selected &&
                            this.selected.key === card.key
                        ) {

                            this.data = json;

                        }


                    } catch (e) {

                        if (
                            this.selected &&
                            this.selected.key === card.key
                        ) {

                            this.error =
                                'Não foi possível carregar a comanda.';

                        }

                    }


                    if (
                        this.selected &&
                        this.selected.key === card.key
                    ) {

                        this.loading = false;

                    }

                },


                closePanel() {

                    this.selected = null;

                    history.replaceState(
                        null,
                        '',
                        window.location.pathname
                    );

                },


                money(v) {

                    return 'R$ ' +
                        Number(v)
                            .toFixed(2)
                            .replace('.', ',');

                }

            };

        }

    </script>

</body>
</html>