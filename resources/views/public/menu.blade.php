<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $store->name }} — Cardápio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Evita o zoom automático do iOS/Android ao focar em campos de formulário */
        @media (max-width: 768px) {
            input, select, textarea {
                font-size: 16px !important;
            }
        }
    </style>

    @php
        // Cor escolhida pelo lojista (Cor 1 da aparência). Se não for válida, usa o roxo padrão.
        $brand = ltrim($store->bg_color_1 ?? '', '#');
        if (strlen($brand) === 3) {
            $brand = $brand[0].$brand[0].$brand[1].$brand[1].$brand[2].$brand[2];
        }
        if (!preg_match('/^[0-9a-fA-F]{6}$/', $brand)) {
            $brand = '4f46e5';
        }
        $brand = '#' . $brand;

        // Texto branco ou escuro, conforme a cor for escura ou clara
        $r = hexdec(substr($brand, 1, 2));
        $g = hexdec(substr($brand, 3, 2));
        $b = hexdec(substr($brand, 5, 2));
        $onBrand = ((0.299 * $r + 0.587 * $g + 0.114 * $b) / 255) > 0.65 ? '#111827' : '#ffffff';
    @endphp

    <style>
        :root {
            --brand: {{ $brand }};
            --on-brand: {{ $onBrand }};
            --brand-dark: color-mix(in srgb, var(--brand) 80%, black);
            --brand-light: color-mix(in srgb, var(--brand) 60%, white);
            --brand-100: color-mix(in srgb, var(--brand) 18%, white);
            --brand-50: color-mix(in srgb, var(--brand) 8%, white);
        }

        .bg-indigo-600 { background-color: var(--brand) !important; color: var(--on-brand) !important; }
        .hover\:bg-indigo-700:hover { background-color: var(--brand-dark) !important; }

        .bg-indigo-400 { background-color: var(--brand-light) !important; }
        .bg-indigo-100 { background-color: var(--brand-100) !important; }
        .bg-indigo-50 { background-color: var(--brand-50) !important; }
        .hover\:bg-indigo-100:hover { background-color: var(--brand-100) !important; }
        .hover\:bg-indigo-50:hover { background-color: var(--brand-50) !important; }

        .text-indigo-500, .text-indigo-600 { color: var(--brand) !important; }
        .text-indigo-700, .hover\:text-indigo-700:hover { color: var(--brand-dark) !important; }

        .border-indigo-600, .border-indigo-500 { border-color: var(--brand) !important; }
        .border-indigo-100 { border-color: var(--brand-100) !important; }
        .focus\:border-indigo-500:focus { border-color: var(--brand) !important; }
        .focus\:ring-indigo-500:focus { --tw-ring-color: var(--brand) !important; }

        .file\:bg-indigo-50::file-selector-button { background-color: var(--brand-50) !important; }
        .file\:text-indigo-700::file-selector-button { color: var(--brand-dark) !important; }

        [style*="background:#4f46e5"] { background: var(--brand) !important; color: var(--on-brand) !important; }
        [style*="color:#4f46e5"] { color: var(--brand) !important; }

        /* Modal do carrinho: ocupa só a área visível acima do teclado (celular) */
        @media (max-width: 639px) {
            .checkout-overlay {
                top: 0;
                height: var(--vv-height, 100dvh);
                transform: translateY(var(--vv-top, 0px));
                transition: none;
                will-change: transform, height;
            }
            #checkout-form { min-height: 0; overscroll-behavior: contain; }
        }
        @media (min-width: 640px) {
            .checkout-overlay { bottom: 0; }
        }

        .chama-gps { animation: pulsar 1.4s ease-in-out infinite; }
.seta-gps { animation: quicar 1s ease-in-out infinite; }
@keyframes pulsar { 50% { transform: scale(1.04); } }
@keyframes quicar { 50% { transform: translateY(4px); } }
    </style>
</head>
<body class="min-h-screen" style="{{ $store->background_css }} background-repeat: no-repeat; background-size: 100% 100%;">

    <div x-data="cart()"
         @open-product.window="openProduct($event.detail)"
         @open-order-history.window="orderHistoryOpen = true; orderHistory = window.getOrderHistory('{{ $store->slug }}')"
        x-init="@if ($errors->any()) cartOpen = true; checkoutStep = {{ $errors->has('delivery_latitude') ? 3 : 1 }}; maxStepReached = 4; @endif">

               {{-- Cabeçalho da loja --}}
    <header class="bg-white shadow-sm">
    @if ($store->cover_url)
        <div class="h-36 sm:h-52 w-full relative overflow-hidden" style="background:#e5e7eb;">
            <img src="{{ $store->cover_url }}" alt="" class="absolute inset-0 w-full h-full object-cover">
        </div>
    @endif

    <div class="max-w-3xl mx-auto px-4 relative flex items-start gap-3 {{ $store->cover_url ? 'pb-3 -mt-10' : 'pt-4 pb-3' }}">
        @if ($store->logo)
            <img src="{{ Storage::url($store->logo) }}" alt=""
                 class="w-20 h-20 rounded-full object-cover ring-4 ring-white bg-white shadow flex-shrink-0">
        @else
            <div class="w-20 h-20 rounded-full bg-indigo-100 ring-4 ring-white shadow flex items-center justify-center text-3xl flex-shrink-0">🍽️</div>
        @endif

       <div class="flex-1 min-w-0" style="padding-top: {{ $store->cover_url ? '54px' : '12px' }};">
            <h1 class="text-lg font-bold text-gray-800 leading-tight break-words">{{ $store->name }}</h1>

          <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:6px;margin-top:10px;">
    <p class="text-gray-500 whitespace-nowrap" style="font-size:13px;">{{ $store->phone }}</p>

    <button type="button" @click="$dispatch('open-order-history')"
        style="display:inline-flex;align-items:center;gap:5px;margin-left:auto;font-size:12px;padding:7px 11px;border-radius:999px;box-shadow:0 3px 8px rgba(0,0,0,.2);white-space:nowrap;"
        class="bg-indigo-600 font-bold">
        <svg style="width:14px;height:14px" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M7 3h10a2 2 0 012 2v16l-3-2-2 2-2-2-2 2-2-2-3 2V5a2 2 0 012-2zm2 5h6" />
        </svg>
        Meus pedidos
    </button>
</div>
        </div>
    </div>
