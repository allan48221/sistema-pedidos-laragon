<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Logs do sistema</h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-b from-indigo-50/60 via-gray-50 to-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Histórico de atividades</h3>

                {{-- Filtros --}}
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <a href="{{ route('lojista.logs.index', ['periodo' => 'hoje']) }}"
                       class="px-3 py-1.5 rounded-lg text-sm font-medium {{ $periodo === 'hoje' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        Hoje
                    </a>
                    <a href="{{ route('lojista.logs.index', ['periodo' => '7dias']) }}"
                       class="px-3 py-1.5 rounded-lg text-sm font-medium {{ $periodo === '7dias' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                        Últimos 7 dias
                    </a>

                    <form method="GET" action="{{ route('lojista.logs.index') }}" class="flex items-center gap-2">
                        <input type="hidden" name="periodo" value="data">
                        <input type="date" name="data" value="{{ $data }}" max="{{ now()->toDateString() }}" required
                               class="rounded-lg border-gray-300 text-sm py-1.5 {{ $periodo === 'data' ? 'ring-2 ring-indigo-500' : '' }}">
                        <button type="submit"
                                class="px-3 py-1.5 rounded-lg text-sm font-medium {{ $periodo === 'data' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                            Filtrar data
                        </button>
                    </form>
                </div>

                <p class="text-xs text-gray-400 mb-4">Mostrando: {{ $rotulo }}</p>

                <div class="space-y-3">
                    @forelse ($logs as $log)
                        @php
                            $iconBg = match(true) {
                                str_starts_with($log->action, 'order_cancelled') => 'bg-red-100 text-red-600',
                                str_starts_with($log->action, 'product_') => 'bg-blue-100 text-blue-600',
                                str_starts_with($log->action, 'addon_') => 'bg-purple-100 text-purple-600',
                                str_starts_with($log->action, 'login') => 'bg-green-100 text-green-600',
                                default => 'bg-gray-100 text-gray-600',
                            };
                        @endphp
                        <div class="flex items-start gap-3 border-b border-gray-100 pb-3 last:border-0">
                            <div class="w-9 h-9 rounded-full {{ $iconBg }} flex items-center justify-center shrink-0 mt-0.5">
                                @if (str_starts_with($log->action, 'login'))
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.5-1.632z" />
                                    </svg>
                                @else
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                    </svg>
                                @endif
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-800">{{ $log->description }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">
                                    {{ $log->user_name }} — {{ $log->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-400 text-sm text-center py-10">Nenhuma atividade neste período.</p>
                    @endforelse
                </div>

                <div class="mt-4">
                    {{ $logs->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>