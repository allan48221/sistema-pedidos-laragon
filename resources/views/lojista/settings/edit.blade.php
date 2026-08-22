<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Configurações da loja</h2>
    </x-slot>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

    <div class="py-12" x-data="logoCropper()">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow rounded-lg p-6">
                <form action="{{ route('lojista.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5" @submit="prepareSubmit">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Logo da loja</label>

                        <div class="flex items-center gap-4 mb-3">
                            @if ($store->logo)
                                <img src="{{ Storage::url($store->logo) }}" class="w-20 h-20 rounded-full object-cover border">
                            @else
                                <div class="w-20 h-20 rounded-full bg-indigo-100 flex items-center justify-center text-2xl">
                                    🍽️
                                </div>
                            @endif
                            <span class="text-sm text-gray-500">Logo atual</span>
                        </div>

                        <input type="file" accept="image/*" @change="onFileSelected" class="text-sm mb-3">

                        {{-- Área de recorte, aparece só depois de escolher uma imagem --}}
                        <div x-show="imageSrc" x-cloak class="border rounded-lg p-3 bg-gray-50">
                            <p class="text-xs text-gray-500 mb-2">Ajuste o enquadramento e o zoom da sua logo:</p>
                            <div style="max-height: 350px; overflow: hidden;">
                                <img x-ref="cropperImage" :src="imageSrc" style="max-width: 100%; display: block;">
                            </div>
                            <div class="flex justify-center gap-3 mt-3">
                                <button type="button" @click="zoom(0.1)" class="px-3 py-1 border rounded text-sm">➕ Zoom</button>
                                <button type="button" @click="zoom(-0.1)" class="px-3 py-1 border rounded text-sm">➖ Zoom</button>
                                <button type="button" @click="rotate()" class="px-3 py-1 border rounded text-sm">↻ Girar</button>
                            </div>
                            <p class="text-xs text-gray-400 mt-2 text-center">Arraste a imagem para posicionar dentro do círculo</p>
                        </div>

                        <input type="hidden" name="logo_base64" x-ref="logoBase64Input">

                        <p class="text-xs text-gray-400 mt-1">Essa logo aparece no seu cardápio de delivery e nas páginas de pedido via QR Code.</p>
                        @error('logo_base64') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nome da loja</label>
                        <input type="text" name="name" value="{{ old('name', $store->name) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Telefone / WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone', $store->phone) }}" placeholder="(00) 00000-0000"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                      <div class="pt-4 border-t">
    <div class="flex items-center justify-between mb-4">
        <div>
            <p class="text-sm font-medium text-gray-700">Status da loja</p>
            <p class="text-xs text-gray-400">
                Use isso para fechar a loja imediatamente em emergências (sem mexer nos horários programados).
            </p>
        </div>
    </div>

    <button
    type="submit"
    form="toggleStoreForm"
    class="w-full py-2 rounded-lg font-semibold text-sm
    {{ $store->temporarily_closed ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
    {{ $store->temporarily_closed ? '🔴 Loja fechada — clique para reabrir' : '🟢 Loja aberta — clique para fechar agora' }}
</button>
</div>

<div class="pt-4 border-t">
    <p class="text-sm font-medium text-gray-700 mb-3">Horário de funcionamento</p>

    @php
        $days = [
            'monday' => 'Segunda-feira',
            'tuesday' => 'Terça-feira',
            'wednesday' => 'Quarta-feira',
            'thursday' => 'Quinta-feira',
            'friday' => 'Sexta-feira',
            'saturday' => 'Sábado',
            'sunday' => 'Domingo',
        ];
        $hours = $store->operating_hours ?? [];
    @endphp

    <div class="space-y-2">
        @foreach ($days as $key => $label)
            @php $dayData = $hours[$key] ?? ['open' => '18:00', 'close' => '23:00', 'closed' => true]; @endphp
            <div class="flex items-center gap-3 text-sm">
                <label class="flex items-center gap-2 w-36">
                    <input type="checkbox" name="operating_hours[{{ $key }}][closed]" value="0"
                        {{ !($dayData['closed'] ?? false) ? 'checked' : '' }}
                        onchange="this.form.querySelector('#hidden_{{ $key }}').value = this.checked ? '0' : '1'">
                    <input type="hidden" id="hidden_{{ $key }}" name="operating_hours[{{ $key }}][closed]" value="{{ ($dayData['closed'] ?? false) ? '1' : '0' }}">
                    {{ $label }}
                </label>
                <input type="time" name="operating_hours[{{ $key }}][open]" value="{{ $dayData['open'] ?? '18:00' }}"
                    class="rounded-md border-gray-300 shadow-sm text-sm">
                <span class="text-gray-400">até</span>
                <input type="time" name="operating_hours[{{ $key }}][close]" value="{{ $dayData['close'] ?? '23:00' }}"
                    class="rounded-md border-gray-300 shadow-sm text-sm">
            </div>
        @endforeach
    </div>
    <p class="text-xs text-gray-400 mt-2">Marque o dia para habilitar pedidos nesse horário. Deixe desmarcado para os dias que a loja não funciona.</p>
</div>

                    <div class="pt-2 border-t">
                        <p class="text-sm text-gray-500">
                            <strong>Link do seu cardápio:</strong><br>
                            <span class="text-indigo-600 break-all">{{ url('/' . $store->slug) }}</span>
                        </p>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                            Salvar alterações
                        </button>
                    </div>
                </form>

<form id="toggleStoreForm" action="{{ route('lojista.settings.toggle-closed') }}" method="POST" class="hidden">
    @csrf
    @method('PATCH')
</form>

            </div>

        </div>
    </div>

    <script>
        function logoCropper() {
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
                            if (this.cropper) {
                                this.cropper.destroy();
                            }

                            this.cropper = new Cropper(this.$refs.cropperImage, {
                                aspectRatio: 1, // sempre quadrado, vira círculo visualmente com o CSS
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

                prepareSubmit(event) {
                    if (this.cropper) {
                        const canvas = this.cropper.getCroppedCanvas({
                            width: 400,
                            height: 400,
                        });
                        this.$refs.logoBase64Input.value = canvas.toDataURL('image/png');
                    }
                },
            };
        }
    </script>
</x-app-layout>