</header>
@unless ($store->isOpenNow())
    <div class="bg-red-50 border-b border-red-200 text-red-700 text-sm text-center py-2 px-4 flex items-center justify-center gap-2">
        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
        </svg>
        Estamos fechados no momento. Você pode ver o cardápio, mas não é possível fazer pedidos agora.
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
            <h2 class="inline-block bg-white text-black text-base font-bold px-4 py-1.5 rounded-full shadow mb-3">{{ $category->name }}</h2>
                    <div class="space-y-3">
                        @foreach ($category->products as $product)
                            <div class="bg-white rounded-lg shadow p-4 flex gap-4 items-center">
                               <div class="flex-1 flex gap-4 items-center" style="cursor:pointer;min-width:0"
     @click="$dispatch('view-product', {
              id: {{ $product->id }},
         addons: {{ $product->addons->map(fn($a) => ['id' => $a->id, 'name' => $a->name, 'price' => (float) $a->price])->toJson() }},
         name: @js($product->name),
         description: @js($product->description),
         price: {{ $product->price }},
         image: @js($product->image ? Storage::url($product->image) : null)
     })">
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
                <p class="bg-white/90 text-gray-600 text-center py-4 rounded-lg">Nenhum produto disponível no momento.</p>
            @endforelse
        </main>

        {{-- Botão flutuante do carrinho --}}
        <div x-show="cartCount() > 0" x-cloak
             class="fixed bottom-0 left-0 right-0 p-4 bg-white border-t shadow-lg">
            <div class="max-w-3xl mx-auto">
                <button @click="cartOpen = true"
                   class="w-full bg-indigo-600 text-white py-2 rounded-lg font-semibold flex justify-between px-3 text-sm">
                    <span x-text="cartCount() + ' item(ns) no carrinho'"></span>
                    <span x-text="'R$ ' + cartTotal().toFixed(2).replace('.', ',')"></span>
                </button>
            </div>
        </div>

        {{-- Modal: erro de validação (complemento obrigatório) --}}
        <div x-show="complementError" x-cloak
             class="fixed inset-0 bg-black/50 flex items-center justify-center z-[60] p-4"
             @click.self="closeComplementError()">
            <div class="bg-white rounded-2xl w-full max-w-sm p-5 text-center relative">
                <button type="button" @click="closeComplementError()"
                    class="absolute top-2.5 right-2.5 text-gray-400 hover:text-gray-600 text-xl leading-none w-8 h-8 flex items-center justify-center rounded-full hover:bg-gray-100">
                    ✕
                </button>

                <div class="w-12 h-12 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-2.5">
                    <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>

                <h3 class="text-base font-bold text-gray-800 mb-1">Complemento obrigatório</h3>
                <p class="text-xs text-gray-500 mb-3.5">
                    Por favor, preencha o campo de complemento antes de continuar. Isso ajuda o entregador a encontrar seu endereço mais rápido.
                </p>

                <button type="button" @click="closeComplementError()"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg font-semibold text-sm transition">
                    Entendi, vou preencher
                </button>
            </div>
        </div>

{{-- Tela do produto (foto grande e descrição) --}}
<div x-data="{ aberto: false }"
     @view-product.window="selectedProduct = $event.detail; selectedAddons = []; itemNotes = ''; quantity = 1; aberto = true"
     @keydown.escape.window="aberto = false">
    <template x-if="aberto && selectedProduct">
        <div style="position:fixed;inset:0;z-index:70;background:rgba(0,0,0,.55);display:flex;justify-content:center" @click.self="aberto = false">
            <div style="position:relative;width:100%;max-width:480px;height:100%;display:flex;flex-direction:column;background:#fff">
                <button type="button" @click="aberto = false" aria-label="Fechar"
                    style="position:absolute;top:14px;left:14px;z-index:2;width:42px;height:42px;border-radius:50%;background:#fff;box-shadow:0 4px 14px rgba(0,0,0,.25);font-size:20px;color:#1f2937">✕</button>

                <div style="flex:1;overflow-y:auto">
                    <template x-if="selectedProduct.image">
                        <img :src="selectedProduct.image" :alt="selectedProduct.name" style="display:block;width:100%;height:40vh;object-fit:cover">
                    </template>
                    <template x-if="!selectedProduct.image">
                        <div style="height:25vh;display:flex;align-items:center;justify-content:center;background:#f3f4f6;color:#9ca3af">
    <svg style="width:64px;height:64px" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21" />
    </svg>
</div>
                    </template>

                    <div style="padding:20px 20px 28px">
                        <h2 x-text="selectedProduct.name" style="font-size:24px;font-weight:800;color:#111827;line-height:1.25"></h2>
                        <p x-show="selectedProduct.description" x-text="selectedProduct.description" style="margin-top:10px;font-size:16px;line-height:1.6;color:#4b5563;white-space:pre-line"></p>
                        <p x-text="'R$ ' + Number(selectedProduct.price).toFixed(2).replace('.', ',')" style="margin-top:14px;font-size:22px;font-weight:800;color:#4f46e5"></p>

                        <template x-if="selectedProduct.addons.length > 0">
                            <div style="margin-top:22px">
                                <p style="font-size:16px;font-weight:800;color:#111827;margin-bottom:8px">Adicionais</p>
                                <template x-for="addon in selectedProduct.addons" :key="addon.id">
                                   <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:14px 0;border-bottom:1px solid #e5e7eb">
    <span>
        <span x-text="addon.name" style="display:block;font-size:15px;color:#1f2937"></span>
        <span x-text="'+ R$ ' + addon.price.toFixed(2).replace('.', ',')" style="display:block;font-size:13px;color:#6b7280"></span>
    </span>
    <div style="display:flex;align-items:center;gap:12px;flex:none">
        <button type="button" @click="selectedAddons.includes(addon.id) && selectedAddons.splice(selectedAddons.indexOf(addon.id), 1)"
            style="width:34px;height:34px;border-radius:50%;border:1px solid #d1d5db;font-size:20px;line-height:1">−</button>
        <span x-text="selectedAddons.filter(id => id === addon.id).length" style="min-width:16px;text-align:center;font-weight:800"></span>
        <button type="button" @click="selectedAddons.push(addon.id)"
            style="width:34px;height:34px;border-radius:50%;background:#4f46e5;color:#fff;font-size:20px;line-height:1">+</button>
    </div>
</div>
                                </template>
                            </div>
                        </template>

                        <p style="font-size:16px;font-weight:800;color:#111827;margin:22px 0 8px">Observação (opcional)</p>
                        <textarea x-model="itemNotes" rows="2" placeholder="Ex: sem cebola"
                            style="width:100%;border:1px solid #d1d5db;border-radius:12px;padding:12px;font-size:16px"></textarea>
                    </div>
                </div>

                @if ($store->isOpenNow())
                    <div style="display:flex;align-items:center;gap:14px;padding:12px 16px;border-top:1px solid #e5e7eb">
                        <div style="display:flex;align-items:center;gap:14px">
                            <button type="button" @click="quantity > 1 && quantity--" style="width:38px;height:38px;border-radius:50%;border:1px solid #d1d5db;font-size:20px">−</button>
                            <span x-text="quantity" style="font-size:17px;font-weight:800"></span>
                            <button type="button" @click="quantity++" style="width:38px;height:38px;border-radius:50%;border:1px solid #d1d5db;font-size:20px">+</button>
                        </div>
                        <button type="button" @click="addToCart(); aberto = false"
                            style="flex:1;display:flex;justify-content:space-between;gap:8px;padding:14px 18px;border-radius:14px;background:#4f46e5;color:#fff;font-size:15px;font-weight:800">
                            <span>Adicionar</span>
                         <span x-text="'R$ ' + ((selectedProduct.price + selectedAddons.reduce((s, id) => s + (selectedProduct.addons.find(a => a.id === id)?.price ?? 0), 0)) * quantity).toFixed(2).replace('.', ',')"></span>
                        </button>
                    </div>
                @else
                    <div style="padding:14px;text-align:center;background:#fef2f2;color:#b91c1c;font-weight:600">Loja fechada no momento</div>
                @endif
            </div>
        </div>
    </template>
