<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Categorias</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
            @endif

            {{-- Formulário de nova categoria --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="font-semibold text-gray-700 mb-3">Nova categoria</h3>
                <form action="{{ route('lojista.categories.store') }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="text" name="name" placeholder="Ex: Pizzas, Bebidas..."
                        class="flex-1 rounded-md border-gray-300 shadow-sm" required>
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                        Adicionar
                    </button>
                </form>
                @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Lista de categorias --}}
            <div class="bg-white shadow rounded-lg divide-y">
                @forelse ($categories as $category)
                    <div class="p-4 flex items-center justify-between">
                        <form action="{{ route('lojista.categories.update', $category) }}" method="POST"
                              class="flex items-center gap-2 flex-1">
                            @csrf
                            @method('PUT')
                            <input type="text" name="name" value="{{ $category->name }}"
                                class="rounded-md border-gray-300 shadow-sm text-sm w-full max-w-xs">
                            <button type="submit" class="text-indigo-600 text-sm hover:underline">Salvar</button>
                        </form>

                        <div class="flex items-center gap-3 ml-4">
                            <span class="text-xs text-gray-400">{{ $category->products_count }} produto(s)</span>
                            <form action="{{ route('lojista.categories.destroy', $category) }}" method="POST"
                                  onsubmit="return confirm('Excluir esta categoria?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 text-sm hover:underline">Excluir</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="p-4 text-gray-500 text-sm">Nenhuma categoria cadastrada ainda.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>