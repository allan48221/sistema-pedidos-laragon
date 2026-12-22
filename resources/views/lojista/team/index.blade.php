<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Minha Equipe</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
            @endif

            <div class="mb-4 flex justify-end">
                <a href="{{ route('lojista.team.create') }}"
                   class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                    + Adicionar membro
                </a>
            </div>

            <div class="bg-white shadow rounded-lg overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Nome</th>
                            <th class="px-4 py-3">E-mail</th>
                            <th class="px-4 py-3">Função</th>
                            <th class="px-4 py-3 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($team as $member)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $member->name }}</td>
                                <td class="px-4 py-3">{{ $member->email }}</td>
                                                             <td class="px-4 py-3">
                                    @php
                                        $roleBadge = match ($member->role) {
                                            'cozinha' => [' Cozinha', 'bg-blue-100 text-blue-700'],
                                            'entregador' => [' Entregador', 'bg-orange-100 text-orange-700'],
                                            'atendente' => [' Atendente', 'bg-purple-100 text-purple-700'],
                                            default => [ucfirst($member->role), 'bg-gray-100 text-gray-700'],
                                        };
                                    @endphp
                                    <span class="text-xs px-2 py-1 rounded font-semibold {{ $roleBadge[1] }}">
                                        {{ $roleBadge[0] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    <a href="{{ route('lojista.team.edit', $member) }}"
                                       class="text-indigo-600 hover:underline">Editar</a>
                                    <form action="{{ route('lojista.team.destroy', $member) }}" method="POST"
                                          class="inline" onsubmit="return confirm('Remover este membro da equipe?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-400">
                                    Nenhum membro na equipe ainda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>