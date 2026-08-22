<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Novo Produto</h2>
    </x-slot>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

    <div class="py-12" x-data="productImageCropper()">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6">

                <form action="{{ route('lojista.products.store') }}" method="POST"
                      class="space-y-4" @submit="prepareSubmit">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Categoria</label>
                        <select name="category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            <option value="">Selecione</option>
                            @foreach ($categories as $id => $name)
                                <option value="{{ $id }}" {{ old('category_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nome do produto</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Descrição</label>
                        <textarea name="description" rows="3"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Preço (R$)</label>
                        <input type="number" step="0.01" min="0" name="price" value="{{ old('price') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('price') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Foto</label>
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
                        @error('image_base64') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end space-x-2 pt-4">
                        <a href="{{ route('lojista.products.index') }}"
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