</div>
        
        {{-- Modal: adicionar produto --}}
        <div x-show="productModal" x-cloak
             class="fixed inset-0 bg-black/50 flex items-end sm:items-center justify-center z-50"
             @click.self="productModal = false">
            <div class="bg-white rounded-t-2xl sm:rounded-2xl w-full sm:max-w-md p-5 max-h-[90vh] overflow-y-auto">
                <template x-if="selectedProduct">
                    <div>
                        <h3 class="text-base font-bold text-gray-800" x-text="selectedProduct.name"></h3>
                        <p class="text-indigo-600 font-semibold mt-0.5 text-sm"
                           x-text="'R$ ' + selectedProduct.price.toFixed(2).replace('.', ',')"></p>

                        <template x-if="selectedProduct.addons.length > 0">
                            <div class="mt-3 space-y-1.5">
                                <p class="text-xs font-semibold text-gray-700">Adicionais</p>
                                <template x-for="addon in selectedProduct.addons" :key="addon.id">
                                   <div class="flex items-center justify-between border rounded-lg p-2">
    <span class="text-xs">
        <span x-text="addon.name"></span> —
        <span x-text="'R$ ' + addon.price.toFixed(2).replace('.', ',')"></span>
    </span>
    <div class="flex items-center gap-2.5">
        <button type="button" @click="selectedAddons.includes(addon.id) && selectedAddons.splice(selectedAddons.indexOf(addon.id), 1)"
            class="w-7 h-7 rounded-full border flex items-center justify-center">−</button>
        <span x-text="selectedAddons.filter(id => id === addon.id).length" class="font-semibold text-sm"></span>
        <button type="button" @click="selectedAddons.push(addon.id)"
            class="w-7 h-7 rounded-full border flex items-center justify-center">+</button>
    </div>
</div>
                                </template>
                            </div>
                        </template>

                        <div class="mt-3">
                            <label class="text-xs font-semibold text-gray-700">Observação (opcional)</label>
                            <textarea x-model="itemNotes" rows="2"
                                class="mt-1 w-full rounded-md border-gray-300 shadow-sm text-sm"
                                placeholder="Ex: sem cebola"></textarea>
                        </div>

                        <div class="flex items-center justify-between mt-3">
                            <div class="flex items-center gap-2.5">
                                <button @click="quantity > 1 && quantity--"
                                    class="w-7 h-7 rounded-full border flex items-center justify-center">−</button>
                                <span x-text="quantity" class="font-semibold text-sm"></span>
                                <button @click="quantity++"
                                    class="w-7 h-7 rounded-full border flex items-center justify-center">+</button>
                            </div>

                            <button @click="addToCart()"
                                class="bg-indigo-600 text-white px-5 py-2 rounded-lg font-semibold text-sm">
                                Adicionar
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- Modal: carrinho + checkout em 3 etapas --}}
      <div x-show="cartOpen" x-cloak
     x-effect="document.body.style.overflow = cartOpen ? 'hidden' : ''"
     class="checkout-overlay fixed inset-x-0 top-0 bg-white sm:bg-black/50 flex items-end sm:items-center justify-center z-50"
     @click.self="cartOpen = false">
    <div class="bg-white sm:rounded-3xl w-full sm:max-w-md h-full sm:h-auto sm:max-h-[92vh] flex flex-col overflow-hidden sm:shadow-2xl">

                {{-- Resumo compacto do carrinho --}}
                <div class="checkout-summary px-4 pt-4 pb-2.5 border-b">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-base font-bold text-gray-800">Seu pedido</h3>
                        <button @click="cartOpen = false" class="text-gray-400 hover:text-gray-600 text-lg leading-none">✕</button>
                    </div>
                  <div x-show="currentStepKey() !== 'endereco'" class="space-y-1.5 max-h-20 overflow-y-auto pr-1">
                        <template x-for="(item, index) in items" :key="index">
                            <div class="flex justify-between items-start text-xs">
                                <div>
                                    <p class="font-medium text-gray-700" x-text="item.quantity + 'x ' + item.name"></p>
                                    <template x-if="item.addonNames.length > 0">
                                        <p class="text-[11px] text-gray-400" x-text="item.addonNames.join(', ')"></p>
                                    </template>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="text-gray-600" x-text="'R$ ' + item.itemTotal.toFixed(2).replace('.', ',')"></span>
                                    <button type="button" @click="removeItem(index)" class="text-red-400 text-xs">✕</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

               {{-- Barra de progresso (dinâmica) --}}
<div class="px-4 pt-3">
    <div class="flex items-center gap-2">
        <template x-for="n in totalSteps()" :key="n">
            <div class="flex items-center gap-2 flex-1">
                <button type="button" @click="goToStep(n)" :disabled="n > maxStepReached"
                    class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] font-bold shrink-0 transition"
                    :class="checkoutStep === n ? 'bg-indigo-600 text-white' : (n < checkoutStep ? 'bg-indigo-100 text-indigo-600' : 'bg-gray-100 text-gray-400')"
                    x-text="n < checkoutStep ? '✓' : n">
                </button>
                <div class="h-1 flex-1 rounded-full" x-show="n < totalSteps()"
                    :class="n < checkoutStep ? 'bg-indigo-400' : 'bg-gray-100'"></div>
            </div>
        </template>
    </div>
    <div class="flex justify-between mt-1 text-[10px] font-semibold px-0.5">
        <template x-for="(key, i) in steps()" :key="key">
            <span :class="checkoutStep === i + 1 ? 'text-indigo-600' : 'text-gray-400'" x-text="stepLabels[key]"></span>
        </template>
    </div>
</div>

                {{-- Formulário --}}
                <form id="checkout-form" :action="checkoutUrl" method="POST" enctype="multipart/form-data" @submit="prepareSubmit" class="flex-1 overflow-y-auto px-4 py-3">
                    @csrf
                    <input type="hidden" name="submission_token" value="{{ \Illuminate\Support\Str::uuid() }}">
                    <input type="hidden" name="items" :value="JSON.stringify(itemsForSubmit())">
                    <input type="hidden" name="order_type" :value="orderType">
                    <input type="hidden" name="delivery_latitude" :value="orderType === 'delivery' ? deliveryLat : ''">
                    <input type="hidden" name="delivery_longitude" :value="orderType === 'delivery' ? deliveryLng : ''">

                    @if ($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 p-2.5 rounded-lg mb-3 text-xs">
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Etapa 1: Dados --}}
                    <div x-show="currentStepKey() === 'dados'" class="space-y-2.5">
                        <div>
                            <label class="text-xs font-semibold text-gray-700 flex items-center gap-1.5">
    <svg class="w-4 h-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
    </svg>
    Nome
</label>
                            <input type="text" name="customer_name" x-model="customerName" required
                                placeholder="Como podemos te chamar?"
                                class="mt-1 w-full rounded-lg border-gray-200 shadow-sm text-sm py-2 px-3 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                           <label class="text-xs font-semibold text-gray-700 flex items-center gap-1.5">
    <svg class="w-4 h-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
    </svg>
    WhatsApp
</label>
                            <input type="text" name="customer_whatsapp" x-model="customerWhatsapp" required placeholder="(00) 00000-0000"
                                class="mt-1 w-full rounded-lg border-gray-200 shadow-sm text-sm py-2 px-3 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>


                     {{-- Etapa: Como receber --}}
<div x-show="currentStepKey() === 'tipo'" class="space-y-3">
    <p class="text-sm font-bold text-gray-800">Como você quer receber seu pedido?</p>

    <div class="grid grid-cols-2 gap-2">
        <button type="button" @click="setOrderType('delivery')"
            class="flex flex-col items-center justify-center gap-1 py-4 rounded-lg border-2 text-xs font-semibold transition"
            :class="orderType === 'delivery' ? 'border-indigo-600 bg-indigo-50 text-indigo-700' : 'border-gray-100 text-gray-600 hover:border-gray-200'">
           <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
    <circle cx="5.5" cy="17" r="2.5" />
    <circle cx="18.5" cy="17" r="2.5" />
    <path stroke-linecap="round" stroke-linejoin="round" d="M8 17h4.5l2-5H9l-2.5 3.5M14.5 12l1.5-5h2.5M16 12l2.5 3" />
