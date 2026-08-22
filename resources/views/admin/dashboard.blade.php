<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Painel do Administrador
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('admin.stores.index') }}"
                   class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
                    <h3 class="text-lg font-semibold text-gray-800">🏪 Lojas</h3>
                    <p class="text-gray-500 text-sm mt-1">Gerenciar lojas cadastradas no sistema</p>
                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="bg-white p-6 rounded-lg shadow hover:shadow-md transition">
                    <h3 class="text-lg font-semibold text-gray-800">👤 Usuários</h3>
                    <p class="text-gray-500 text-sm mt-1">Gerenciar logins de lojistas, cozinha e entregadores</p>
                </a>
            </div>

        </div>
    </div>
</x-app-layout>