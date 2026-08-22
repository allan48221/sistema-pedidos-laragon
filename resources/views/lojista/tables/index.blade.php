<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mesas</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="font-semibold text-gray-700 mb-3">Nova mesa</h3>
                <form action="{{ route('lojista.tables.store') }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="text" name="name" placeholder="Ex: Mesa 06"
                        class="flex-1 rounded-md border-gray-300 shadow-sm" required>
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                        Adicionar
                    </button>
                </form>
                @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse ($tables as $table)
                    @php
                        $tableUrl = url('/' . $store->slug . '/mesa/' . $table->code);
                    @endphp
                    <div class="bg-white rounded-lg shadow p-4 text-center">
                        <h3 class="font-semibold text-gray-800 mb-2">{{ $table->name }}</h3>

                        <div class="flex justify-center mb-2">
                            {!! QrCode::size(160)->generate($tableUrl) !!}
                        </div>

                        <p class="text-xs text-gray-400 break-all mb-3">{{ $tableUrl }}</p>

                        <div class="flex justify-center gap-3">
                            <a href="{{ route('lojista.tables.qrcode.print', $table) }}" target="_blank"
                               class="text-indigo-600 hover:underline text-sm">Imprimir</a>

                            <form action="{{ route('lojista.tables.destroy', $table) }}" method="POST"
                                  onsubmit="return confirm('Excluir esta mesa?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline text-sm">Excluir</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">Nenhuma mesa cadastrada ainda.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>