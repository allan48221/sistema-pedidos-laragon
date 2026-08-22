<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Relatórios</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Filtro de período --}}
            <div class="bg-white rounded-lg shadow p-4">
                <form method="GET" class="flex flex-wrap items-end gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Período</label>
                        <select name="period" onchange="this.form.submit()"
                            class="rounded-md border-gray-300 shadow-sm text-sm">
                            <option value="today" {{ $period === 'today' ? 'selected' : '' }}>Hoje</option>
                            <option value="7days" {{ $period === '7days' ? 'selected' : '' }}>Últimos 7 dias</option>
                            <option value="month" {{ $period === 'month' ? 'selected' : '' }}>Este mês</option>
                            <option value="custom" {{ $period === 'custom' ? 'selected' : '' }}>Personalizado</option>
                        </select>
                    </div>

                    @if ($period === 'custom')
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">De</label>
                            <input type="date" name="start" value="{{ $start->format('Y-m-d') }}"
                                class="rounded-md border-gray-300 shadow-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Até</label>
                            <input type="date" name="end" value="{{ $end->format('Y-m-d') }}"
                                class="rounded-md border-gray-300 shadow-sm text-sm">
                        </div>
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm">
                            Aplicar
                        </button>
                    @endif
                </form>
            </div>

            {{-- Cards de resumo --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Pedidos realizados</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total_orders'] }}</p>
                </div>

                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Entregues</p>
                    <p class="text-3xl font-bold text-green-600 mt-1">{{ $stats['delivered'] }}</p>
                </div>

                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Cancelados</p>
                    <p class="text-3xl font-bold text-red-600 mt-1">{{ $stats['cancelled'] }}</p>
                </div>

                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Valor vendido</p>
                    <p class="text-2xl font-bold text-indigo-600 mt-1">
                        R$ {{ number_format($stats['revenue'], 2, ',', '.') }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Produtos mais vendidos --}}
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Produtos mais vendidos no período</h3>
                    <div class="space-y-3">
                        @forelse ($topProducts as $product)
                            @if ($product->total_sold > 0)
                                <div class="flex justify-between items-center text-sm border-b pb-2">
                                    <span class="text-gray-700">{{ $product->name }}</span>
                                    <span class="font-semibold text-gray-800">{{ $product->total_sold }} vendidos</span>
                                </div>
                            @endif
                        @empty
                            <p class="text-gray-400 text-sm">Nenhuma venda no período.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Lista de pedidos --}}
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Pedidos do período</h3>
                    <div class="space-y-2 max-h-96 overflow-y-auto">
                        @forelse ($ordersList as $order)
                            <div class="flex justify-between items-center text-sm border-b pb-2">
                                <div>
                                    <p class="font-medium text-gray-800">#{{ $order->id }}</p>
                                    <p class="text-xs text-gray-400">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-800">
                                        R$ {{ number_format($order->total, 2, ',', '.') }}
                                    </p>
                                    <span class="text-xs text-gray-500">
                                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-400 text-sm">Nenhum pedido no período.</p>
                        @endforelse
                    </div>
                    <div class="mt-3">
                        {{ $ordersList->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>