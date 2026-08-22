<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Produtos</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
            @endif

            <div class="flex justify-end">
                <a href="{{ route('lojista.products.create') }}"
                   class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                    + Novo Produto
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($products as $product)
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="h-40 bg-gray-100 flex items-center justify-center">
                            @if ($product->image)
                                <img src="{{ Storage::url($product->image) }}" class="h-full w-full object-cover">
                            @else
                                <span class="text-gray-400 text-sm">Sem foto</span>
                            @endif
                        </div>
                        <div class="p-4">
                            <p class="text-xs text-gray-400">{{ $product->category->name }}</p>
                            <h3 class="font-semibold text-gray-800">{{ $product->name }}</h3>
                            <p class="text-indigo-600 font-bold mt-1">R$ {{ number_format($product->price, 2, ',', '.') }}</p>

                            <div class="flex items-center justify-between mt-3">
                                <form action="{{ route('lojista.products.toggle', $product) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="px-2 py-1 rounded text-xs font-semibold {{ $product->available ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $product->available ? 'Disponível' : 'Indisponível' }}
                                    </button>
                                </form>

                                <a href="{{ route('lojista.products.edit', $product) }}"
                                   class="text-indigo-600 hover:underline text-sm">Editar</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div>{{ $products->links() }}</div>
        </div>
    </div>
</x-app-layout>