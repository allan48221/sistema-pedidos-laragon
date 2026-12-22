@php
    $user = auth()->user();
    $inner = ($wide ?? false) ? 'px-4 lg:px-6' : 'max-w-5xl mx-auto px-4';
@endphp

<header class="bg-white border-b sticky top-0 z-20 shrink-0">
    <div class="{{ $inner }} h-16 flex items-center justify-between gap-3">

        <div class="min-w-0">
            <h1 class="text-base font-bold text-gray-800 truncate">{{ $store->name }}</h1>
            <p class="text-xs text-gray-500 truncate">{{ $user->roleLabel() }} · {{ $user->name }}</p>
        </div>

        <nav class="flex items-center gap-2 shrink-0">
            @if ($user->isCaixa())
                <a href="{{ route('atendente.select-table') }}"
                   class="inline-flex items-center justify-center h-10 px-4 rounded-lg text-sm font-semibold transition
                          {{ request()->routeIs('atendente.*') ? 'bg-indigo-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    Mesas
                </a>

                <a href="{{ route('caixa.index') }}"
                   class="inline-flex items-center justify-center h-10 px-4 rounded-lg text-sm font-semibold transition
                          {{ request()->routeIs('caixa.*') ? 'bg-indigo-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    Caixa
                </a>
            @endif

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit"
                        class="inline-flex items-center justify-center h-10 px-4 rounded-lg text-sm font-semibold
                               border border-red-200 text-red-600 hover:bg-red-50 transition">
                    Sair
                </button>
            </form>
        </nav>
    </div>
</header>

@if (session('success'))
    <div class="shrink-0 bg-green-50 border-b border-green-200 text-green-700 text-sm py-2 px-4 flex items-center justify-center gap-2">
        <svg class="w-4 h-4 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 010 1.4l-7.5 7.5a1 1 0 01-1.4 0L3.3 9.7a1 1 0 111.4-1.4l3.8 3.8 6.8-6.8a1 1 0 011.4 0z" clip-rule="evenodd"/></svg>
        <span>{{ session('success') }}</span>
    </div>
@endif
@if (session('error'))
    <div class="shrink-0 bg-red-50 border-b border-red-200 text-red-700 text-sm text-center py-2 px-4">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="shrink-0 bg-red-50 border-b border-red-200 text-red-700 text-sm text-center py-2 px-4">{{ $errors->first() }}</div>
@endif