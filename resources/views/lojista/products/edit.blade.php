<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar Produto</h2>
    </x-slot>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

    <div class="py-12" x-data="productImageCropper()">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow rounded-lg p-6">
                <form action="{{ route('lojista.products.update', $product) }}" method="POST"
                      class="space-y-4" @submit="prepareSubmit">
                    @csrf
                    @method('PUT')

                    @if ($product->image)
                        <img src="{{ Storage::url($product->image) }}" class="h-32 rounded-md object-cover">
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Categoria</label>
                        <select name="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            @foreach ($categories as $id => $name)
                                <option value="{{ $id }}" {{ $product->category_id == $id ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nome do produto</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Descrição</label>
                        <textarea name="description" rows="3"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Preço (R$)</label>
                        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Trocar foto</label>
                        <input type="file" accept="image/*" @change="onFileSelected" class="mt-1 block w-full text-sm">

                        <div x-show="imageSrc" x-cloak class="border rounded-lg p-3 bg-gray-50 mt-2">
                            <p class="text-xs text-gray-500 mb-2">Ajuste o enquadramento e o zoom da foto:</p>
                            <div style="max-height: 350px; overflow: hidden;">
                                <img x-ref="cropperImage" :src="imageSrc" style="max-width: 100%; display: block;">
                            </div>
                            <div class="flex justify-center gap-3 mt-3">
                                <button type="button" @click="zoom(0.1)" class="px-3 py-1 border rounded text-sm">➕ Zoom</button>
                                <button type="button" @click="zoom(-0.1)" class="px-3 py-1 border rounded text-sm">➖ Zoom</button>
                                <button type="button" @click="rotate()" class="px-3 py-1 border rounded text-sm">↻ Girar</button>
                            </div>
                        </div>

                        <input type="hidden" name="image_base64" x-ref="imageBase64Input">
                    </div>

                    <div class="flex justify-end space-x-2 pt-4">
                        <a href="{{ route('lojista.products.index') }}" class="px-4 py-2 rounded-lg border text-gray-600">Cancelar</a>
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Atualizar</button>
                    </div>
                </form>

                {{-- Excluir produto: formulário separado, fora do form principal --}}
                <div class="mt-4 pt-4 border-t">
                    <form action="{{ route('lojista.products.destroy', $product) }}" method="POST"
                          onsubmit="return confirm('Excluir este produto?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline text-sm">Excluir produto</button>
                    </form>
                </div>
            </div>

            {{-- Adicionais --}}
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="font-semibold text-gray-700 mb-3">Adicionais</h3>

                <form action="{{ route('lojista.products.addons.store', $product) }}" method="POST" class="flex gap-2 mb-4">
                    @csrf
                    <input type="text" name="name" placeholder="Ex: Queijo extra" class="flex-1 rounded-md border-gray-300 shadow-sm text-sm" required>
                    <input type="number" step="0.01" min="0" name="price" placeholder="Preço" class="w-28 rounded-md border-gray-300 shadow-sm text-sm" required>
                    <button type="submit" class="bg-indigo-600 text-white px-3 py-2 rounded-lg text-sm hover:bg-indigo-700">Adicionar</button>
                </form>

                <div class="divide-y">
                    @forelse ($product->addons as $addon)
                        <div class="py-2 flex items-center justify-between text-sm">
                            <span>{{ $addon->name }} — R$ {{ number_format($addon->price, 2, ',', '.') }}</span>
                            <form action="{{ route('lojista.addons.destroy', $addon) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Excluir</button>
                            </form>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm py-2">Nenhum adicional cadastrado.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    <script>
        function productImageCropper() {
            return {
                imageSrc: null,
                cropper: null,

                onFileSelected(event) {
                    const file = event.target.files[0];
                    if (!file) return;

                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.imageSrc = e.target.result;

                        this.$nextTick(() => {
                            if (this.cropper) this.cropper.destroy();

                            this.cropper = new Cropper(this.$refs.cropperImage, {
                                aspectRatio: 1,
                                viewMode: 1,
                                dragMode: 'move',
                                background: false,
                                autoCropArea: 1,
                            });
                        });
                    };
                    reader.readAsDataURL(file);
                },

                zoom(ratio) {
                    if (this.cropper) this.cropper.zoom(ratio);
                },

                rotate() {
                    if (this.cropper) this.cropper.rotate(90);
                },

                prepareSubmit() {
                    if (this.cropper) {
                        const canvas = this.cropper.getCroppedCanvas({ width: 600, height: 600 });
                        this.$refs.imageBase64Input.value = canvas.toDataURL('image/jpeg', 0.9);
                    }
                },
            };
        }
    </script>
</x-app-layout>