@php
    // Ícones em SVG. Uso: {!! $icon('delivery') !!} ou {!! $icon('delivery', 'w-4 h-4') !!}
    $p = fn (string $d) => '<path stroke-linecap="round" stroke-linejoin="round" d="' . $d . '"/>';

    $iconPaths = [
        'delivery' => '<circle cx="5.5" cy="17" r="2.5"/><circle cx="18.5" cy="17" r="2.5"/>'
            . $p('M8 17h4.5l2-5H9l-2.5 3.5M14.5 12l1.5-5h2.5M16 12l2.5 3'),
        'pickup' => $p('M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z'),
        'mesa' => $p('M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0110.5 18.375m11.25-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h17.25'),
        'trash' => $p('M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0'),
        'download' => $p('M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3'),
        'card' => $p('M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z'),
        'check' => $p('M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z'),
        'money' => $p('M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z'),
        'x' => $p('M6 18L18 6M6 6l12 12'),
        'orders' => $p('M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z'),
        'users' => $p('M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z'),
    ];

    $icon = fn (string $name, string $class = 'w-5 h-5') =>
        '<svg class="' . $class . ' shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">'
        . ($iconPaths[$name] ?? '') . '</svg>';

    // Ícone + texto do tipo do pedido (delivery, retirada ou mesa/comanda)
    $tipoDoPedido = function ($o, bool $comMesa = false) {
        return match ($o->type) {
            'delivery' => ['delivery', 'Delivery'],
            'pickup' => ['pickup', 'Retirada'],
            default => ['mesa', $o->comanda_number
                ? 'Comanda ' . $o->comanda_number . ($comMesa && $o->table_number ? ' · Mesa ' . $o->table_number : '')
                : ($o->table?->name ?? 'Mesa')],
        };
    };

    $money = fn ($v) => 'R$ ' . number_format((float) $v, 2, ',', '.');
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Relatórios</h2>
    </x-slot>

    <div class="py-12 min-h-screen" style="background:linear-gradient(180deg,#eef3fb 0%,#f9fafb 35%,#f9fafb 100%)">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Filtro de período (pills) + atendente + exportar --}}
            <div class="bg-white rounded-2xl shadow-sm p-4 flex flex-wrap items-center justify-between gap-3">
                <form method="GET" id="period-form" class="flex flex-wrap items-center gap-2">
                    @php
                        $periods = [
                            'today' => 'Hoje',
                            '7days' => 'Últimos 7 dias',
                            'month' => 'Este mês',
                            'custom' => 'Personalizado',
                        ];
                    @endphp

                    @foreach ($periods as $value => $label)
                        <label class="cursor-pointer">
                            <input type="radio" name="period" value="{{ $value }}"
                                {{ $period === $value ? 'checked' : '' }}
                                onchange="this.form.submit()"
                                class="periodo-opcao sr-only">
                            <span class="periodo-pill inline-block text-sm font-semibold px-4 py-2 rounded-full border transition bg-white text-gray-600 border-gray-200">
                                {{ $label }}
                            </span>
                        </label>
                    @endforeach

                    {{-- Filtro por atendente / caixa --}}
                    <select name="waiter" onchange="this.form.submit()"
                            class="rounded-full border-gray-200 shadow-sm text-sm font-semibold text-gray-600 py-2 pl-4 pr-8">
                        <option value="">Todos os atendentes</option>
                        @foreach ($waiterOptions as $opt)
                            <option value="{{ $opt->id }}" {{ (string) $waiter === (string) $opt->id ? 'selected' : '' }}>
                                {{ $opt->name }} ({{ $opt->roleLabel() }})
                            </option>
                        @endforeach
                        <option value="none" {{ $waiter === 'none' ? 'selected' : '' }}>Cliente (site / QR Code)</option>
                    </select>

                    @if ($period === 'custom')
                        <input type="date" name="start" value="{{ $start->format('Y-m-d') }}"
                            class="rounded-lg border-gray-200 shadow-sm text-sm">
                        <span class="text-gray-400 text-sm">até</span>
                        <input type="date" name="end" value="{{ $end->format('Y-m-d') }}"
                            class="rounded-lg border-gray-200 shadow-sm text-sm">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                            Aplicar
                        </button>
                    @endif
                </form>

                @include('relatorio-pdf')
            </div>

            {{-- Cards de resumo --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl shadow-sm p-5">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm font-medium text-gray-500">Pedidos realizados</p>
                        <div class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center text-gray-500">
                            {!! $icon('orders') !!}
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['total_orders'] }}</p>
                </div>

                <div class="bg-gradient-to-br from-green-50 to-white rounded-2xl shadow-sm p-5 border border-green-100">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm font-medium text-gray-500">Concluídos</p>
                        <div class="w-9 h-9 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                            {!! $icon('check') !!}
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-green-600">{{ $stats['delivered'] }}</p>
                </div>

                <div class="bg-gradient-to-br from-red-50 to-white rounded-2xl shadow-sm p-5 border border-red-100">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm font-medium text-gray-500">Cancelados</p>
                        <div class="w-9 h-9 rounded-full bg-red-100 flex items-center justify-center text-red-600">
                            {!! $icon('x') !!}
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-red-600">{{ $stats['cancelled'] }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $stats['cancellation_rate'] }}% do total</p>
                </div>

                <div class="rounded-2xl shadow-sm p-5 border border-indigo-100" style="background:linear-gradient(135deg,#eef3fb,#ffffff)">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm font-medium text-gray-500">Valor vendido</p>
                        <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600">
                            {!! $icon('money') !!}
                        </div>
                    </div>
                    <p class="text-2xl font-bold text-indigo-600">
                        {{ $money($stats['revenue']) }}
                    </p>
                </div>
            </div>

            {{-- Ticket médio + separação por tipo --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center shrink-0 text-amber-600">
                        {!! $icon('card', 'w-6 h-6') !!}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm text-gray-500">Ticket médio</p>
                        <p class="text-xl font-bold text-gray-800">{{ $money($stats['average_ticket']) }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-orange-100 flex items-center justify-center shrink-0 text-orange-600">
                        {!! $icon('delivery', 'w-6 h-6') !!}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm text-gray-500">Delivery</p>
                        <p class="text-xl font-bold text-gray-800">{{ $money($byType['delivery']['revenue']) }}</p>
                        <p class="text-xs text-gray-400">{{ $byType['delivery']['orders'] }} {{ $byType['delivery']['orders'] === 1 ? 'pedido' : 'pedidos' }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0" style="background:#ccfbf1;color:#0f766e">
                        {!! $icon('pickup', 'w-6 h-6') !!}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm text-gray-500">Retirada</p>
                        <p class="text-xl font-bold text-gray-800">{{ $money($byType['pickup']['revenue']) }}</p>
                        <p class="text-xs text-gray-400">{{ $byType['pickup']['orders'] }} {{ $byType['pickup']['orders'] === 1 ? 'pedido' : 'pedidos' }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm p-5 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center shrink-0 text-blue-600">
                        {!! $icon('mesa', 'w-6 h-6') !!}
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm text-gray-500">Mesa</p>
                        <p class="text-xl font-bold text-gray-800">{{ $money($byType['local']['revenue']) }}</p>
                        <p class="text-xs text-gray-400">{{ $byType['local']['orders'] }} {{ $byType['local']['orders'] === 1 ? 'pedido' : 'pedidos' }}</p>
                    </div>
                </div>
            </div>

            {{-- Entregas por entregador --}}
           {{-- Entregas por entregador --}}
<div class="bg-white rounded-2xl shadow-sm p-6">
    <div class="flex items-center gap-2 mb-1">
        <span style="color:#1e408c">{!! $icon('delivery', 'w-5 h-5') !!}</span>
        <h3 class="font-semibold text-gray-800">Entregas por entregador</h3>
    </div>
    <p class="text-xs text-gray-400 mb-4">Quantas entregas cada um concluiu no período e quanto elas somaram.</p>

    @forelse ($byCourier as $i => $courier)
        <div class="border border-gray-100 rounded-xl p-4 mb-3">
            <div class="flex items-center gap-3 mb-3">
                <span class="rank {{ $i < 3 ? 'rank-' . ($i + 1) : '' }}">{{ $i + 1 }}</span>
                <p class="font-semibold text-gray-800">{{ $courier->name }}</p>
                <span class="text-sm text-gray-500">
                    {{ $courier->deliveries }} {{ $courier->deliveries === 1 ? 'entrega' : 'entregas' }}
                </span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-3">
                <div class="bg-gray-50 rounded-xl p-3">
                    <p class="text-xs text-gray-500">Produtos</p>
                    <p class="text-lg font-bold text-gray-800">{{ $money($courier->total - $courier->fees) }}</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-3">
                    <p class="text-xs text-gray-500">+ Taxas de entrega</p>
                    <p class="text-lg font-bold text-gray-800">{{ $money($courier->fees) }}</p>
                    <p class="text-xs text-gray-400">{{ $courier->charged }} com taxa, {{ $courier->deliveries - $courier->charged }} sem taxa</p>
                </div>
                <div class="rounded-xl p-3" style="background:#eef3fb">
                    <p class="text-xs text-gray-500">= Total entregue</p>
                    <p class="text-lg font-bold text-indigo-600">{{ $money($courier->total) }}</p>
                </div>
            </div>
        </div>
    @empty
        <p class="text-gray-400 text-sm text-center py-6">Nenhuma entrega concluída no período.</p>
    @endforelse
</div>

{{-- Formas de pagamento --}}
<div class="bg-white rounded-2xl shadow-sm p-6">
    <h3 class="font-semibold text-gray-800 mb-1">Formas de pagamento</h3>
    <p class="text-xs text-gray-400 mb-4">Como os pedidos do período foram feitos (sem os cancelados).</p>

    @php
        $nomes = [
            'dinheiro' => 'Dinheiro',
            'pix' => 'Pix',
            'credito' => 'Cartão de crédito',
            'debito' => 'Cartão de débito',
            'infinitepay' => 'InfinitePay (online)',
        ];
    @endphp

    @forelse ($byPayment as $pay)
        <div class="flex justify-between items-center border-b border-gray-100 py-2 text-sm">
            <span class="text-gray-700">
                {{ $nomes[$pay->payment_method] ?? 'Mesa / não informado' }}
                <span class="text-xs text-gray-400">({{ $pay->orders }} {{ $pay->orders == 1 ? 'pedido' : 'pedidos' }})</span>
            </span>
            <span class="font-semibold text-gray-800">{{ $money($pay->revenue) }}</span>
        </div>
    @empty
        <p class="text-gray-400 text-sm text-center py-6">Nenhuma venda no período.</p>
    @endforelse
</div>

            {{-- Vendas por atendente / caixa --}}
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-gray-800">Vendas por atendente / caixa</h3>
                    @if ($waiter)
                        <a href="{{ route('lojista.reports.index', ['period' => $period, 'start' => $start->format('Y-m-d'), 'end' => $end->format('Y-m-d')]) }}"
                           class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                            Limpar filtro
                        </a>
                    @endif
                </div>

                @php $maxWaiterRevenue = $byWaiter->max('revenue') ?: 1; @endphp

                @if ($byWaiter->isEmpty())
                    <p class="text-gray-400 text-sm text-center py-6">Nenhum pedido no período.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-xs uppercase tracking-wide text-gray-400 border-b border-gray-100">
                                    <th class="py-2 pr-4 font-medium">Atendente / Caixa</th>
                                    <th class="py-2 px-4 font-medium text-right">Pedidos</th>
                                    <th class="py-2 px-4 font-medium text-right">Cancelados</th>
                                    <th class="py-2 px-4 font-medium text-right">Ticket médio</th>
                                    <th class="py-2 pl-4 font-medium text-right">Valor vendido</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($byWaiter as $row)
                                    @php
                                        $filterValue = $row->id ?? 'none';
                                        $isSelected = (string) $waiter === (string) $filterValue;
                                    @endphp
                                    <tr class="border-b border-gray-50 last:border-0 {{ $isSelected ? 'linha-selecionada' : '' }}">
                                        <td class="py-3 pr-4">
                                            <a href="{{ route('lojista.reports.index', ['period' => $period, 'start' => $start->format('Y-m-d'), 'end' => $end->format('Y-m-d'), 'waiter' => $filterValue]) }}"
                                               class="font-medium text-gray-800 hover:text-indigo-600">
                                                {{ $row->name }}
                                            </a>
                                            @if ($row->role)
                                                <span class="ml-1 text-xs text-gray-400">{{ $row->role }}</span>
                                            @endif
                                            <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden mt-1.5 max-w-xs">
                                                <div class="h-full rounded-full"
                                                     style="background:linear-gradient(90deg,#7ea2e0,#1e408c);width: {{ max(4, ($row->revenue / $maxWaiterRevenue) * 100) }}%"></div>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4 text-right text-gray-700">{{ $row->orders }}</td>
                                        <td class="py-3 px-4 text-right {{ $row->cancelled > 0 ? 'text-red-600' : 'text-gray-400' }}">
                                            {{ $row->cancelled }}
                                        </td>
                                        <td class="py-3 px-4 text-right text-gray-700">
                                            {{ $money($row->average_ticket) }}
                                        </td>
                                        <td class="py-3 pl-4 text-right font-semibold text-gray-800">
                                            {{ $money($row->revenue) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="text-xs text-gray-400 mt-3">
                        Clique em um nome para filtrar toda a tela por essa pessoa. O valor vendido não conta pedidos cancelados.
                        Pedidos de delivery, retirada e QR Code aparecem em "Cliente (site / QR Code)".
                    </p>
                @endif
            </div>

            {{-- Gráfico de vendas por dia --}}
            @if ($dailySales->count() > 0)
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Vendas no período</h3>
                    <canvas id="salesChart" height="80"></canvas>
                </div>
            @endif

            {{-- Pedidos excluídos --}}
            @php
                $deletedOrders = \App\Models\Order::onlyTrashed()
                    ->where('store_id', auth()->user()->store_id)
                    ->whereBetween('deleted_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
                    ->with(['items.product', 'items.addons.productAddon', 'table', 'waiter', 'deletedBy'])
                    ->latest('deleted_at')
                    ->get();
            @endphp

            <div class="bg-white rounded-2xl shadow-sm p-6">
                <div class="flex items-center justify-between mb-1">
                    <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                        <span class="text-gray-400">{!! $icon('trash', 'w-5 h-5') !!}</span>
                        Pedidos excluídos
                    </h3>
                    <span class="text-xs font-semibold text-red-600 bg-red-50 px-2 py-1 rounded-full">
                        {{ $deletedOrders->count() }}
                    </span>
                </div>
                <p class="text-xs text-gray-400 mb-4">
                    Pedidos excluídos na cozinha dentro do período. Eles não entram nos números acima.
                    Clique em um pedido para ver o que ele tinha.
                </p>

                <div class="space-y-2 max-h-96 overflow-y-auto">
                    @forelse ($deletedOrders as $del)
                        @php [$delIcone, $delTipo] = $tipoDoPedido($del); @endphp

                        <details class="border border-gray-100 rounded-lg">
                            <summary class="cursor-pointer px-3 py-2.5 flex justify-between items-center gap-3 text-sm">
                                <div>
                                    <p class="font-medium text-gray-800 flex items-center gap-1.5">
                                        <span class="text-gray-400">{!! $icon($delIcone, 'w-4 h-4') !!}</span>
                                        #{{ $del->id }} — {{ $delTipo }}
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        Pedido: {{ $del->created_at->format('d/m/Y H:i') }}
                                        · Excluído: {{ $del->deleted_at->format('d/m/Y H:i') }}
                                        @if ($del->deletedBy) · por {{ $del->deletedBy->name }} @endif
                                    </p>
                                </div>
                                <p class="font-semibold text-gray-800 shrink-0">
                                    {{ $money($del->total) }}
                                </p>
                            </summary>

                            <div class="px-3 pb-3 pt-2 border-t border-gray-100 text-sm space-y-2">
                                @if ($del->customer_name)
                                    <p class="text-xs text-gray-500">Cliente: {{ $del->customer_name }}</p>
                                @endif

                                @foreach ($del->items as $item)
                                    @php
                                        $adicionais = $item->addons->map(fn ($a) => $a->productAddon?->name)->filter()->implode(', ');
                                    @endphp
                                    <div>
                                        <p class="font-semibold text-gray-700">
                                            {{ $item->quantity }}x {{ $item->product?->name ?? 'Produto removido' }}
                                        </p>
                                        @if ($adicionais)
                                            <p class="text-xs text-gray-500">+ {{ $adicionais }}</p>
                                        @endif
                                        @if ($item->notes)
                                            <p class="text-xs text-red-500 italic">Obs: {{ $item->notes }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </details>
                    @empty
                        <p class="text-gray-400 text-sm text-center py-6">Nenhum pedido excluído no período.</p>
                    @endforelse
                </div>
            </div>

                       <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Produtos mais vendidos --}}
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Produtos mais vendidos no período</h3>
                    <div class="space-y-3">
                        @php
                            $filteredProducts = $topProducts->filter(fn ($p) => $p->total_sold > 0)->values();
                            $maxSold = $filteredProducts->max('total_sold') ?: 1;
                        @endphp
                        @forelse ($filteredProducts as $index => $product)
                            <div class="text-sm">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-gray-700 flex items-center gap-2">
                                        <span class="rank {{ $index < 3 ? 'rank-' . ($index + 1) : '' }}">{{ $index + 1 }}</span>
                                        {{ $product->name }}
                                    </span>
                                    <span class="font-semibold text-gray-800">{{ $product->total_sold }} vendidos</span>
                                </div>
                                <div class="w-full h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full"
                                         style="background:linear-gradient(90deg,#7ea2e0,#1e408c);width: {{ max(6, ($product->total_sold / $maxSold) * 100) }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-400 text-sm text-center py-6">Nenhuma venda no período.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Lista de pedidos --}}
                <div class="bg-white rounded-2xl shadow-sm p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Pedidos do período</h3>
                    <div class="space-y-2 max-h-96 overflow-y-auto">
                        @forelse ($ordersList as $order)
                            @php
                                $statusDot = match(true) {
                                    $order->status === 'recebido' => 'bg-yellow-400',
                                    $order->status === 'em_preparo' => 'bg-blue-500',
                                    in_array($order->status, ['pronto', 'entregue']) => 'bg-green-500',
                                    $order->status === 'saiu_para_entrega' => 'bg-indigo-500',
                                    $order->status === 'cancelado' => 'bg-red-500',
                                    default => 'bg-gray-300',
                                };
                                [$ordIcone, $ordTipo] = $tipoDoPedido($order, true);
                                $order->loadMissing('items.product', 'items.addons.productAddon', 'delivery.deliveryUser', 'waiter', 'table');
                            @endphp

                            <div class="flex justify-between items-center text-sm border-b border-gray-100 pb-2 last:border-0"
                                 onclick="document.getElementById('pedido-{{ $order->id }}').showModal()"
                                 style="cursor:pointer" title="Ver detalhes">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full shrink-0 {{ $statusDot }}"></span>
                                    <div>
                                        <p class="font-medium text-gray-800 flex items-center gap-1.5">
                                            #{{ $order->id }} —
                                            <span class="text-gray-400">{!! $icon($ordIcone, 'w-4 h-4') !!}</span>
                                            {{ $ordTipo }}
                                        </p>
                                        <p class="text-xs text-gray-400">
                                            {{ $order->created_at->format('d/m/Y H:i') }}
                                            @if ($order->waiter) · {{ $order->waiter->name }} @endif
                                        </p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-800">{{ $money($order->total) }}</p>
                                    <span class="text-xs px-2 py-0.5 rounded-full
                                        @class([
                                            'bg-yellow-100 text-yellow-700' => $order->status === 'recebido',
                                            'bg-blue-100 text-blue-700' => $order->status === 'em_preparo',
                                            'bg-green-100 text-green-700' => in_array($order->status, ['pronto', 'entregue']),
                                            'bg-indigo-100 text-indigo-700' => $order->status === 'saiu_para_entrega',
                                            'bg-red-100 text-red-700' => $order->status === 'cancelado',
                                        ])">
                                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                </div>
                            </div>

                            <dialog id="pedido-{{ $order->id }}" class="modal-pedido"
                                    onclick="if (event.target === this) this.close()">
                                <div style="padding:18px">
                                    <div style="display:flex;justify-content:space-between">
                                        <strong>Pedido #{{ $order->id }} — {{ $ordTipo }}</strong>
                                        <button type="button" onclick="this.closest('dialog').close()" aria-label="Fechar">✕</button>
                                    </div>
                                    <p class="text-xs text-gray-400">{{ $order->created_at->format('d/m/Y H:i') }}</p>

                                    <p style="margin-top:10px">
                                        <strong>Status:</strong>
                                        {{ match ($order->status) {
                                            'recebido' => 'Recebido',
                                            'em_preparo' => 'Em preparo',
                                            'pronto' => $order->type === 'pickup' ? 'Pronto, aguardando retirada' : 'Pronto',
                                            'saiu_para_entrega' => 'Saiu para entrega',
                                            'entregue' => 'Entregue',
                                            'cancelado' => 'Cancelado',
                                            default => $order->status,
                                        } }}
                                    </p>

                                    <p style="margin-top:10px"><strong>Cliente:</strong> {{ $order->customer_name ?: 'Não informado' }}</p>
                                    @if ($order->customer_whatsapp)
                                        <p><strong>WhatsApp:</strong> {{ $order->customer_whatsapp }}</p>
                                    @endif
                                    @if ($order->waiter)
                                        <p><strong>Lançado por:</strong> {{ $order->waiter->name }}</p>
                                    @endif

                                    @if ($order->type === 'delivery')
                                        <p><strong>Endereço:</strong> {{ $order->address }}, {{ $order->address_number }} - {{ $order->neighborhood }}</p>
                                        @if ($order->complement)
                                            <p><strong>Complemento:</strong> {{ $order->complement }}</p>
                                        @endif
                                        @if ($order->delivery?->deliveryUser)
                                            <p><strong>Entregador:</strong> {{ $order->delivery->deliveryUser->name }}</p>
                                        @endif
                                    @endif

                                    <p style="margin-top:12px"><strong>Itens</strong></p>
                                    @foreach ($order->items as $item)
                                        @php $adicionais = $item->addons->map(fn ($a) => $a->productAddon?->name)->filter()->implode(', '); @endphp
                                        <div style="border-top:1px solid #eee;padding:6px 0">
                                            <p>{{ $item->quantity }}x {{ $item->product?->name ?? 'Produto removido' }}</p>
                                            @if ($adicionais)
                                                <p class="text-xs text-gray-500">+ {{ $adicionais }}</p>
                                            @endif
                                            @if ($item->notes)
                                                <p class="text-xs text-red-500">Obs: {{ $item->notes }}</p>
                                            @endif
                                        </div>
                                    @endforeach

                                    <p style="border-top:1px solid #eee;padding-top:8px;text-align:right">
                                        <strong>Total: {{ $money($order->total) }}</strong>
                                    </p>
                                </div>
                            </dialog>
                        @empty
                            <p class="text-gray-400 text-sm text-center py-6">Nenhum pedido no período.</p>
                        @endforelse
                    </div>
                    <div class="mt-3">
                        {{ $ordersList->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
    <style>
        /* Troca o lilás/índigo do Tailwind pelo azul, sem precisar recompilar */
        :root{--brand:#1e408c;--brand-dark:#162f69;--brand-100:#dbe6f9;--brand-50:#eef3fb}
        .bg-indigo-600{background-color:var(--brand)!important}
        .hover\:bg-indigo-700:hover{background-color:var(--brand-dark)!important}
        .bg-indigo-500{background-color:var(--brand)!important}
        .bg-indigo-100{background-color:var(--brand-100)!important}
        .text-indigo-600{color:var(--brand)!important}
        .text-indigo-700{color:var(--brand-dark)!important}
        .hover\:text-indigo-600:hover{color:var(--brand)!important}
        .hover\:text-indigo-800:hover{color:var(--brand-dark)!important}
        .border-indigo-100{border-color:var(--brand-100)!important}

        /* Pills do período */
        .periodo-opcao:checked + .periodo-pill{background:var(--brand);color:#fff;border-color:var(--brand)}
        .periodo-pill:hover{border-color:#7ea2e0}
        .periodo-opcao:checked + .periodo-pill:hover{border-color:var(--brand)}

        .linha-selecionada{background:var(--brand-50)}

        /* Posição no ranking (1º, 2º, 3º) */
        .rank{width:26px;height:26px;border-radius:99px;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;background:#f3f4f6;color:#6b7280;flex:none}
        .rank-1{background:#fef3c7;color:#92400e}
        .rank-2{background:#e5e7eb;color:#374151}
        .rank-3{background:#fde4cf;color:#9a3412}
        .modal-pedido{margin:auto;width:360px;max-width:92vw;max-height:85vh;overflow-y:auto;border:0;border-radius:14px;box-shadow:0 20px 50px rgba(0,0,0,.3)}
        .modal-pedido::backdrop{background:rgba(0,0,0,.5)}
    </style>

    @if ($dailySales->count() > 0)
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
        <script>
            const dailyData = @json($dailySales);

            const labels = dailyData.map(d => {
                const [y, m, day] = d.date.split('-');
                return day + '/' + m;
            });
            const revenueValues = dailyData.map(d => parseFloat(d.revenue));

            new Chart(document.getElementById('salesChart'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Vendas (R$)',
                        data: revenueValues,
                        backgroundColor: 'rgba(30, 64, 140, 0.75)',
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: (value) => 'R$ ' + value
                            }
                        }
                    }
                }
            });
        </script>
    @endif
</x-app-layout>