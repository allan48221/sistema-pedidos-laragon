<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $store->name }} — Cardápio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">

    <div x-data="cart()" @open-product.window="openProduct($event.detail)" x-init="@if ($errors->any()) cartOpen = true @endif">

        {{-- Cabeçalho da loja --}}
        <header class="bg-white shadow-sm">
            <div class="max-w-3xl mx-auto px-4 py-6 flex items-center gap-4">
                @if ($store->logo)
                    <img src="{{ Storage::url($store->logo) }}" class="w-16 h-16 rounded-full object-cover">
                @else
                    <div class="w-16 h-16 rounded-full bg-indigo-100 flex items-center justify-center text-2xl">
                        🍽️
                    </div>
                @endif
                <div>
                    <h1 class="text-xl font-bold text-gray-800">{{ $store->name }}</h1>
                    @if ($store->phone)
                        <p class="text-sm text-gray-500">{{ $store->phone }}</p>
                    @endif
                </div>
            </div>
       </header>

@unless ($store->isOpenNow())
    <div class="bg-red-50 border-b border-red-200 text-red-700 text-sm text-center py-2 px-4">
        🔴 Estamos fechados no momento. Você pode ver o cardápio, mas não é possível fazer pedidos agora.
    </div>
@endunless

@if ($categories->isNotEmpty())
    <nav class="bg-white border-b sticky top-0 z-10 shadow-sm">
        <div class="max-w-3xl mx-auto px-4 overflow-x-auto">
            <div class="flex gap-2 py-3 whitespace-nowrap">
                @foreach ($categories as $category)
                    <a href="#categoria-{{ $category->id }}"
                       onclick="event.preventDefault(); document.getElementById('categoria-{{ $category->id }}').scrollIntoView({ behavior: 'smooth', block: 'start' });"
                       class="bg-gray-100 hover:bg-indigo-100 hover:text-indigo-700 text-gray-700 text-sm font-medium px-4 py-1.5 rounded-full transition">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>
        </div>
    </nav>
@endif

{{-- Cardápio --}}
<main class="max-w-3xl mx-auto px-4 py-6 pb-32 space-y-8">
    @forelse ($categories as $category)
        <section id="categoria-{{ $category->id }}" style="scroll-margin-top: 70px;">
            <h2 class="text-lg font-bold text-gray-800 mb-3">{{ $category->name }}</h2>
                    <div class="space-y-3">
                        @foreach ($category->products as $product)
                            <div class="bg-white rounded-lg shadow p-4 flex gap-4 items-center">
                                @if ($product->image)
                                    <img src="{{ Storage::url($product->image) }}"
                                         class="w-20 h-20 rounded-md object-cover flex-shrink-0">
                                @else
                                    <div class="w-20 h-20 rounded-md bg-gray-100 flex-shrink-0"></div>
                                @endif

                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-800">{{ $product->name }}</h3>
                                    @if ($product->description)
                                        <p class="text-xs text-gray-500 mt-1">{{ $product->description }}</p>
                                    @endif
                                    <p class="text-indigo-600 font-bold mt-1">
                                        R$ {{ number_format($product->price, 2, ',', '.') }}
                                    </p>
                                </div>

                           @if ($store->isOpenNow())
    <button
        @click="$dispatch('open-product', {
            id: {{ $product->id }},
            name: @js($product->name),
            price: {{ $product->price }},
            image: @js($product->image ? Storage::url($product->image) : null),
            addons: {{ $product->addons->map(fn($a) => ['id' => $a->id, 'name' => $a->name, 'price' => (float) $a->price])->toJson() }}
        })"
        class="bg-indigo-600 text-white w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0">
        +
    </button>
@else
    <div class="bg-gray-300 text-white w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0">
        +
    </div>
@endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @empty
                <p class="text-gray-500 text-center py-10">Nenhum produto disponível no momento.</p>
            @endforelse
        </main>

        {{-- Botão flutuante do carrinho --}}
        <div x-show="cartCount() > 0" x-cloak
             class="fixed bottom-0 left-0 right-0 p-4 bg-white border-t shadow-lg">
            <div class="max-w-3xl mx-auto">
                <button @click="cartOpen = true"
                    class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold flex justify-between px-4">
                    <span x-text="cartCount() + ' item(ns) no carrinho'"></span>
                    <span x-text="'R$ ' + cartTotal().toFixed(2).replace('.', ',')"></span>
                </button>
            </div>
        </div>

        {{-- Modal: adicionar produto --}}
        <div x-show="productModal" x-cloak
             class="fixed inset-0 bg-black/50 flex items-end sm:items-center justify-center z-50"
             @click.self="productModal = false">
            <div class="bg-white rounded-t-2xl sm:rounded-2xl w-full sm:max-w-md p-6 max-h-[90vh] overflow-y-auto">
                <template x-if="selectedProduct">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800" x-text="selectedProduct.name"></h3>
                        <p class="text-indigo-600 font-semibold mt-1"
                           x-text="'R$ ' + selectedProduct.price.toFixed(2).replace('.', ',')"></p>

                        <template x-if="selectedProduct.addons.length > 0">
                            <div class="mt-4 space-y-2">
                                <p class="text-sm font-semibold text-gray-700">Adicionais</p>
                                <template x-for="addon in selectedProduct.addons" :key="addon.id">
                                    <label class="flex items-center justify-between border rounded-lg p-2 cursor-pointer">
                                        <span class="text-sm">
                                            <span x-text="addon.name"></span> —
                                            <span x-text="'R$ ' + addon.price.toFixed(2).replace('.', ',')"></span>
                                        </span>
                                        <input type="checkbox" :value="addon.id" x-model="selectedAddons">
                                    </label>
                                </template>
                            </div>
                        </template>

                        <div class="mt-4">
                            <label class="text-sm font-semibold text-gray-700">Observação (opcional)</label>
                            <textarea x-model="itemNotes" rows="2"
                                class="mt-1 w-full rounded-md border-gray-300 shadow-sm text-sm"
                                placeholder="Ex: sem cebola"></textarea>
                        </div>

                        <div class="flex items-center justify-between mt-4">
                            <div class="flex items-center gap-3">
                                <button @click="quantity > 1 && quantity--"
                                    class="w-8 h-8 rounded-full border flex items-center justify-center">−</button>
                                <span x-text="quantity" class="font-semibold"></span>
                                <button @click="quantity++"
                                    class="w-8 h-8 rounded-full border flex items-center justify-center">+</button>
                            </div>

                            <button @click="addToCart()"
                                class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-semibold">
                                Adicionar
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- Modal: carrinho + checkout --}}
        <div x-show="cartOpen" x-cloak
             class="fixed inset-0 bg-black/50 flex items-end sm:items-center justify-center z-50"
             @click.self="cartOpen = false">
            <div class="bg-white rounded-t-2xl sm:rounded-2xl w-full sm:max-w-md p-6 max-h-[90vh] overflow-y-auto">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Seu pedido</h3>

                <div class="space-y-3 mb-4">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="flex justify-between items-start border-b pb-2">
                            <div>
                                <p class="font-semibold text-sm" x-text="item.quantity + 'x ' + item.name"></p>
                                <template x-if="item.addonNames.length > 0">
                                    <p class="text-xs text-gray-500" x-text="item.addonNames.join(', ')"></p>
                                </template>
                                <template x-if="item.notes">
                                    <p class="text-xs text-gray-400 italic" x-text="item.notes"></p>
                                </template>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold"
                                   x-text="'R$ ' + item.itemTotal.toFixed(2).replace('.', ',')"></p>
                                <button @click="removeItem(index)" class="text-red-500 text-xs">Remover</button>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="flex justify-between font-bold text-gray-800 mb-4">
                    <span>Total</span>
                    <span x-text="'R$ ' + cartTotal().toFixed(2).replace('.', ',')"></span>
                </div>

                <form :action="checkoutUrl" method="POST" @submit="prepareSubmit">
    @csrf
    <input type="hidden" name="items" :value="JSON.stringify(itemsForSubmit())">

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-3 text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
                    <div class="space-y-3">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Nome</label>
                            <input type="text" name="customer_name" required
                                class="mt-1 w-full rounded-md border-gray-300 shadow-sm text-sm">
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">WhatsApp</label>
                            <input type="text" name="customer_whatsapp" required placeholder="(00) 00000-0000"
                                class="mt-1 w-full rounded-md border-gray-300 shadow-sm text-sm">
                        </div>

                        <div class="grid grid-cols-3 gap-2">
                            <div class="col-span-2">
                                <label class="text-sm font-medium text-gray-700">Endereço</label>
                                <input type="text" name="address" required
                                    class="mt-1 w-full rounded-md border-gray-300 shadow-sm text-sm">
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-700">Número</label>
                                <input type="text" name="address_number" required
                                    class="mt-1 w-full rounded-md border-gray-300 shadow-sm text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">Bairro</label>
                            <input type="text" name="neighborhood" required
                                class="mt-1 w-full rounded-md border-gray-300 shadow-sm text-sm">
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">Complemento (opcional)</label>
                            <input type="text" name="complement"
                                class="mt-1 w-full rounded-md border-gray-300 shadow-sm text-sm">
                        </div>

                        <div>
                            <label class="text-sm font-medium text-gray-700">Forma de pagamento</label>
                            <select name="payment_method" x-model="paymentMethod" required
                                class="mt-1 w-full rounded-md border-gray-300 shadow-sm text-sm">
                                <option value="">Selecione</option>
                                <option value="pix">Pix</option>
                                <option value="dinheiro">Dinheiro</option>
                                <option value="credito">Cartão de Crédito</option>
                                <option value="debito">Cartão de Débito</option>
                            </select>
                        </div>

                        <template x-if="paymentMethod === 'dinheiro'">
                            <div>
                                <label class="text-sm font-medium text-gray-700">Troco para quanto?</label>
                                <input type="number" step="0.01" min="0" name="change_for"
                                    class="mt-1 w-full rounded-md border-gray-300 shadow-sm text-sm"
                                    placeholder="Ex: 100.00">
                            </div>
                        </template>
                    </div>

                    <button type="submit"
                        class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold mt-5">
                        Confirmar pedido
                    </button>
                </form>
            </div>
        </div>

    </div>

    <script>
        function cart() {
            return {
                cartOpen: false,
                productModal: false,
                selectedProduct: null,
                selectedAddons: [],
                itemNotes: '',
                quantity: 1,
                paymentMethod: '',
                items: [],
                checkoutUrl: '{{ route('public.order.store', $store->slug) }}',

                openProduct(product) {
                    this.selectedProduct = product;
                    this.selectedAddons = [];
                    this.itemNotes = '';
                    this.quantity = 1;
                    this.productModal = true;
                },

                addToCart() {
                    const addons = this.selectedProduct.addons.filter(a => this.selectedAddons.includes(a.id));
                    const addonsTotal = addons.reduce((sum, a) => sum + a.price, 0);
                    const itemTotal = (this.selectedProduct.price + addonsTotal) * this.quantity;

                    this.items.push({
                        productId: this.selectedProduct.id,
                        name: this.selectedProduct.name,
                        quantity: this.quantity,
                        notes: this.itemNotes,
                        addonIds: [...this.selectedAddons],
                        addonNames: addons.map(a => a.name),
                        itemTotal: itemTotal,
                    });

                    this.productModal = false;
                },

                removeItem(index) {
                    this.items.splice(index, 1);
                },

                cartCount() {
                    return this.items.reduce((sum, i) => sum + i.quantity, 0);
                },

                cartTotal() {
                    return this.items.reduce((sum, i) => sum + i.itemTotal, 0);
                },

                itemsForSubmit() {
                    return this.items.map(i => ({
                        product_id: i.productId,
                        quantity: i.quantity,
                        notes: i.notes,
                        addon_ids: i.addonIds,
                    }));
                },

                prepareSubmit() {
                    // o input hidden "items" já é preenchido via :value antes do submit
                },
            };
        }
    </script>

</body>
</html>