</svg>
            <span>Entrega</span>
        </button>

        <button type="button" @click="setOrderType('pickup')"
            class="flex flex-col items-center justify-center gap-1 py-4 rounded-lg border-2 text-xs font-semibold transition"
            :class="orderType === 'pickup' ? 'border-indigo-600 bg-indigo-50 text-indigo-700' : 'border-gray-100 text-gray-600 hover:border-gray-200'">
            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
</svg>
            <span>Retirar na loja</span>
        </button>
    </div>

       <template x-if="orderType === 'pickup'">
        <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-3 text-[11px] text-indigo-700 space-y-1">
            <p>Você busca o pedido na loja, sem taxa de entrega.</p>
            <template x-if="pickupLabel()">
                <p class="font-semibold flex items-center gap-1.5">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Previsão para ficar pronto: <span x-text="pickupLabel()"></span>
                </p>
            </template>
        </div>
    </template>
</div>



                                {{-- Etapa: Endereço (só aparece na entrega) --}}
<template x-if="orderType === 'delivery'">
<div x-show="currentStepKey() === 'endereco'" class="space-y-2.5">
   <div>
    
    <button type="button" @click="useMyLocation()" :disabled="locatingGPS"
        :class="{ 'chama-gps': !deliveryLat && !locatingGPS }"
        class="w-full flex flex-col items-center justify-center bg-indigo-600 text-white py-3 rounded-xl font-bold text-sm disabled:opacity-50">
        <span x-show="!locatingGPS"> Usar minha localização</span>
        <span x-show="!locatingGPS" class="text-[11px] font-normal">Preenche o endereço, depois confira o número</span>
        <span x-show="locatingGPS">Localizando...</span>
    </button>
</div>
    <template x-if="gpsError">
        <p class="text-[11px] text-red-500 text-center" x-text="gpsError"></p>
    </template>

    <div class="flex items-center gap-2 text-[11px] text-gray-400">
        <div class="flex-1 h-px bg-gray-100"></div>
        ou busque
        <div class="flex-1 h-px bg-gray-100"></div>
    </div>

    <div class="relative">
        <label class="text-xs font-semibold text-gray-700">Endereço</label>
       <div class="mt-1" style="position:relative">
    <input type="text" name="address" x-ref="addressInput" x-model="addressQuery" @input="searchAddress()" required
        autocomplete="off" placeholder="Digite o nome da rua" style="padding-right:40px"
        class="w-full rounded-lg border-gray-200 shadow-sm text-sm py-2 px-3 focus:border-indigo-500 focus:ring-indigo-500">
    <button type="button" x-show="addressQuery" @mousedown.prevent aria-label="Apagar endereço"
        @click="addressQuery = ''; addressNumber = ''; neighborhood = ''; addressBase = ''; searchAddress(); $refs.addressInput.focus()"
        style="position:absolute;right:4px;top:50%;transform:translateY(-50%);width:32px;height:32px;color:#6b7280">✕</button>
</div>

        <div x-show="addressSuggestions.length > 0" x-cloak
             class="absolute z-20 bg-white border border-gray-100 rounded-lg shadow-lg w-full mt-1 max-h-44 overflow-y-auto">
            <template x-for="(sug, i) in addressSuggestions" :key="i">
                <button type="button" @click="selectAddress(sug)"
                    class="flex items-start gap-2 w-full text-left px-3 py-2 text-xs hover:bg-gray-50 border-b last:border-0">
                    <svg class="w-4 h-4 shrink-0 text-gray-400 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                    <span x-text="sug.short_name || sug.display_name"></span>
                </button>
            </template>
        </div>

        <template x-if="deliveryFeeInfo">
            <div class="mt-1.5">
                <template x-if="deliveryFeeInfo.available">
                    <p class="text-[11px] font-semibold flex items-center gap-1 text-green-600">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span x-text="'Taxa de entrega: R$ ' + deliveryFeeInfo.fee.toFixed(2).replace('.', ',')"></span>
                    </p>
                </template>

                <template x-if="!deliveryFeeInfo.available">
                    <p class="text-[11px] font-semibold flex items-center gap-1 text-red-500">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                        </svg>
                        Esse endereço está fora da nossa área de entrega
                    </p>
                </template>

                <template x-if="deliveryFeeInfo.available && deliveryFeeInfo.timeMin">
                    <p class="text-[11px] text-gray-500 mt-0.5 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Previsão de entrega:
                        <span x-text="deliveryFeeInfo.timeMax && deliveryFeeInfo.timeMax !== deliveryFeeInfo.timeMin
                            ? deliveryFeeInfo.timeMin + '–' + deliveryFeeInfo.timeMax + ' min'
                            : deliveryFeeInfo.timeMin + ' min'"></span>
                    </p>
                </template>
            </div>
        </template>
    </div>

    <div>
        <label class="text-xs font-semibold text-gray-700">Complemento <span class="text-red-500">*</span></label>
        <input type="text" name="complement" x-model="complement" x-ref="complementInput" required
            placeholder="Apto, bloco, ponto de referência..."
            class="mt-1 w-full rounded-lg border shadow-sm text-sm py-2 px-3 focus:ring-indigo-500 transition"
            :class="complementError ? 'border-red-400 ring-2 ring-red-200' : 'border-gray-200 focus:border-indigo-500'">
        <p class="text-[10px] text-gray-400 mt-0.5 flex items-center gap-1">
            <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <circle cx="5.5" cy="17" r="2.5" />
                <circle cx="18.5" cy="17" r="2.5" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 17h4.5l2-5H9l-2.5 3.5M14.5 12l1.5-5h2.5M16 12l2.5 3" />
            </svg>
            Obrigatório — ajuda o entregador a te encontrar mais rápido
        </p>
    </div>

    <div>
        <button type="button" @click="addressDetailsOpen = !addressDetailsOpen"
            class="text-[11px] font-semibold text-indigo-600 flex items-center gap-1">
            <span x-text="addressDetailsOpen ? '− Ocultar detalhes' : '+ Confirme número e bairro'"></span>
        </button>

        <div x-show="addressDetailsOpen" x-cloak class="grid grid-cols-2 gap-2 mt-2">
            <div>
                <label class="text-[11px] font-medium text-gray-500">Número</label>
                <input type="text" name="address_number" x-model="addressNumber" x-ref="numberInput" inputmode="numeric" required
    @input="atualizarEndereco($event.target.value)"
    class="mt-0.5 w-full rounded-lg border-gray-200 shadow-sm text-sm py-1.5 px-3">
            </div>
            <div>
                <label class="text-[11px] font-medium text-gray-500">Bairro</label>
                <input type="text" name="neighborhood" x-model="neighborhood" required
                    class="mt-0.5 w-full rounded-lg border-gray-200 shadow-sm text-sm py-1.5 px-3">
            </div>
            <div class="col-span-2">
                <label class="text-[11px] font-medium text-gray-500">CEP (opcional)</label>
                <input type="text" name="postal_code" x-model="postalCode" @blur="buscarCep()"
                    class="mt-0.5 w-full rounded-lg border-gray-200 shadow-sm text-sm py-1.5 px-3"
                    placeholder="00000-000">
            </div>
        </div>

        {{-- Mantém os valores enviados mesmo com os detalhes ocultos --}}
        <template x-if="!addressDetailsOpen">
            <div>
                <input type="hidden" name="address_number" :value="addressNumber">
                <input type="hidden" name="neighborhood" :value="neighborhood">
                <input type="hidden" name="postal_code" :value="postalCode">
            </div>
        </template>
    </div>
