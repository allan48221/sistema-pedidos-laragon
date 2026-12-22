<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Usuário</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">

                <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nome</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">E-mail</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            Nova senha (deixe em branco para manter a atual)
                        </label>
                        <input type="password" name="password"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Função</label>
                                              <select name="role" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            <option value="lojista" {{ $user->role == 'lojista' ? 'selected' : '' }}>Lojista</option>
                            <option value="cozinha" {{ $user->role == 'cozinha' ? 'selected' : '' }}>Cozinha</option>
                            <option value="entregador" {{ $user->role == 'entregador' ? 'selected' : '' }}>Entregador</option>
                            <option value="atendente" {{ $user->role == 'atendente' ? 'selected' : '' }}>Atendente</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Loja</label>
                        <select name="store_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            @foreach ($stores as $id => $name)
                                <option value="{{ $id }}" {{ $user->store_id == $id ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex justify-end space-x-2 pt-4">
                        <a href="{{ route('admin.users.index') }}"
                           class="px-4 py-2 rounded-lg border text-gray-600">Cancelar</a>
                        <button type="submit"
                            class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                            Atualizar
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>