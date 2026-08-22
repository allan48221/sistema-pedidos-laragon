<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nova Loja</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">

                <form action="{{ route('admin.stores.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nome da loja</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            Link personalizado (opcional — gerado automaticamente se vazio)
                        </label>
                        <div class="flex items-center mt-1">
                            <span class="text-gray-500 mr-1">seudominio.com/</span>
                            <input type="text" name="slug" value="{{ old('slug') }}"
                                class="block w-full rounded-md border-gray-300 shadow-sm">
                        </div>
                        @error('slug') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Plano</label>
                        <select name="plan" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            <option value="delivery" {{ old('plan') == 'delivery' ? 'selected' : '' }}>Delivery</option>
                            <option value="qrcode" {{ old('plan') == 'qrcode' ? 'selected' : '' }}>QR Code</option>
                            <option value="completo" {{ old('plan') == 'completo' ? 'selected' : '' }}>Completo</option>
                        </select>
                        @error('plan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Telefone</label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div class="flex justify-end space-x-2 pt-4">
                        <a href="{{ route('admin.stores.index') }}"
                           class="px-4 py-2 rounded-lg border text-gray-600">Cancelar</a>
                        <button type="submit"
                            class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                            Salvar
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>