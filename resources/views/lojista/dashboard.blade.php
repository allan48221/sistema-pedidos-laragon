<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div class="flex items-center gap-3">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Painel — {{ $store->name }}
                </h2>

                @if ($store->isOpenNow())
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1 rounded-full bg-green-100 text-green-700">
                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                        Aberta
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1 rounded-full bg-red-100 text-red-700">
                        <span class="w-2 h-2 rounded-full bg-red-500"></span>
                        Fechada
                    </span>
                @endif
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ url('/cozinha') }}"
                   target="_blank"
                   class="inline-flex items-center gap-1.5 text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                    Cozinha
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-red-600 bg-red-50 hover:bg-red-100 px-4 py-2 rounded-lg transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                        </svg>
                        Sair
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gradient-to-b from-indigo-50/60 via-gray-50 to-gray-50 min-h-screen">
       <div class="painel">
<div class="painel-centro space-y-8">

          {{-- Informações da loja --}}
<div class="rounded-2xl shadow-sm overflow-hidden"
     style="background: linear-gradient(to right, #1e408c, #2a56b8, #1e408c);">
    <div class="flex items-center gap-5 p-6">

        @if ($store->logo)
            <img src="{{ Storage::url($store->logo) }}"
                 alt="{{ $store->name }}"
                 class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-lg">
        @else
            <div class="w-24 h-24 rounded-full bg-white/20 border-4 border-white shadow-lg flex items-center justify-center text-4xl">
                🍽️
            </div>
        @endif

        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-2xl font-bold text-white">
                    {{ $store->name }}
                </h1>

               
            </div>

           <p class="text-white">
    {{ $store->phone ?? 'Telefone não informado' }}
</p>
        </div>

    </div>
