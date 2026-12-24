<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entregas — {{ auth()->user()->store->name }}</title>

      <script>
      window.APP_CONFIG = {
        reverbKey: @json(config('reverb.apps.apps.0.key')),
        reverbHost: @json(config('reverb_public.host')),
        reverbPort: {{ (int) config('reverb_public.port') }},
        reverbScheme: @json(config('reverb_public.scheme')),
      };
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.pwa-head')

    <style>
        @keyframes pulse-dot{0%{box-shadow:0 0 0 0 rgba(34,197,94,.6)}100%{box-shadow:0 0 0 8px rgba(34,197,94,0)}}
        .live-dot{width:8px;height:8px;border-radius:99px;background:#22c55e;animation:pulse-dot 1.6s infinite}
        .wait-dot{width:8px;height:8px;border-radius:99px;background:#fbbf24}

        /* Celular: diminui a tela inteira um pouco (cabeçalho, cartões, botões e textos).
           Para ajustar, mude o .9 (0.95 = menos, 0.85 = mais). No computador fica normal. */
        @media (max-width: 767px) {
            body { zoom: .9; }
        }
    </style>
</head>
<body class="bg-[#f3f5fa] min-h-screen pb-10">

@php
    // Ícones em SVG (estilo Lucide). Uso: {!! $icon('clock') !!} ou {!! $icon('clock', 'w-5 h-5') !!}
    $iconPaths = [
        'package'    => '<path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>',
        'logout'     => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/>',
        'flag'       => '<path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" x2="4" y1="22" y2="15"/>',
        'clock'      => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'pin'        => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
        'card'       => '<rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/>',
        'navigation' => '<polygon points="3 11 22 2 13 21 11 13 3 11"/>',
        'play'       => '<polygon points="5 3 19 12 5 21 5 3"/>',
        'check'      => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
        'chat'       => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
        'send'       => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
        'signal'     => '<circle cx="12" cy="12" r="2"/><path d="M16.24 7.76a6 6 0 0 1 0 8.49m-8.48-.01a6 6 0 0 1 0-8.49m11.31-2.82a10 10 0 0 1 0 14.14m-14.14 0a10 10 0 0 1 0-14.14"/>',
        'phone'      => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'trash'      => '<path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>',
        'inbox'      => '<polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
    ];

    $icon = fn (string $name, string $class = 'w-4 h-4') =>
        '<svg class="' . $class . ' shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . ($iconPaths[$name] ?? '') . '</svg>';
@endphp

    <header style="background:linear-gradient(135deg,#162f69,#1e408c);" class="text-white px-4 py-4 sticky top-0 z-10 shadow-lg">
        <div class="flex justify-between items-center max-w-2xl mx-auto">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl bg-white/15 flex items-center justify-center">
                    {!! $icon('package', 'w-6 h-6') !!}
                </div>
                <div>
                    <h1 class="text-base font-extrabold leading-tight">Minhas entregas</h1>
                    <p class="text-sm text-blue-100 mt-0.5">
                        {{ $deliveries->count() }} {{ $deliveries->count() === 1 ? 'entrega pendente' : 'entregas pendentes' }}
                    </p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="flex items-center gap-1.5 text-sm font-semibold text-white bg-white/15 hover:bg-white/25 rounded-xl px-3 py-2 transition">
                    {!! $icon('logout') !!} Sair
                </button>
            </form>
        </div>
    </header>

    <div class="px-4 py-5 md:px-4 md:py-4 grid grid-cols-2 gap-3 md:grid-cols-1 md:gap-4 max-w-2xl mx-auto pb-32">

        @forelse ($deliveries as $index => $delivery)
            @php
                $isNext = $index === 0;
                $order = $delivery->order;

                $enderecoCompleto = trim(implode(', ', array_filter([
                    $order->address,
                    $order->address_number,
                ]))) . ($order->neighborhood ? ' — ' . $order->neighborhood : '');

                // Tempo desde que a entrega entrou na fila deste entregador
                $minutosNaFila = max(0, (int) floor($delivery->created_at->diffInMinutes(now())));
                $horasNaFila = intdiv($minutosNaFila, 60);
                $minRestante = $minutosNaFila % 60;
                $tempoNaFila = $horasNaFila > 0
                    ? "{$horasNaFila}h {$minRestante}min"
                    : "{$minutosNaFila} min";

                // Usa coordenadas exatas quando o pedido tem delivery_latitude/delivery_longitude
                // preenchidos (mais preciso); senão cai no endereço em texto.
                $wazeUrl = ($order->delivery_latitude && $order->delivery_longitude)
                    ? 'https://waze.com/ul?ll=' . $order->delivery_latitude . ',' . $order->delivery_longitude . '&navigate=yes'
                    : 'https://waze.com/ul?q=' . rawurlencode($enderecoCompleto) . '&navigate=yes';
            @endphp

            <div class="bg-white rounded-2xl shadow-sm overflow-hidden transition
                        {{ $isNext ? 'col-span-2 md:col-span-1 ring-2 ring-[#1e408c] shadow-xl' : 'opacity-95' }}">

                {{-- Faixa de status / posição na fila --}}
                <div class="flex items-center justify-between {{ $isNext ? 'px-3 md:px-5 py-2 text-xs md:text-sm' : 'px-2 py-1.5 text-[10px]' }} font-bold
                            {{ $isNext ? 'bg-[#1e408c] text-white' : 'bg-gray-100 text-gray-500' }}">
                    <label class="flex items-center gap-1.5 cursor-pointer select-none">
                        <input type="checkbox" class="delivery-checkbox w-4 h-4 rounded border-gray-300 accent-[#1e408c]" value="{{ $delivery->id }}"
                               {{ in_array($delivery->id, old('delivery_ids', [])) ? 'checked' : '' }}>
                        <span class="flex items-center gap-1.5">
                            @if ($isNext)
                                {!! $icon('flag', 'w-3.5 h-3.5') !!} PRÓXIMA
                            @else
                                {{ $index + 1 }}ª
                            @endif
                            <span class="flex items-center gap-0.5 opacity-80 font-semibold">
                                {!! $icon('clock', 'w-3 h-3') !!} {{ $tempoNaFila }}
                            </span>
                        </span>
                    </label>
                    <span class="uppercase tracking-wide">
                        @if ($delivery->started_at)
                            <span class="inline-flex items-center gap-1.5 {{ $isNext ? '' : 'text-green-600' }}">
                                <i class="live-dot"></i> {{ $isNext ? 'Em rota' : '' }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 {{ $isNext ? '' : 'text-yellow-600' }}">
                                <i class="wait-dot"></i> {{ $isNext ? 'Aguardando' : '' }}
                            </span>
                        @endif
                    </span>
                </div>

                @if ($isNext)
                <div class="p-4">

                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h2 class="font-extrabold text-gray-900 text-base leading-tight">
                                {{ $order->customer_name }}
                            </h2>
                            @php
    // Deixa só os números e coloca o 55 (Brasil) se faltar
    $whats = preg_replace('/\D/', '', (string) $order->customer_whatsapp);
    if (strlen($whats) === 10 || strlen($whats) === 11) {
        $whats = '55' . $whats;
    }
@endphp

<div class="flex items-center flex-wrap gap-2 mt-1">
    <p class="flex items-center gap-1 text-xs text-gray-500">
        {!! $icon('phone', 'w-3 h-3') !!} {{ $order->customer_whatsapp }}
    </p>

    @if ($whats)
        <a href="https://wa.me/{{ $whats }}?text={{ rawurlencode('Olá, ' . $order->customer_name . '! Sou o entregador do seu pedido #' . $order->id . '.') }}"
           target="_blank" rel="noopener"
           style="background:#25d366;color:#fff"
           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold">
            {!! $icon('chat', 'w-3.5 h-3.5') !!} Falar no WhatsApp
        </a>
    @endif
</div>
                        </div>
                        <span class="text-[#1e408c] font-extrabold text-xl">
                            R$ {{ number_format($order->total, 2, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex gap-3 bg-[#eef3fb] rounded-xl p-3 mb-3">
                        <div class="w-9 h-9 rounded-full bg-[#1e408c] text-white flex items-center justify-center shrink-0">
                            {!! $icon('pin', 'w-5 h-5') !!}
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800 leading-snug">{{ $enderecoCompleto }}</p>
                            @if ($order->complement)
                                <p class="text-xs text-gray-500 mt-1">{{ $order->complement }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-2 text-sm text-gray-700 bg-gray-50 rounded-xl px-3 py-2.5 mb-3">
                        <span class="text-[#1e408c]">{!! $icon('card', 'w-5 h-5') !!}</span>
                        <span class="font-semibold">{{ ucfirst($order->payment_method) }}</span>
                        @if ($order->change_for)
                            <span class="text-gray-500">· Troco para R$ {{ number_format($order->change_for, 2, ',', '.') }}</span>
                        @endif
                    </div>

                    <div class="border-t border-dashed pt-3 mb-4 space-y-1 text-sm text-gray-600">
                        @foreach ($order->items as $item)
                            <p><span class="font-bold text-gray-800">{{ $item->quantity }}x</span> {{ $item->product->name }}</p>
                        @endforeach
                    </div>

                    {{-- Botão de navegação sempre visível --}}
                    <a href="{{ $wazeUrl }}" target="_blank" rel="noopener"
                       style="background-color:#33ccff;color:#0b2a36;"
                       class="flex items-center justify-center gap-2 w-full py-3 rounded-xl font-extrabold text-sm mb-2.5 transition hover:opacity-90 shadow-sm">
                        {!! $icon('navigation', 'w-5 h-5') !!} Abrir no Waze
                    </a>

                    @if (!$delivery->started_at)
                        <form method="POST" action="{{ route('entregador.deliveries.start', $delivery) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="flex items-center justify-center gap-2 w-full bg-[#1e408c] hover:bg-[#162f69] text-white py-3 rounded-xl font-extrabold text-sm transition">
                                {!! $icon('play', 'w-4 h-4') !!} Iniciar entrega
                            </button>
                        </form>
                    @else
                        <div class="location-tracker" data-delivery-id="{{ $delivery->id }}" data-location-url="{{ route('entregador.deliveries.location', $delivery) }}">
                            <p class="flex items-center justify-center gap-1.5 text-xs text-green-700 bg-green-50 rounded-xl py-2 font-bold mb-2.5">
                                {!! $icon('signal', 'w-4 h-4') !!} Compartilhando localização
                            </p>
                        </div>

                        <div class="order-chat mb-2.5" data-order-id="{{ $order->id }}" data-chat-url="{{ route('entregador.orders.chat', $order->id) }}" data-history-url="{{ route('order.chat.history', $order->id) }}">
                            <p class="flex items-center gap-1.5 text-xs font-bold text-gray-700 mb-1.5">
                                <span class="text-[#1e408c]">{!! $icon('chat', 'w-4 h-4') !!}</span> Chat com o cliente
                            </p>
                            <div class="border border-gray-200 rounded-xl h-20 overflow-y-auto p-2 space-y-1 mb-2 bg-gray-50 chat-messages"></div>
                            <div class="flex gap-2">
                                <input type="text" placeholder="Mensagem ao cliente..." class="flex-1 min-w-0 rounded-xl border-gray-300 shadow-sm text-sm chat-input">
                                <button type="button" class="flex items-center gap-1.5 bg-[#1e408c] text-white px-3.5 rounded-xl text-xs font-bold chat-send">
                                    {!! $icon('send', 'w-4 h-4') !!} Enviar
                                </button>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('entregador.deliveries.complete', $delivery) }}"
                              onsubmit="return confirm('Confirmar que a entrega foi concluída?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="flex items-center justify-center gap-2 w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-xl font-extrabold text-sm transition">
                                {!! $icon('check', 'w-5 h-5') !!} Marcar como entregue
                            </button>
                        </form>
                    @endif

                </div>
                @else
                {{-- Card compacto: usado nas entregas que ainda não são a próxima --}}
                <div class="p-3 md:p-5">

                    <h2 class="font-bold text-gray-900 text-sm md:text-lg leading-tight truncate">
                        {{ $order->customer_name }}
                    </h2>
                    <p class="text-[#1e408c] font-extrabold text-base md:text-lg mb-1.5 md:mb-3">
                        R$ {{ number_format($order->total, 2, ',', '.') }}
                    </p>

                    <p class="flex items-start gap-1 text-xs md:text-base text-gray-500 mb-3 line-clamp-2">
                        <span class="mt-0.5 text-[#1e408c]">{!! $icon('pin', 'w-3.5 h-3.5') !!}</span>
                        <span>{{ $order->neighborhood ?: $enderecoCompleto }}</span>
                    </p>

                    <a href="{{ $wazeUrl }}" target="_blank" rel="noopener"
                       style="background-color:#33ccff;color:#0b2a36;"
                       class="flex items-center justify-center gap-1.5 w-full py-2.5 md:py-3 rounded-xl font-bold text-xs md:text-base mb-2 transition hover:opacity-90">
                        {!! $icon('navigation', 'w-4 h-4') !!} Waze
                    </a>

                    @if (!$delivery->started_at)
                        <form method="POST" action="{{ route('entregador.deliveries.start', $delivery) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="flex items-center justify-center gap-1.5 w-full bg-[#1e408c] hover:bg-[#162f69] text-white py-2.5 md:py-3 rounded-xl font-bold text-xs md:text-base transition">
                                {!! $icon('play', 'w-3.5 h-3.5') !!} Iniciar
                            </button>
                        </form>
                    @else
                        <div class="location-tracker" data-delivery-id="{{ $delivery->id }}" data-location-url="{{ route('entregador.deliveries.location', $delivery) }}">
                            <p class="flex items-center justify-center gap-1 text-[10px] md:text-sm text-green-700 font-bold mb-2">
                                {!! $icon('signal', 'w-3.5 h-3.5') !!} GPS ativo
                            </p>
                        </div>

                        <form method="POST" action="{{ route('entregador.deliveries.complete', $delivery) }}"
                              onsubmit="return confirm('Confirmar que a entrega foi concluída?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="flex items-center justify-center gap-1.5 w-full bg-green-600 hover:bg-green-700 text-white py-2.5 md:py-3 rounded-xl font-bold text-xs md:text-base transition">
                                {!! $icon('check', 'w-4 h-4') !!} Entregue
                            </button>
                        </form>
                    @endif

                </div>
                @endif
            </div>
        @empty
            <div class="col-span-2 md:col-span-1 text-center py-24">
                <div class="w-20 h-20 mx-auto rounded-full bg-[#e6ecf7] text-[#1e408c] flex items-center justify-center mb-4">
                    {!! $icon('inbox', 'w-9 h-9') !!}
                </div>
                <p class="font-bold text-gray-700">Nenhuma entrega no momento</p>
                <p class="text-sm text-gray-400 mt-1">Quando uma nova entrega chegar, ela aparece aqui.</p>
            </div>
        @endforelse
    </div>

    {{-- Barra flutuante: aparece quando pelo menos uma entrega está selecionada --}}
    <div id="bulk-bar" class="hidden fixed bottom-0 inset-x-0 bg-gray-900 text-white px-4 py-3 flex items-center justify-between shadow-lg z-20">
        <span id="bulk-count" class="text-sm font-semibold">0 selecionada(s)</span>
        <div class="flex gap-2">
            <button type="button" id="bulk-clear" class="text-sm text-gray-300 hover:text-white px-3 py-2">
                Cancelar
            </button>
            <button type="button" id="bulk-delete-btn" class="flex items-center gap-1.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold px-4 py-2 rounded-xl">
                {!! $icon('trash', 'w-4 h-4') !!} Excluir selecionadas
            </button>
        </div>
    </div>

    {{-- Modal: pede motivo e senha de acesso antes de excluir --}}
    <div id="delete-modal" class="hidden fixed inset-0 bg-black/50 z-30 flex items-end sm:items-center justify-center p-4">
        <div class="bg-white rounded-2xl w-full max-w-md p-5 shadow-xl">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-10 h-10 rounded-full bg-red-50 text-red-600 flex items-center justify-center">
                    {!! $icon('trash', 'w-5 h-5') !!}
                </div>
                <h3 class="text-lg font-bold text-gray-800">Excluir entrega(s)</h3>
            </div>
            <p class="text-sm text-gray-500 mb-4" id="delete-modal-count">
                {{ count(old('delivery_ids', [])) }} entrega(s) selecionada(s) será(ão) removida(s) da sua fila.
            </p>

            @if ($errors->has('password') || $errors->has('reason'))
                <p class="text-sm text-red-600 bg-red-50 rounded-lg px-3 py-2 mb-3">
                    {{ $errors->first('password') ?: $errors->first('reason') }}
                </p>
            @endif

            <form id="bulk-delete-form" method="POST" action="{{ route('entregador.deliveries.bulk-delete') }}">
                @csrf

                <div id="bulk-delete-ids">
                    @foreach (old('delivery_ids', []) as $id)
                        <input type="hidden" name="delivery_ids[]" value="{{ $id }}">
                    @endforeach
                </div>

                <label class="block text-sm font-semibold text-gray-700 mb-1">Motivo</label>
                <textarea name="reason" required rows="2"
                          class="w-full rounded-xl border-gray-300 shadow-sm text-base mb-3"
                          placeholder="Ex: pedido duplicado, endereço errado...">{{ old('reason') }}</textarea>

                <label class="block text-sm font-semibold text-gray-700 mb-1">Sua senha de acesso</label>
                <input type="password" name="password" required
                       class="w-full rounded-xl border-gray-300 shadow-sm text-base mb-1"
                       placeholder="Senha">

                <div class="flex gap-2 mt-4">
                    <button type="button" id="delete-modal-cancel"
                            class="flex-1 border border-gray-300 text-gray-700 py-2.5 rounded-xl font-semibold">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2.5 rounded-xl font-semibold">
                        Confirmar exclusão
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Seleção múltipla e exclusão em massa
        (function () {
            const getCheckboxes = () => Array.from(document.querySelectorAll('.delivery-checkbox'));
            const bulkBar = document.getElementById('bulk-bar');
            const bulkCount = document.getElementById('bulk-count');
            const deleteModal = document.getElementById('delete-modal');
            const deleteModalCount = document.getElementById('delete-modal-count');
            const bulkDeleteIdsContainer = document.getElementById('bulk-delete-ids');

            function updateBulkBar() {
                const selected = getCheckboxes().filter(cb => cb.checked);
                if (selected.length > 0) {
                    bulkBar.classList.remove('hidden');
                    bulkCount.textContent = selected.length + ' selecionada(s)';
                } else {
                    bulkBar.classList.add('hidden');
                }
            }

            getCheckboxes().forEach(cb => cb.addEventListener('change', updateBulkBar));

            document.getElementById('bulk-clear').addEventListener('click', function () {
                getCheckboxes().forEach(cb => { cb.checked = false; });
                updateBulkBar();
            });

            document.getElementById('bulk-delete-btn').addEventListener('click', function () {
                const selected = getCheckboxes().filter(cb => cb.checked);
                if (selected.length === 0) return;

                bulkDeleteIdsContainer.innerHTML = '';
                selected.forEach(function (cb) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'delivery_ids[]';
                    input.value = cb.value;
                    bulkDeleteIdsContainer.appendChild(input);
                });

                deleteModalCount.textContent = selected.length + ' entrega(s) selecionada(s) será(ão) removida(s) da sua fila.';
                deleteModal.classList.remove('hidden');
                bulkBar.classList.add('hidden'); // some junto com a barra, o modal já tem seu próprio botão de excluir
            });

            document.getElementById('delete-modal-cancel').addEventListener('click', function () {
                deleteModal.classList.add('hidden');
                updateBulkBar(); // volta a mostrar a barra se ainda houver itens selecionados
            });

            // Se voltamos aqui após um erro de validação (ex: senha errada),
            // reabre o modal automaticamente com o motivo e as entregas já preenchidos.
            @if ($errors->has('password') || $errors->has('reason'))
                deleteModal.classList.remove('hidden');
                bulkBar.classList.add('hidden');
            @endif
        })();
    </script>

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
                const mine = msg.sender === 'entregador';
                const div = document.createElement('div');
                div.className = mine ? 'text-right' : 'text-left';

                // textContent evita que a mensagem do cliente injete HTML na tela
                const span = document.createElement('span');
                span.className = 'inline-block px-2.5 py-1 rounded-lg text-xs '
                    + (mine ? 'bg-[#1e408c] text-white' : 'bg-gray-200 text-gray-800');
                span.textContent = msg.message;

                div.appendChild(span);
                messagesBox.appendChild(div);
            }

            fetch(historyUrl)
                .then(res => res.json())
                .then(data => {
                    data.messages.forEach(renderMessage);
                    messagesBox.scrollTop = messagesBox.scrollHeight;
                });

            document.addEventListener('DOMContentLoaded', function () {
    window.Echo?.channel('order.' + orderId + '.chat')
        .listen('.chat.message', function (e) {
            renderMessage(e);
            messagesBox.scrollTop = messagesBox.scrollHeight;
        });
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

<script>
document.addEventListener('DOMContentLoaded', () => {
    // "Retrato" da lista: entregas na tela e quais já foram iniciadas
    const retrato = (doc) => [
        ...[...doc.querySelectorAll('.delivery-checkbox')].map(el => el.value),
        ...[...doc.querySelectorAll('.location-tracker')].map(el => 'rota' + el.dataset.deliveryId),
    ].join(',');

    const atual = retrato(document);

    // Não recarrega enquanto o entregador está no meio de algo
    const ocupado = () =>
        !document.getElementById('delete-modal').classList.contains('hidden') ||
        document.querySelector('.delivery-checkbox:checked') ||
        [...document.querySelectorAll('.chat-input')].some(i => i.value || i === document.activeElement);

    const conferir = async () => {
        if (document.hidden || ocupado()) return;

        const resposta = await fetch(location.href, { cache: 'no-store' });
        if (!resposta.ok) return;

        const novo = new DOMParser().parseFromString(await resposta.text(), 'text/html');

        if (retrato(novo) !== atual && !ocupado()) location.reload();
    };

    // Ao vivo, pelo mesmo canal do painel
    window.Echo?.channel('store.{{ auth()->user()->store->id }}.orders')
        .listen('.order.updated', () => setTimeout(conferir, 600));

    // Reserva: confere a cada 15 segundos, caso algum evento não chegue
    setInterval(conferir, 15000);
    document.addEventListener('visibilitychange', conferir);
});
</script>

</body>
</html>