</div>
</template>

                    {{-- Etapa 3: Pagamento --}}
                   <div x-show="currentStepKey() === 'pagamento'" class="space-y-2.5">
                        <div>
                            <label class="text-xs font-semibold text-gray-700 mb-1.5 block">Forma de pagamento</label>
                            <div class="grid grid-cols-2 gap-2">
                                <template x-for="method in availableMethods()" :key="method.value">
                                    <button type="button" @click="paymentMethod = method.value"
                                        class="flex flex-col items-center justify-center gap-1 py-3 rounded-lg border-2 text-xs font-semibold transition"
                                        :class="paymentMethod === method.value ? 'border-indigo-600 bg-indigo-50 text-indigo-700' : 'border-gray-100 text-gray-600 hover:border-gray-200'">

                                        <span class="flex items-center justify-center h-6">
                                            <template x-if="method.icon === 'pix'">
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 2.75l9.25 9.25L12 21.25 2.75 12 12 2.75z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 7.75l2.2 2.2a2 2 0 002.6 0l2.2-2.2M8.5 16.25l2.2-2.2a2 2 0 012.6 0l2.2 2.2" />
                                                </svg>
                                            </template>
                                            <template x-if="method.icon === 'cash'">
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                                                </svg>
                                            </template>
                                            <template x-if="method.icon === 'card'">
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                                                </svg>
                                            </template>
                                            <template x-if="method.icon === 'bolt'">
                                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                                                </svg>
                                            </template>
                                        </span>

                                        <span x-text="method.label"></span>
                                    </button>
                                </template>
                            </div>
                            <input type="hidden" name="payment_method" :value="paymentMethod">
                        </div>

                        <template x-if="paymentMethod === 'infinitepay'">
                            <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-3 text-[11px] text-indigo-700">
                                Você será redirecionado para uma página segura para concluir o pagamento via Pix ou cartão. Depois disso, volte para acompanhar seu pedido.
                            </div>
                        </template>

                        <template x-if="paymentMethod === 'dinheiro'">
                            <div>
                                <label class="text-xs font-semibold text-gray-700">Troco para quanto?</label>
                                <input type="number" step="0.01" min="0" name="change_for" x-model="changeFor"
                                    class="mt-1 w-full rounded-lg border-gray-200 shadow-sm text-sm py-2 px-3"
                                    placeholder="Ex: 100,00">
                            </div>
                        </template>

                        <template x-if="paymentMethod === 'pix'">
                            <div class="space-y-2">
                                @if ($store->pix_key)
                                    <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-3">
                                        <p class="text-[11px] font-semibold text-indigo-700 mb-1">Chave Pix da loja</p>
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs text-gray-700 break-all flex-1" id="pix-key-text">{{ $store->pix_key }}</span>
                                            <button type="button" @click="copyPixKey()"
                                                class="shrink-0 bg-indigo-600 text-white text-[11px] font-semibold px-2.5 py-1 rounded-lg inline-flex items-center gap-1">
                                                <span x-show="!pixCopied">Copiar</span>
                                                <span x-show="pixCopied" x-cloak class="inline-flex items-center gap-1">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                                    </svg>
                                                    Copiado
                                                </span>
                                            </button>
                                        </div>
                                        <p class="text-[11px] text-indigo-600 mt-1.5">
                                            Pague o valor total do pedido nessa chave e anexe o comprovante abaixo.
                                        </p>
                                    </div>
                                @else
                                    <div class="bg-amber-50 border border-amber-100 rounded-lg p-3 text-[11px] text-amber-700">
                                        Essa loja ainda não cadastrou uma chave Pix. Combine a forma de pagamento pelo chat após finalizar o pedido.
                                    </div>
                                @endif

                                @if ($store->require_pix_proof)
                                    <div>
                                        <label class="text-xs font-semibold text-gray-700">Comprovante do Pix</label>
                                        <input type="file" name="payment_proof" accept="image/*" @change="onProofSelected($event)" required
                                            class="mt-1 w-full text-xs text-gray-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 file:text-xs file:font-semibold">

                                        <template x-if="proofPreview">
                                            <img :src="proofPreview" class="mt-2 w-24 h-24 object-cover rounded-lg border">
                                        </template>
                                    </div>
                                @endif
                            </div>
                        </template>
                    </div>
                </form>

                <div class="border-t px-4 py-2.5 bg-white">
    <div class="flex justify-between text-xs text-gray-500">
        <span>Subtotal</span>
        <span x-text="'R$ ' + cartTotal().toFixed(2).replace('.', ',')"></span>
    </div>

    <template x-if="orderType === 'delivery' && deliveryFeeInfo && deliveryFeeInfo.available">
        <div class="flex justify-between text-xs text-gray-500">
            <span>Entrega</span>
            <span x-text="'R$ ' + deliveryFeeInfo.fee.toFixed(2).replace('.', ',')"></span>
        </div>
    </template>

    <template x-if="orderType === 'delivery' && deliveryFeeInfo && deliveryFeeInfo.available && deliveryFeeInfo.timeMin">
        <div class="flex justify-between text-[11px] text-gray-500 mb-1">
            <span>Previsão</span>
            <span x-text="deliveryFeeInfo.timeMax && deliveryFeeInfo.timeMax !== deliveryFeeInfo.timeMin
                ? deliveryFeeInfo.timeMin + '–' + deliveryFeeInfo.timeMax + ' min'
                : deliveryFeeInfo.timeMin + ' min'"></span>
        </div>
    </template>

    <template x-if="orderType === 'pickup' && pickupLabel()">
        <div class="flex justify-between text-[11px] text-gray-500 mb-1">
            <span>Pronto em</span>
            <span x-text="pickupLabel()"></span>
        </div>
    </template>

    <div class="flex justify-between font-bold text-gray-800 text-sm mb-2">
        <span>Total</span>
        <span x-text="'R$ ' + (cartTotal() + deliveryFee()).toFixed(2).replace('.', ',')"></span>
    </div>

     <p x-show="abaixoDoMinimo()" x-cloak class="text-[11px] text-red-600 mb-2">
    Para pagar online, o pedido precisa ser de no mínimo R$ 1,00.
</p>

    <div class="flex gap-2">
        <button type="button" x-show="checkoutStep > 1" @click="prevStep()"
            class="px-4 py-2 rounded-lg border border-gray-200 text-gray-600 font-semibold text-xs">
            Voltar
        </button>

        <button type="button" x-show="!isLastStep()" @click="nextStep()"
            :disabled="!canProceed()"
            class="flex-1 bg-indigo-600 text-white py-2 rounded-lg font-semibold text-xs disabled:opacity-40 disabled:cursor-not-allowed">
            Próximo
        </button>

        <button type="submit" form="checkout-form" x-show="isLastStep()"
            :disabled="!canSubmit() || submitting"
            class="flex-1 bg-indigo-600 text-white py-2 rounded-lg font-semibold text-xs disabled:opacity-40 disabled:cursor-not-allowed">
            <span x-show="!submitting">Confirmar pedido</span>
            <span x-show="submitting">Enviando...</span>
        </button>
    </div>
</div>

            </div>
        </div>
            {{-- Modal: histórico de pedidos --}}
