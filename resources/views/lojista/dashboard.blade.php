<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Painel — {{ $store->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

    {{-- Informações da loja --}}
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center gap-5">

            @if ($store->logo)
                <img src="{{ Storage::url($store->logo) }}"
                     alt="{{ $store->name }}"
                     class="w-24 h-24 rounded-full object-cover border-4 border-indigo-100 shadow">
            @else
                <div class="w-24 h-24 rounded-full bg-indigo-100 flex items-center justify-center text-4xl">
                    🍽️
                </div>
            @endif

            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    {{ $store->name }}
                </h1>

                <p class="text-gray-500">
                    {{ $store->phone ?? 'Telefone não informado' }}
                </p>

                @if($store->hasDelivery())
                    <a href="{{ url('/' . $store->slug) }}"
                       target="_blank"
                       class="text-indigo-600 text-sm hover:underline">
                        🔗 {{ url('/' . $store->slug) }}
                    </a>
                @endif
            </div>

        </div>
    </div>

    {{-- Cards --}}

            {{-- Cards de números --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Pedidos hoje</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['orders_today'] }}</p>
                </div>

                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Vendas hoje</p>
                    <p class="text-3xl font-bold text-green-600 mt-1">
                        R$ {{ number_format($stats['revenue_today'], 2, ',', '.') }}
                    </p>
                </div>

                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Em andamento</p>
                    <p class="text-3xl font-bold text-blue-600 mt-1">{{ $stats['in_progress'] }}</p>
                </div>

                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Concluídos hoje</p>
                    <p class="text-3xl font-bold text-indigo-600 mt-1">{{ $stats['completed_today'] }}</p>
                </div>
            </div>

            {{-- Atalhos --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('lojista.categories.index') }}"
                   class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
                    <h3 class="text-base font-semibold text-gray-800">📂 Categorias</h3>
                </a>

                <a href="{{ route('lojista.products.index') }}"
                   class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
                    <h3 class="text-base font-semibold text-gray-800">🍔 Produtos</h3>
                </a>

                @if ($store->hasQrCode() && Route::has('lojista.tables.index'))
                    <a href="{{ route('lojista.tables.index') }}"
                       class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
                        <h3 class="text-base font-semibold text-gray-800">🍽️ Mesas / QR Code</h3>
                    </a>
                @endif

                @if ($store->hasDelivery())
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-base font-semibold text-gray-800 mb-1">🔗 Link de delivery</h3>
                        <p class="text-xs text-gray-500 break-all">{{ url('/' . $store->slug) }}</p>
                    </div>
                @endif
                <a href="{{ route('lojista.reports.index') }}"
   class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
    <h3 class="text-base font-semibold text-gray-800">📊 Relatórios</h3>
</a>

<a href="{{ route('lojista.settings.edit') }}"
   class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
    <h3 class="text-base font-semibold text-gray-800">⚙️ Configurações da loja</h3>
</a>

<a href="{{ route('lojista.team.index') }}"
   class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
    <h3 class="text-base font-semibold text-gray-800">👥 Minha Equipe</h3>
</a>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Pedidos recentes --}}
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Pedidos recentes</h3>
                    <div class="space-y-3">
                        @forelse ($recentOrders as $order)
                            <div class="flex justify-between items-center text-sm border-b pb-2">
                                <div>
                                    <p class="font-medium text-gray-800">
                                        #{{ $order->id }} —
                                        {{ $order->type === 'delivery' ? '🛵 Delivery' : '🍽️ ' . ($order->table?->name ?? 'Mesa') }}
                                    </p>
                                    <p class="text-xs text-gray-400">{{ $order->created_at->format('d/m H:i') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-800">
                                        R$ {{ number_format($order->total, 2, ',', '.') }}
                                    </p>
                                    <span class="text-xs px-2 py-0.5 rounded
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
                        @empty
                            <p class="text-gray-400 text-sm">Nenhum pedido ainda.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Produtos mais vendidos --}}
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">Produtos mais vendidos</h3>
                    <div class="space-y-3">
                        @forelse ($topProducts as $product)
                            <div class="flex justify-between items-center text-sm border-b pb-2">
                                <span class="text-gray-700">{{ $product->name }}</span>
                                <span class="font-semibold text-gray-800">{{ $product->total_sold }} vendidos</span>
                            </div>
                        @empty
                            <p class="text-gray-400 text-sm">Nenhuma venda registrada ainda.</p>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>