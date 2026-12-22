<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Loja</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">

                {{-- Formulário de atualização --}}
                <form action="{{ route('admin.stores.update', $store) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nome da loja</label>
                        <input type="text" name="name" value="{{ old('name', $store->name) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Link personalizado</label>
                        <div class="flex items-center mt-1">
                            <span class="text-gray-500 mr-1">seudominio.com/</span>
                            <input type="text" name="slug" value="{{ old('slug', $store->slug) }}"
                                class="block w-full rounded-md border-gray-300 shadow-sm" required>
                        </div>
                        @error('slug') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Plano</label>
                        <select name="plan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            <option value="delivery" {{ old('plan', $store->plan) == 'delivery' ? 'selected' : '' }}>Delivery</option>
                            <option value="qrcode" {{ old('plan', $store->plan) == 'qrcode' ? 'selected' : '' }}>QR Code</option>
                            <option value="completo" {{ old('plan', $store->plan) == 'completo' ? 'selected' : '' }}>Completo</option>
                        </select>
                        @error('plan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Telefone</label>
                        <input type="text" name="phone" value="{{ old('phone', $store->phone) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('phone') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-between items-center pt-4">
                        {{-- Este botão envia o formulário "delete-form", que está lá embaixo --}}
                        <button type="submit" form="delete-form" class="text-red-600 hover:underline text-sm">
                            Excluir loja
                        </button>

                        <div class="space-x-2">
                            <a href="{{ route('admin.stores.index') }}"
                               class="px-4 py-2 rounded-lg border text-gray-600">Cancelar</a>
                            <button type="submit"
                                class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                                Atualizar
                            </button>
                        </div>
                    </div>
                </form>

                {{-- Formulário de exclusão: precisa ficar FORA do formulário de atualização --}}
                <form id="delete-form" action="{{ route('admin.stores.destroy', $store) }}" method="POST"
                      onsubmit="return confirm('Tem certeza que deseja excluir esta loja?')">
                    @csrf
                    @method('DELETE')
                </form>

            </div>
        </div>
    </div>
</x-app-layout>