<div x-show="orderHistoryOpen" x-cloak
     class="fixed inset-0 bg-black/50 flex items-end sm:items-center justify-center z-50"
     @click.self="orderHistoryOpen = false">
    <div class="w-full sm:max-w-md flex flex-col" style="background:#f3f4f6;border-radius:24px 24px 0 0;max-height:85vh;overflow:hidden">

        <div class="bg-indigo-600" style="display:flex;justify-content:space-between;align-items:center;padding:18px 20px">
            <div>
                <h3 style="font-size:18px;font-weight:800">Meus pedidos</h3>
                <p style="font-size:12px;opacity:.85" x-text="orderHistory.length + (orderHistory.length === 1 ? ' pedido' : ' pedidos')"></p>
            </div>
            <button type="button" @click="orderHistoryOpen = false" aria-label="Fechar"
                style="width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,.2)">✕</button>
        </div>

        <div style="overflow-y:auto;padding:14px;display:flex;flex-direction:column;gap:12px">
            <template x-for="order in [...orderHistory].sort((a, b) => b.id - a.id)" :key="order.id">
                <a :href="'/pedido/' + order.id + '/acompanhar'"
                   x-data="{ s: '', ag: false }"
                   x-effect="if (orderHistoryOpen) fetch('/pedido/' + order.id + '/situacao', { cache: 'no-store' })
                        .then(r => r.ok ? r.json() : null)
                        .then(d => { if (d) { s = d.status; ag = d.aguardando } })
                        .catch(() => {})"
                   style="display:block;flex:none;background:#fff;border-radius:18px;padding:14px;box-shadow:0 2px 10px rgba(0,0,0,.06)">

                    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px">
                        <div>
                            <p style="font-size:16px;font-weight:800;color:#111827" x-text="'Pedido #' + order.id"></p>
                            <p style="font-size:12px;color:#6b7280" x-text="order.date"></p>
                        </div>
                        <span x-show="s" style="font-size:11px;font-weight:800;padding:5px 10px;border-radius:99px;white-space:nowrap"
                            :style="{
                                background: s === 'cancelado' ? '#fee2e2' : s === 'entregue' ? '#d1fae5' : '#fef3c7',
                                color: s === 'cancelado' ? '#991b1b' : s === 'entregue' ? '#065f46' : '#92400e'
                            }"
                            x-text="(ag && s === 'recebido') ? 'Aguardando pagamento' : ({ recebido: 'Recebido', em_preparo: 'Em preparo', pronto: 'Pronto', saiu_para_entrega: 'Saiu para entrega', entregue: 'Entregue', cancelado: 'Cancelado' }[s] || s)"></span>
                    </div>

                    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px;padding-top:12px;border-top:1px dashed #e5e7eb">
                        <span style="font-size:18px;font-weight:800;color:#111827" x-text="'R$ ' + Number(order.total).toFixed(2).replace('.', ',')"></span>
                        <span class="bg-indigo-600" style="font-size:12px;font-weight:700;padding:8px 14px;border-radius:99px"
                            x-text="['entregue', 'cancelado'].includes(s) ? 'Ver detalhes ›' : 'Acompanhar ›'"></span>
                    </div>
                </a>
            </template>

            <div x-show="orderHistory.length === 0" style="text-align:center;padding:36px 10px;color:#6b7280">
                <p style="font-size:40px">🧾</p>
                <p style="font-weight:800;color:#111827">Nenhum pedido ainda</p>
                <p style="font-size:13px">Seus pedidos vão aparecer aqui.</p>
            </div>
        </div>
    </div>
</div>

        @php
        $storeZonesForJs = $store->deliveryZones->map(fn ($z) => [
            'type' => $z->type,
            'radius_meters' => $z->radius_meters,
            'center_lat' => $z->center_latitude ? (float) $z->center_latitude : null,
            'center_lng' => $z->center_longitude ? (float) $z->center_longitude : null,
            'points' => $z->points ?? [],
            'fee' => (float) $z->fee,
            'estimated_time_min' => $z->estimated_time_min,
            'estimated_time_max' => $z->estimated_time_max,
        ]);

               $paymentMethodsForJs = $store->payment_gateway === 'infinitepay'
    ? [
        ['value' => 'infinitepay', 'label' => '(Pix/Cartão)', 'icon' => 'bolt'],
      ]
    : [
        ['value' => 'pix', 'label' => 'Pix', 'icon' => 'pix'],
        ['value' => 'dinheiro', 'label' => 'Dinheiro', 'icon' => 'cash'],
        ['value' => 'credito', 'label' => 'Crédito', 'icon' => 'card'],
        ['value' => 'debito', 'label' => 'Débito', 'icon' => 'card'],
      ];

