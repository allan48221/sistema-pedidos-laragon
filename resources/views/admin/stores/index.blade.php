<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Lojas</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4 flex justify-end">
                <a href="{{ route('admin.stores.create') }}"
                   class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                    + Nova Loja
                </a>
            </div>

            <div class="bg-white shadow rounded-lg overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Nome</th>
                            <th class="px-4 py-3">Link</th>
                            <th class="px-4 py-3">Plano</th>
                            <th class="px-4 py-3">Usuários</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach ($stores as $store)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $store->name }}</td>
                                <td class="px-4 py-3 text-gray-500">/{{ $store->slug }}</td>
                                <td class="px-4 py-3 capitalize">{{ $store->plan }}</td>
                                <td class="px-4 py-3">{{ $store->users_count }}</td>
                                <td class="px-4 py-3">
                                    <form action="{{ route('admin.stores.toggle', $store) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="px-2 py-1 rounded text-xs font-semibold {{ $store->active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                            {{ $store->active ? 'Ativa' : 'Inativa' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    <form action="{{ route('admin.stores.warning', $store) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" style="color:#b45309">
                                            {{ $store->diasAvisoPagamento() ? 'Cancelar aviso (' . $store->diasAvisoPagamento() . ')' : 'Enviar aviso' }}
                                        </button>
                                    </form>

                                    <a href="{{ route('admin.stores.edit', $store) }}"
                                       class="text-indigo-600 hover:underline">Editar</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $stores->links() }}
            </div>
        </div>
    </div>
</x-app-layout>