</div>
            {{-- Cards de números --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl shadow-sm p-5 hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm font-medium text-gray-500">Pedidos hoje</p>
                        <div class="w-9 h-9 rounded-full bg-gray-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-gray-800">{{ $stats['orders_today'] }}</p>
                </div>

                <div class="bg-gradient-to-br from-green-50 to-white rounded-2xl shadow-sm p-5 hover:shadow-md transition border border-green-100">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm font-medium text-gray-500">Vendas hoje</p>
                        <div class="w-9 h-9 rounded-full bg-green-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-green-600">
                        R$ {{ number_format($stats['revenue_today'], 2, ',', '.') }}
                    </p>
                </div>

                <div class="bg-gradient-to-br from-blue-50 to-white rounded-2xl shadow-sm p-5 hover:shadow-md transition border border-blue-100">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm font-medium text-gray-500">Em andamento</p>
                        <div class="w-9 h-9 rounded-full bg-blue-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-blue-600">{{ $stats['in_progress'] }}</p>
                </div>

                <div class="bg-gradient-to-br from-indigo-50 to-white rounded-2xl shadow-sm p-5 hover:shadow-md transition border border-indigo-100">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm font-medium text-gray-500">Concluídos hoje</p>
                        <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-indigo-600">{{ $stats['completed_today'] }}</p>
                </div>
            </div>

            {{-- Operação do dia --}}
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wide">Operação do dia</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="{{ route('lojista.categories.index') }}"
                       class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all flex items-center gap-3 min-h-[104px]">
                        <div class="w-11 h-11 rounded-xl bg-blue-100 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-19.5 0v6a2.25 2.25 0 002.25 2.25h15a2.25 2.25 0 002.25-2.25v-6m-19.5 0h19.5M4.5 9.75V6.75A2.25 2.25 0 016.75 4.5h4.243c.464 0 .909.184 1.237.513l1.757 1.757a1.5 1.5 0 001.06.44H17.25a2.25 2.25 0 012.25 2.25v.75" />
                            </svg>
                        </div>
                        <h3 class="text-base font-semibold text-gray-800">Categorias</h3>
                    </a>

                    <a href="{{ route('lojista.products.index') }}"
                       class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all flex items-center gap-3 min-h-[104px]">
                        <div class="w-11 h-11 rounded-xl bg-blue-100 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-semibold text-gray-800">Produtos</h3>
                    </a>

                    @if ($store->hasQrCode() && Route::has('lojista.tables.index'))
                        <a href="{{ route('lojista.tables.index') }}"
                           class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all flex items-center gap-3 min-h-[104px]">
                            <div class="w-11 h-11 rounded-xl bg-blue-100 flex items-center justify-center shrink-0">
                                <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0110.5 18.375m11.25-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h17.25" />
                                </svg>
                            </div>
                            <h3 class="text-base font-semibold text-gray-800">Mesas / QR Code</h3>
                        </a>
                    @endif

                    <a href="{{ url('/cozinha') }}"
                       target="_blank"
                       class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all flex items-center gap-3 min-h-[104px]">
                        <div class="w-11 h-11 rounded-xl bg-orange-100 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-semibold text-gray-800">Cozinha</h3>
                    </a>
                </div>
            </div>

            {{-- Configurações --}}
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.828c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.828c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wide">Configurações</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="{{ route('lojista.reports.index') }}"
                       class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all flex items-center gap-3 min-h-[104px]">
                        <div class="w-11 h-11 rounded-xl bg-gray-100 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-semibold text-gray-800">Relatórios</h3>
                    </a>

                    <a href="{{ route('lojista.logs.index') }}"
   class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all flex items-center gap-3 min-h-[104px]">
    <div class="w-11 h-11 rounded-xl bg-gray-100 flex items-center justify-center shrink-0">
        <svg class="w-6 h-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
        </svg>
    </div>
    <h3 class="text-base font-semibold text-gray-800">Logs do sistema</h3>
</a>



                    <a href="{{ route('lojista.settings.edit') }}"
                       class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all flex items-center gap-3 min-h-[104px]">
                        <div class="w-11 h-11 rounded-xl bg-gray-100 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.828c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.828c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-semibold text-gray-800">Configurações da loja</h3>
                    </a>

                    <a href="{{ route('lojista.delivery-fee.edit') }}"
                       class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all flex items-center gap-3 min-h-[104px]">
                        <div class="w-11 h-11 rounded-xl bg-gray-100 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.125-.504 1.125-1.125V14.25m-17.25 0h17.25m-17.25 0V9m17.25 5.25V9M3.75 9l1.5-4.5h13.5L20.25 9M3.75 9h16.5" />
                            </svg>
                        </div>
                        <h3 class="text-base font-semibold text-gray-800">Taxa de entrega</h3>
                    </a>

                    <a href="{{ route('lojista.team.index') }}"
                       class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all flex items-center gap-3 min-h-[104px]">
                        <div class="w-11 h-11 rounded-xl bg-purple-100 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-semibold text-gray-800">Minha Equipe</h3>
                    </a>

                    <a href="{{ route('lojista.automation.edit') }}"
                       class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all flex items-center gap-3 min-h-[104px]">
                        <div class="w-11 h-11 rounded-xl bg-gray-100 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94M12 6.75v11.25m-6-6h12" />
                            </svg>
                        </div>
                        <h3 class="text-base font-semibold text-gray-800">Configurar funcionamento</h3>
                    </a>

                                         <a href="{{ route('impressoras.index') }}"
                       class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all flex items-center gap-3 min-h-[104px]">
                        <div class="w-11 h-11 rounded-xl bg-gray-100 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-semibold text-gray-800">Impressoras</h3>
                    </a>

                    @if ($store->hasDelivery())
                        <div x-data="{ copied: false }"
                             class="bg-white p-6 rounded-2xl shadow-sm border border-indigo-100 min-h-[104px] flex flex-col justify-center">
                            <h3 class="text-base font-semibold text-gray-800 mb-1 flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                    </svg>
                                </div>
                                Link de delivery
                            </h3>
                            <div class="flex items-center gap-2 mt-1">
                                <p class="text-xs text-gray-500 break-all flex-1">{{ url('/' . $store->slug) }}</p>
                                <button type="button"
                                    @click="navigator.clipboard.writeText('{{ url('/' . $store->slug) }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                    class="shrink-0 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                    <span x-text="copied ? '✓ Copiado' : 'Copiar'"></span>
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

                       </div>{{-- fim do centro --}}

            {{-- ESQUERDA: pedidos recentes --}}
            <aside class="painel-esq painel-card">
                <div class="painel-topo">
                   <span class="painel-icone" style="background:linear-gradient(135deg,#1e408c,#2a56b8)">
    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
    </svg>
</span>
                    <div>
                        <h3>Pedidos recentes</h3>
                        <p>Últimos que chegaram</p>
                    </div>
                </div>

                @forelse ($recentOrders as $order)
                    @php
                        [$cor, $fundo, $texto] = match ($order->status) {
                            'recebido' => ['#f59e0b', '#fef3c7', '#92400e'],
                            'em_preparo' => ['#3b82f6', '#dbeafe', '#1e40af'],
                            'pronto', 'entregue' => ['#10b981', '#d1fae5', '#065f46'],
                            'saiu_para_entrega' => ['#6366f1', '#e0e7ff', '#3730a3'],
                            'cancelado' => ['#ef4444', '#fee2e2', '#991b1b'],
                            default => ['#9ca3af', '#f3f4f6', '#374151'],
                        };
                       [$icone, $tipo] = match ($order->type) {
    'delivery' => ['delivery', 'Delivery'],
    'pickup' => ['pickup', 'Retirada'],
    default => ['mesa', $order->table?->name ?? 'Mesa'],
};
                    @endphp
                    <div class="pedido" style="border-left-color:{{ $cor }}">
                       <span class="pedido-icone" style="background:{{ $fundo }};color:{{ $texto }}">
    @if ($icone === 'delivery')
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <circle cx="5.5" cy="17" r="2.5" />
            <circle cx="18.5" cy="17" r="2.5" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 17h4.5l2-5H9l-2.5 3.5M14.5 12l1.5-5h2.5M16 12l2.5 3" />
        </svg>
    @elseif ($icone === 'pickup')
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
        </svg>
    @else
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0110.5 18.375m11.25-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h17.25" />
        </svg>
    @endif
</span>
                        <div style="flex:1;min-width:0">
                            <div class="linha">
                                <b>#{{ $order->id }}</b>
                                <b>R$ {{ number_format($order->total, 2, ',', '.') }}</b>
                            </div>
                            <div class="linha fraco">
                                <span>{{ $tipo }} · {{ $order->created_at->format('d/m H:i') }}</span>
                            </div>
                            <span class="selo" style="background:{{ $fundo }};color:{{ $texto }}">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
                        </div>
                    </div>
                @empty
                    <p class="vazio">Nenhum pedido ainda.</p>
                @endforelse
            </aside>

            {{-- DIREITA: produtos mais vendidos --}}
            <aside class="painel-dir painel-card">
                <div class="painel-topo">
                   <span class="painel-icone" style="background:linear-gradient(135deg,#f59e0b,#ef4444)">
    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
    </svg>
</span>
                    <div>
                        <h3>Mais vendidos</h3>
                        <p>Os queridinhos da casa</p>
                    </div>
                </div>

                @php $maxSold = $topProducts->max('total_sold') ?: 1; @endphp

                @forelse ($topProducts->values() as $index => $product)
                    @if ($index === 0)
                        <div class="campeao">
                          <div style="display:flex;justify-content:center">
    <svg class="w-9 h-9" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0" />
    </svg>
</div>
                            <div class="campeao-nome">{{ $product->name }}</div>
                            <div class="campeao-qtd">{{ $product->total_sold }}</div>
                            <div style="font-size:13px;opacity:.85">vendidos · campeão de vendas</div>
                        </div>
                    @else
                        <div class="produto">
                            <span class="posicao">{{ $index + 1 }}º</span>
                            <div style="flex:1;min-width:0">
                                <div class="linha">
                                    <span class="produto-nome">{{ $product->name }}</span>
                                    <b>{{ $product->total_sold }}</b>
                                </div>
                                <div class="barra"><i style="width:{{ max(6, ($product->total_sold / $maxSold) * 100) }}%"></i></div>
                            </div>
                        </div>
                    @endif
                @empty
                    <p class="vazio">Nenhuma venda registrada ainda.</p>
                @endforelse
            </aside>
        </div>
    </div>

    <style>
    /* Troca o lilás/roxo do Tailwind (indigo e purple) pelo azul, sem precisar recompilar */
    :root{--brand:#1e408c;--brand-dark:#162f69;--brand-100:#dbe6f9;--brand-50:#eef3fb}
    .bg-indigo-600{background-color:var(--brand)!important}
    .hover\:bg-indigo-700:hover{background-color:var(--brand-dark)!important}
    .bg-indigo-100,.bg-purple-100{background-color:var(--brand-100)!important}
    .border-indigo-100{border-color:var(--brand-100)!important}
    .text-indigo-600,.text-purple-600{color:var(--brand)!important}

    .painel{display:grid;gap:24px;max-width:1920px;margin:0 auto;padding:0 16px;align-items:start;
        grid-template-columns:minmax(0,1fr);grid-template-areas:"centro" "esq" "dir"}
    .painel-centro{grid-area:centro;min-width:0}
    .painel-esq{grid-area:esq}
    .painel-dir{grid-area:dir}
    @media (min-width:900px){
        .painel{grid-template-columns:repeat(2,minmax(0,1fr));grid-template-areas:"centro centro" "esq dir"}
    }
    @media (min-width:1500px){
        .painel{grid-template-columns:clamp(270px,18vw,340px) minmax(0,1fr) clamp(270px,18vw,340px);grid-template-areas:"esq centro dir"}
    }
    .painel-card{background:#fff;border-radius:24px;padding:18px;box-shadow:0 10px 30px rgba(30,64,140,.10);border:1px solid #dbe6f9;display:flex;flex-direction:column;gap:12px}
    .painel-topo{display:flex;align-items:center;gap:12px;margin-bottom:4px}
    .painel-topo h3{font-size:16px;font-weight:800;color:#111827;line-height:1.2}
    .painel-topo p{font-size:12px;color:#9ca3af}
    .painel-icone{width:44px;height:44px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:22px;flex:none}
    .linha{display:flex;justify-content:space-between;gap:8px;font-size:14px;color:#111827}
    .fraco{font-size:12px;color:#6b7280;margin-top:2px}
    .pedido{display:flex;gap:12px;align-items:center;padding:12px;border-radius:16px;background:#f9fafb;border-left:4px solid;transition:transform .15s,box-shadow .15s}
    .pedido:hover{transform:translateY(-2px);box-shadow:0 8px 18px rgba(17,24,39,.08)}
    .pedido-icone{width:40px;height:40px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex:none}
    .selo{display:inline-block;margin-top:6px;font-size:11px;font-weight:700;padding:3px 10px;border-radius:99px}
    .campeao{text-align:center;color:#fff;border-radius:20px;padding:20px 14px;background:linear-gradient(135deg,#162f69,#2a56b8)}
    .campeao-nome{font-size:17px;font-weight:800;margin-top:4px}
    .campeao-qtd{font-size:44px;font-weight:800;line-height:1.1;margin-top:6px}
    .produto{display:flex;gap:12px;align-items:center;padding:8px 4px}
    .posicao{width:34px;height:34px;border-radius:99px;background:#eef3fb;color:#1e408c;font-weight:800;font-size:13px;display:flex;align-items:center;justify-content:center;flex:none}
    .produto-nome{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .barra{height:8px;border-radius:99px;background:#f3f4f6;margin-top:6px;overflow:hidden}
    .barra i{display:block;height:100%;border-radius:99px;background:linear-gradient(90deg,#7ea2e0,#1e408c)}
    .vazio{text-align:center;color:#9ca3af;font-size:14px;padding:20px 0}
</style>
 <script>
    window.APP_CONFIG = window.APP_CONFIG || {
        reverbKey: @json(config('reverb.apps.apps.0.key')),
        reverbHost: @json(config('reverb_public.host')),
        reverbPort: {{ (int) config('reverb_public.port') }},
        reverbScheme: @json(config('reverb_public.scheme')),
    };

    document.addEventListener('DOMContentLoaded', () => {
        if (!window.Echo) {
            console.error('Painel: Reverb/Echo não foi inicializado.');
            return;
        }

        // Partes do painel que mudam quando um pedido muda
        const partes = ['.painel-centro > .grid', '.painel-esq', '.painel-dir'];
        let espera;

        const atualizar = () => {
            clearTimeout(espera);
            espera = setTimeout(async () => {
                const resposta = await fetch(location.href, { cache: 'no-store' });
                if (!resposta.ok) return;

                const novo = new DOMParser().parseFromString(await resposta.text(), 'text/html');

                partes.forEach(seletor => {
                    const atual = document.querySelector(seletor);
                    const atualizado = novo.querySelector(seletor);
                    if (atual && atualizado) atual.innerHTML = atualizado.innerHTML;
                });
            }, 600);
        };

        window.Echo.channel('store.{{ $store->id }}.orders').listen('.order.updated', atualizar);

        // Voltou para a aba: confere se perdeu alguma coisa
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) atualizar();
        });
    });
</script>     
</x-app-layout>