// InfinityPay: o dinheiro só entra se o lojista aceitar
if ($store->payment_gateway === 'infinitepay' && $store->accept_cash_on_delivery) {
    $paymentMethodsForJs[] = ['value' => 'dinheiro', 'label' => 'Dinheiro na entrega', 'icon' => 'cash'];
}
    @endphp

    <script>
        function cart() {
            return {
                cartOpen: false,
                productModal: false,
                selectedProduct: null,
                selectedAddons: [],
                itemNotes: '',
                quantity: 1,
                items: [],
                checkoutUrl: '{{ route('public.order.store', $store->slug) }}',
                orderHistoryOpen: false,
                orderHistory: [],

                // Fluxo de checkout em etapas
                checkoutStep: 1,
                maxStepReached: 1,
                submitting: false,

                // Retirada na loja
                orderType: @js(old('order_type', '')),
                pickupTimeMin: @js($store->pickup_time_min),
                pickupTimeMax: @js($store->pickup_time_max),
                stepLabels: { dados: 'Dados', tipo: 'Receber', endereco: 'Endereço', pagamento: 'Pagamento' },

                customerName: @js(old('customer_name', '')),
                customerWhatsapp: @js(old('customer_whatsapp', '')),

                addressQuery: @js(old('address', '')),
                addressSuggestions: [],
                addressSearchTimeout: null,
                addressNumber: @js(old('address_number', '')),
                neighborhood: @js(old('neighborhood', '')),
                postalCode: @js(old('postal_code', '')),
                complement: @js(old('complement', '')),
                addressDetailsOpen: false,
                complementError: false,
                deliveryLat: @js(old('delivery_latitude', '')),
                deliveryLng: @js(old('delivery_longitude', '')),
                deliveryFeeInfo: null,
                locatingGPS: false,
                gpsError: '',

                paymentMethod: @js(old('payment_method', '')),
                changeFor: @js(old('change_for', '')),
                proofPreview: null,
                pixCopied: false,
                pixKey: @js($store->pix_key ?? ''),
                requirePixProof: @js($store->require_pix_proof),
                paymentGateway: @js($store->payment_gateway ?? 'manual'),

                paymentMethods: @js($paymentMethodsForJs),

                storeZones: @json($storeZonesForJs),
                storeLat: {{ $store->latitude ?? 'null' }},
                storeLng: {{ $store->longitude ?? 'null' }},

                openProduct(product) {
                    this.selectedProduct = product;
                    this.selectedAddons = [];
                    this.itemNotes = '';
                    this.quantity = 1;
                    this.productModal = true;
                },

               addToCart() {
    const addons = this.selectedAddons
        .map(id => this.selectedProduct.addons.find(a => a.id === Number(id)))
        .filter(Boolean);
    const addonsTotal = addons.reduce((sum, a) => sum + a.price, 0);
    const itemTotal = (this.selectedProduct.price + addonsTotal) * this.quantity;

    // Junta os repetidos no carrinho: "2x Queijo"
    const contagem = {};
    addons.forEach(a => contagem[a.name] = (contagem[a.name] || 0) + 1);

    this.items.push({
        productId: this.selectedProduct.id,
        name: this.selectedProduct.name,
        quantity: this.quantity,
        notes: this.itemNotes,
        addonIds: addons.map(a => a.id),
        addonNames: Object.entries(contagem).map(([nome, qtd]) => qtd > 1 ? qtd + 'x ' + nome : nome),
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
                // Navegação entre etapas
                goToStep(n) {
                    if (n <= this.maxStepReached) this.checkoutStep = n;
                },

                // ===== Etapas dinâmicas (entrega x retirada) =====

steps() {
    return this.orderType === 'delivery'
        ? ['dados', 'tipo', 'endereco', 'pagamento']
        : ['dados', 'tipo', 'pagamento'];
},

totalSteps() {
    return this.steps().length;
},

currentStepKey() {
    return this.steps()[this.checkoutStep - 1];
},

isLastStep() {
    return this.checkoutStep === this.totalSteps();
},

setOrderType(type) {
    this.orderType = type;
   // se só existe uma forma de pagamento, já vem marcada
this.paymentMethod = this.paymentMethods.length === 1 ? this.paymentMethods[0].value : '';
    // os números das etapas mudam entre entrega e retirada
    this.maxStepReached = this.checkoutStep;
},

pickupLabel() {
    if (!this.pickupTimeMin) return '';
    return this.pickupTimeMax && this.pickupTimeMax !== this.pickupTimeMin
        ? this.pickupTimeMin + '–' + this.pickupTimeMax + ' min'
        : this.pickupTimeMin + ' min';
},

deliveryFee() {
    return this.orderType === 'delivery' && this.deliveryFeeInfo && this.deliveryFeeInfo.available
        ? this.deliveryFeeInfo.fee
        : 0;
},

availableMethods() {
    return this.paymentMethods.map(m =>
        (m.value === 'dinheiro' && this.paymentGateway === 'infinitepay')
            ? { ...m, label: this.orderType === 'pickup' ? 'Dinheiro na retirada' : 'Dinheiro na entrega' }
            : m
    );
},

canProceed() {
    switch (this.currentStepKey()) {
        case 'dados':    return this.canProceedStep1();
        case 'tipo':     return this.orderType !== '';
        case 'endereco': return this.canProceedStep2();
        default:         return true;
    }
},

nextStep() {
    if (!this.canProceed()) return;

    // fecha o teclado na hora, para a tela não ficar "parada" e descer depois
    if (document.activeElement && document.activeElement !== document.body) {
        document.activeElement.blur();
    }

    if (this.currentStepKey() === 'endereco' && this.complement.trim().length === 0) {
        this.complementError = true;
        return;
    }

    this.checkoutStep++;
    this.maxStepReached = Math.max(this.maxStepReached, this.checkoutStep);
},

    abaixoDoMinimo() {
    return this.paymentMethod === 'infinitepay'
        && Math.round((this.cartTotal() + this.deliveryFee()) * 100) < 100;
},

canSubmit() {
    if (this.orderType === '') return false;
    if (this.orderType === 'delivery' && this.complement.trim().length === 0) return false;
    if (this.paymentMethod === '') return false;
    if (this.paymentMethod === 'pix' && this.requirePixProof && !this.proofPreview) return false;
    if (this.abaixoDoMinimo()) return false;
    return true;
},

                closeComplementError() {
                    this.complementError = false;

                    this.$nextTick(() => {
                        if (this.$refs.complementInput) {
                            this.$refs.complementInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            this.$refs.complementInput.focus();
                        }
                    });
                },

                prevStep() {
                    if (document.activeElement && document.activeElement !== document.body) {
                        document.activeElement.blur();
                    }
                    if (this.checkoutStep > 1) this.checkoutStep--;
                },

                canProceedStep1() {
                    return this.customerName.trim().length > 0 && this.customerWhatsapp.trim().length > 0;
                },

                canProceedStep2() {
                    return !!this.deliveryLat && this.addressNumber.trim().length > 0 && this.neighborhood.trim().length > 0;
                },

                onProofSelected(event) {
                    const file = event.target.files[0];
                    if (!file) {
                        this.proofPreview = null;
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = (e) => { this.proofPreview = e.target.result; };
                    reader.readAsDataURL(file);
                },

                copyPixKey() {
                    navigator.clipboard.writeText(this.pixKey).then(() => {
                        this.pixCopied = true;
                        setTimeout(() => { this.pixCopied = false; }, 2000);
                    });
                },

                // Endereço: busca com autocomplete
           addressBase: '',

// endereço sem o número: "Rua X, 10 - Bairro" vira "Rua X - Bairro"
semNumero(texto) {
    return texto.replace(/,\s*\d{0,5}(?=\s*(-|$))/, '').replace(/\s+/g, ' ').trim();
},

// mudou o número embaixo: atualiza o endereço em cima
atualizarEndereco(numero) {
    const base = this.semNumero(this.addressQuery);
    if (!base) return;
    const [rua, ...resto] = base.split(' - ');
    this.addressQuery = [numero ? rua + ', ' + numero : rua, ...resto].join(' - ');
},

searchAddress() {
    clearTimeout(this.addressSearchTimeout);
    this.addressController?.abort();

    // mudou só o número em cima: atualiza embaixo e não busca de novo
    if (this.addressBase && this.semNumero(this.addressQuery) === this.addressBase) {
        this.addressNumber = this.addressQuery.match(/,\s*(\d{1,5})(?=\s*(-|$))/)?.[1] || '';
        this.addressSuggestions = [];
        return;
    }

    this.addressSearchTimeout = setTimeout(() => {
        this.addressBase = '';
        this.deliveryFeeInfo = null;
        this.deliveryLat = '';
        this.deliveryLng = '';

        const q = this.addressQuery.trim();

        if (q.length < 3) {
            this.addressSuggestions = [];
            return;
        }

        this.addressController = new AbortController();
        const params = new URLSearchParams({ q, lat: this.storeLat ?? '', lon: this.storeLng ?? '' });

        fetch('/geocode/autocomplete?' + params, { signal: this.addressController.signal })
            .then(res => res.ok ? res.json() : [])
            .then(data => { this.addressSuggestions = data; })
            .catch(() => {});
    }, 500);
},

                selectAddress(suggestion) {
                    this.addressSuggestions = [];
                    this.applyAddressResult(suggestion);
                },

                // Endereço: botão de GPS (geolocalização do navegador + reverse geocode)
                useMyLocation() {
                    if (!navigator.geolocation) {
                        this.gpsError = 'Seu navegador não suporta localização automática.';
                        return;
                    }

                    this.locatingGPS = true;
                    this.gpsError = '';

                    navigator.geolocation.getCurrentPosition(
                        (pos) => {
                            fetch(`/geocode/reverse?lat=${pos.coords.latitude}&lon=${pos.coords.longitude}`)
                                .then(res => res.json())
                                .then(data => {
                                    this.applyAddressResult(data);
                                    this.locatingGPS = false;
                                })
                                .catch(() => {
                                    this.gpsError = 'Não consegui identificar seu endereço. Tente buscar manualmente.';
                                    this.locatingGPS = false;
                                });
                        },
                        () => {
                            this.gpsError = 'Não consegui acessar sua localização. Permita o acesso ou digite o endereço.';
                            this.locatingGPS = false;
                        }
                    );
                },

                // Usado tanto pela busca quanto pelo GPS: preenche endereço + número + bairro automaticamente
                applyAddressResult(result) {
    this.addressQuery = result.short_name || result.display_name;
    this.deliveryLat = result.lat;
    this.deliveryLng = result.lon;

    const addr = result.address || {};
    this.addressNumber = addr.house_number || '';
    this.neighborhood = addr.suburb || addr.neighbourhood || addr.city_district || '';
    this.postalCode = addr.postcode || '';
    this.addressBase = this.semNumero(this.addressQuery);
    this.atualizarEndereco(this.addressNumber);

    // abre os detalhes para o cliente conferir
    this.addressDetailsOpen = true;

    this.calculateFee();

      // mostra o formulário do começo, sem abrir o teclado
this.$nextTick(() => {
    document.activeElement?.blur();
    const form = document.getElementById('checkout-form');
    if (form) form.scrollTop = 0;
});
},

                calculateFee() {
                    if (!this.storeLat || !this.deliveryLat) return;

                    const point = [parseFloat(this.deliveryLat), parseFloat(this.deliveryLng)];

                    // Zonas círculo: calcula distância até o centro da zona e compara com o raio
                    const matchingCircles = this.storeZones
                        .filter(z => z.type === 'circle' && z.center_lat !== null && z.center_lng !== null)
                        .map(z => ({
                            zone: z,
                            distance: this.haversineDistance(z.center_lat, z.center_lng, point[0], point[1]),
                        }))
                        .filter(({ zone, distance }) => zone.radius_meters >= distance)
                        .sort((a, b) => a.zone.radius_meters - b.zone.radius_meters)
                        .map(({ zone }) => zone);

                    // Zonas polígono: verifica se o ponto está dentro da área desenhada
                    const matchingPolygons = this.storeZones
                        .filter(z => z.type === 'polygon' && Array.isArray(z.points) && z.points.length >= 3)
                        .filter(z => this.pointInPolygon(point, z.points));

                    // Entre todas as zonas que bateram (círculo ou polígono), usa a primeira —
                    // círculos já vêm ordenados do mais específico (menor raio) pro maior
                    const matching = [...matchingCircles, ...matchingPolygons][0];

                    this.deliveryFeeInfo = matching
                        ? {
                            available: true,
                            fee: matching.fee,
                            timeMin: matching.estimated_time_min,
                            timeMax: matching.estimated_time_max,
                          }
                        : { available: false, fee: 0 };
                },

                // Distância em metros entre dois pontos (fórmula de Haversine)
                haversineDistance(lat1, lng1, lat2, lng2) {
                    const R = 6371000;
                    const dLat = (lat2 - lat1) * Math.PI / 180;
                    const dLng = (lng2 - lng1) * Math.PI / 180;
                    const a = Math.sin(dLat / 2) ** 2
                        + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLng / 2) ** 2;
                    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                },

                // Algoritmo "ray casting": verifica se um ponto está dentro de um polígono
                pointInPolygon(point, polygon) {
                    const [lat, lng] = point;
                    let inside = false;

                    for (let i = 0, j = polygon.length - 1; i < polygon.length; j = i++) {
                        const [latI, lngI] = polygon[i];
                        const [latJ, lngJ] = polygon[j];

                        const intersects = ((latI > lat) !== (latJ > lat))
                            && (lng < (lngJ - lngI) * (lat - latI) / (latJ - latI) + lngI);

                        if (intersects) inside = !inside;
                    }

                    return inside;
                },

                buscarCep() {
                    const cep = this.postalCode.replace(/\D/g, '');
                    if (cep.length !== 8) return;

                    fetch(`https://viacep.com.br/ws/${cep}/json/`)
                        .then(res => res.json())
                        .then(data => {
                            if (data.erro) return;
                            if (!this.addressQuery) this.addressQuery = data.logradouro;
                            if (!this.neighborhood) this.neighborhood = data.bairro;
                        })
                        .catch(() => {});
                },

                prepareSubmit(event) {
                    if (this.submitting) {
                        event.preventDefault();
                        return;
                    }
                    this.submitting = true;
                },
            };
        }
    </script>

    <script>
        // Ajusta o modal à área visível acima do teclado (iOS/Android)
        (function () {
            const vv = window.visualViewport;
            const root = document.documentElement;
            let raf = null;

            // Atualiza no máximo 1x por quadro, para o modal não tremer
            const ajustar = () => {
                raf = null;
                if (!vv) return;
                root.style.setProperty('--vv-height', Math.round(vv.height) + 'px');
                root.style.setProperty('--vv-top', Math.round(vv.offsetTop) + 'px');
            };
            const agendar = () => { if (!raf) raf = requestAnimationFrame(ajustar); };

            if (vv) {
                vv.addEventListener('resize', agendar);
                vv.addEventListener('scroll', agendar);
                ajustar();
            }

            // "Teclado aberto" = campo de texto do carrinho com foco.
            // É mais estável do que medir a altura da tela (que oscila durante a animação).
            let fimFoco = null;
            const ehCampo = (el) => el
                && /^(INPUT|TEXTAREA)$/.test(el.tagName)
                && !['checkbox', 'radio', 'button', 'submit', 'file'].includes(el.type);

            document.addEventListener('focusin', (e) => {
                if (!ehCampo(e.target) || !e.target.closest('.checkout-overlay')) return;
                clearTimeout(fimFoco);
                root.classList.add('kb-open');
            });

            document.addEventListener('focusout', () => {
                clearTimeout(fimFoco);
                // pequeno atraso: ao pular de um campo para outro, não "pisca"
                fimFoco = setTimeout(() => root.classList.remove('kb-open'), 150);
            });
        })();
    </script>



<script>
    (function () {
        function mostrarCampo() {
            const campo = document.activeElement;
            const form = document.getElementById('checkout-form');
            if (!form || !campo || !form.contains(campo)) return;
            if (!campo.matches('input, textarea')) return;

            // deixa o campo perto do topo da área visível
            form.scrollTop += campo.getBoundingClientRect().top
                            - form.getBoundingClientRect().top - 40;
        }

        // espera o teclado terminar de subir
        document.addEventListener('focusin', () => setTimeout(mostrarCampo, 350));
    })();
</script>



<div id="aviso-pedido" style="display:none;position:fixed;left:12px;right:12px;bottom:80px;z-index:40;max-width:420px;margin:0 auto;background:#fff;border-radius:16px;box-shadow:0 8px 30px rgba(0,0,0,.25);padding:14px">
    <button type="button" id="aviso-fechar" aria-label="Fechar" style="position:absolute;top:6px;right:10px;color:#6b7280">✕</button>
    <p style="font-weight:800;font-size:14px;color:#111827">Você tem um pedido</p>
    <p id="aviso-status" style="font-size:13px;color:#4b5563;margin:2px 0 10px"></p>
    <a id="aviso-link" class="bg-indigo-600 chama-gps" style="display:block;text-align:center;border-radius:10px;padding:9px;font-weight:700;font-size:13px">Acompanhar pedido</a>
</div>

<script>
window.addEventListener('load', () => {
    const textos = {
        recebido: 'Recebido pela loja',
        em_preparo: 'Em preparo',
        pronto: 'Pronto',
        saiu_para_entrega: 'Saiu para entrega',
    };
    const aviso = document.getElementById('aviso-pedido');
    let fechado = null;

    async function verificar() {
        const pedidos = window.getOrderHistory?.(@js($store->slug)) || [];
        const recentes = [...pedidos].sort((a, b) => b.id - a.id).slice(0, 3);

        for (const pedido of recentes) {
            const r = await fetch(`/pedido/${pedido.id}/situacao`, { cache: 'no-store' }).catch(() => null);
            if (!r || !r.ok) continue;

            const dados = await r.json();
            if (!textos[dados.status] || pedido.id === fechado) continue;

            document.getElementById('aviso-status').textContent =
                `Pedido #${pedido.id}: ${dados.aguardando ? 'Aguardando pagamento' : textos[dados.status]}`;
            document.getElementById('aviso-link').href = `/pedido/${pedido.id}/acompanhar`;
            document.getElementById('aviso-fechar').onclick = () => { fechado = pedido.id; aviso.style.display = 'none'; };
            aviso.style.display = 'block';
            return;
        }
        aviso.style.display = 'none';
    }

    verificar();
    setInterval(verificar, 30000);
});
</script>


</body>
</html>