<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Cozinha — {{ auth()->user()->store->name }}</title>

    <script>
      window.APP_CONFIG = {
        reverbKey: @json(config('reverb.apps.apps.0.key')),
        reverbHost: @json(config('reverb_public.host')),
        reverbPort: {{ (int) config('reverb_public.port') }},
        reverbScheme: @json(config('reverb_public.scheme')),
      };
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="bg-gray-100 min-h-screen"
      x-data="kitchen()"
      x-init="init()">

<header class="bg-gradient-to-r from-gray-900 to-gray-800 text-white px-5 py-4 flex justify-between items-center flex-wrap gap-4 shadow-lg">

    <div class="flex items-center gap-4 flex-wrap">

        <div class="flex items-center gap-3">
            @if (auth()->user()->store->logo)
                <img src="{{ Storage::url(auth()->user()->store->logo) }}"
                     class="w-10 h-10 rounded-full object-cover border-2 border-gray-600">
            @else
                <div class="w-10 h-10 rounded-full bg-gray-700 flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21" />
                    </svg>
                </div>
            @endif

            <div>
                <h1 class="text-lg font-bold leading-tight">
                    Cozinha — {{ auth()->user()->store->name }}
                </h1>
                <p class="text-xs text-gray-400" x-text="clockTime"></p>
            </div>
        </div>

        <div class="flex items-center gap-2">

            <span class="flex items-center gap-2 text-xs font-bold px-3 py-1.5 rounded-full bg-orange-500/20 text-orange-300 border border-orange-500/30">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.125-.504 1.125-1.125V14.25m-17.25 0h17.25m-17.25 0V9m17.25 5.25V9M3.75 9l1.5-4.5h13.5L20.25 9M3.75 9h16.5" />
                </svg>
                <span x-text="deliveryCount()"></span> delivery
            </span>

            <span class="flex items-center gap-2 text-xs font-bold px-3 py-1.5 rounded-full bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
                <span x-text="localCount()"></span> local
            </span>
            
  <span class="flex items-center gap-2 text-xs font-bold px-3 py-1.5 rounded-full bg-teal-500/20 text-teal-300 border border-teal-500/30">
    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
    </svg>
    <span x-text="pickupCount()"></span> retirada
</span>
            <template x-if="stalledCount() > 0">
                <span class="flex items-center gap-2 text-xs font-bold px-3 py-1.5 rounded-full bg-red-500/20 text-red-300 border border-red-500/30 animate-pulse">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                    <span x-text="stalledCount()"></span> atrasado(s)
                </span>
            </template>

            <span class="flex items-center gap-1.5 text-xs font-semibold px-2.5 py-1 rounded-full"
                  :class="connectionStatus === 'connected' ? 'text-green-400' : 'text-yellow-400'">
                <span class="w-1.5 h-1.5 rounded-full"
                      :class="connectionStatus === 'connected' ? 'bg-green-400' : 'bg-yellow-400 animate-pulse'"></span>
                <span x-text="connectionStatus === 'connected' ? 'Conectado' : 'Conectando...'"></span>
            </span>

        </div>

    </div>

    <div class="flex items-center gap-3">

                <template x-if="!selectMode">
            <button @click="toggleSelectMode()"
    class="flex items-center gap-1.5 text-xs font-semibold text-gray-300 hover:text-white bg-white/5 hover:bg-white/10 px-3 py-2 rounded-lg transition">
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    Selecionar
</button>
        </template>

        <template x-if="selectMode">
            <div class="flex items-center gap-2">
                <button @click="selectAll()"
                    class="text-xs font-semibold text-gray-300 hover:text-white bg-white/5 hover:bg-white/10 px-3 py-2 rounded-lg transition"
                    x-text="selected.length === orders.length ? 'Limpar seleção' : 'Selecionar todos'"></button>

                <button @click="openDeleteModal()" :disabled="selected.length === 0"
    class="flex items-center gap-1.5 text-xs font-bold text-white bg-red-600 hover:bg-red-700 px-3 py-2 rounded-lg transition disabled:opacity-40">
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
    </svg>
    <span x-text="'Excluir (' + selected.length + ')'"></span>
</button>

                <button @click="toggleSelectMode()"
                    class="text-xs font-semibold text-gray-300 hover:text-white bg-white/5 hover:bg-white/10 px-3 py-2 rounded-lg transition">
                    Cancelar
                </button>
            </div>
        </template>

        <button
            @click="testReceipt()"
            class="flex items-center gap-1.5 text-xs font-semibold text-gray-300 hover:text-white bg-white/5 hover:bg-white/10 px-3 py-2 rounded-lg transition"
        >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
            </svg>
            Testar recibo
        </button>

        <div class="w-px h-6 bg-gray-700"></div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button class="flex items-center gap-1.5 text-xs font-semibold text-gray-300 hover:text-white bg-white/5 hover:bg-red-500/20 hover:text-red-300 px-3 py-2 rounded-lg transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                </svg>
                Sair
            </button>
        </form>

    </div>

</header>


<div class="p-4">

    <div
        class="grid gap-4"
        style="grid-template-columns: repeat(auto-fill, minmax(300px, 340px));"
    >

        <template x-for="order in orders" :key="order.id">

            <div
                class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 border-l-4"
                :class="{
                    'border-l-yellow-400': order.status === 'recebido',
                    'border-l-blue-500': order.status === 'em_preparo',
                    'border-l-green-500': order.status === 'pronto',
                    'ring-2 ring-red-500 animate-pulse': isStalled(order),
                    'ring-2 ring-red-400': selectMode && selected.includes(order.id),
                }"
            >

                <div class="flex justify-between items-start mb-2">

                                       <div class="flex items-center gap-2">
                        <template x-if="selectMode">
                            <input type="checkbox" class="w-5 h-5 rounded border-gray-300 text-red-600"
                                   :checked="selected.includes(order.id)" @change="toggleSelect(order.id)">
                        </template>
                        <h2 class="text-lg font-bold">
                            Pedido #<span x-text="order.id"></span>
                        </h2>
                    </div>

                    <div class="flex flex-col items-end gap-1">

                       <span
    class="inline-flex items-center gap-1 text-xs font-bold px-2 py-1 rounded"
    :class="{
        'bg-orange-100 text-orange-700': order.type === 'delivery',
        'bg-teal-100 text-teal-700': order.type === 'pickup',
        'bg-indigo-100 text-indigo-700': order.type === 'local',
    }"
>
    <template x-if="order.type === 'delivery'">
        <span class="inline-flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <circle cx="5.5" cy="17" r="2.5" />
                <circle cx="18.5" cy="17" r="2.5" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 17h4.5l2-5H9l-2.5 3.5M14.5 12l1.5-5h2.5M16 12l2.5 3" />
            </svg>
            DELIVERY
        </span>
    </template>

    <template x-if="order.type === 'pickup'">
        <span class="inline-flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
            </svg>
            RETIRADA
        </span>
    </template>

    <template x-if="order.type === 'local'">
        <span class="inline-flex items-center gap-1">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0110.5 18.375m11.25-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h17.25" />
            </svg>
            <span x-text="localLabel(order)"></span>
        </span>
    </template>
</span>

                        <template x-if="elapsedMinutes(order) !== null">
    <span
        class="inline-flex items-center gap-1 text-xs font-semibold"
        :class="isStalled(order) ? 'text-red-600' : 'text-gray-400'"
    >
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span x-text="elapsedMinutes(order) + ' min'"></span>
    </span>
</template>

                    </div>

                </div>

                <template x-if="order.customer_name">
                    <p class="text-sm text-gray-500 mb-2" x-text="order.customer_name"></p>
                </template>

               <template x-if="order.type === 'pickup'">
    <div class="mb-2 text-xs font-semibold bg-teal-50 text-teal-700 rounded-lg px-2 py-1.5">
        <div class="flex items-center gap-1.5">
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Retirada prevista: <span x-text="pickupEta(order)"></span></span>
        </div>
        <template x-if="order.customer_whatsapp">
            <div class="flex items-center gap-1.5 font-normal text-teal-600 mt-1">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                </svg>
                <span x-text="order.customer_whatsapp"></span>
            </div>
        </template>
    </div>
</template>

                <template x-if="order.waiter_name">
    <p class="text-xs text-indigo-600 font-semibold mb-2 flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
        </svg>
        Atendido por: <span x-text="order.waiter_name"></span>
    </p>
</template>


                <div class="divide-y divide-gray-100 mb-4">

                    <template
                        x-for="(item, i) in order.items"
                        :key="i"
                    >

                        <div class="text-sm py-1.5 first:pt-0 last:pb-0">

                            <p
                                class="font-semibold"
                                x-text="
                                    item.quantity +
                                    'x ' +
                                    item.product_name
                                "
                            ></p>

                            <template x-if="item.addons.length > 0">

                                <p
                                    class="text-xs text-gray-500"
                                    x-text="item.addons.join(', ')"
                                ></p>

                            </template>

                            <template x-if="item.notes">

                                <p
                                    class="text-xs text-red-500 italic"
                                    x-text="item.notes"
                                ></p>

                            </template>

                        </div>

                    </template>

                </div>


                {{-- Comprovante Pix --}}

                <template
                    x-if="
                        order.payment_method === 'pix' &&
                        order.payment_proof_url
                    "
                >

                    <button
                        type="button"
                        @click="openProof(order.payment_proof_url)"
                        class="flex items-center gap-3 border border-gray-100 rounded-lg p-2 hover:bg-gray-50 text-left mb-4 w-full"
                    >

                        <img
                            :src="order.payment_proof_url"
                            class="w-14 h-14 object-cover rounded-md border shrink-0"
                        >

                        <span class="inline-flex items-center gap-1.5 text-xs text-indigo-600 font-semibold">
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13" />
    </svg>
    Ver comprovante do Pix
</span>

                    </button>

                </template>


                {{-- Comprovante InfinityPay --}}
<template
    x-if="
        order.payment_method === 'infinitepay' &&
        order.infinitepay_receipt_url
    "
>
    <a
        :href="order.infinitepay_receipt_url"
        target="_blank"
        class="flex items-center gap-2 border border-gray-100 rounded-lg p-2 hover:bg-gray-50 text-indigo-600 text-xs font-semibold mb-4"
    >
        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
        </svg>
        Ver comprovante do pagamento (InfinityPay)
    </a>
</template>


                <div class="flex flex-col gap-2">

                                        {{-- Delivery / retirada aguardando pagamento --}}

                    <template
                        x-if="
                            order.status === 'recebido' &&
                            needsPayment(order) &&
                            !order.payment_status
                        "
                    >

                        <div class="flex flex-col gap-2">

                            <template x-if="order.payment_method === 'infinitepay'">

                                <p class="flex items-center justify-center gap-1.5 text-xs text-indigo-600 font-semibold bg-indigo-50 rounded-lg p-2 text-center">
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    Aguardando confirmação automática do pagamento (InfinityPay)
</p>

                            </template>


                            <template x-if="order.payment_method !== 'infinitepay'">

                                <div class="flex flex-col gap-2">

                                    <template
                                        x-if="
                                            order.payment_method === 'pix' &&
                                            !order.payment_proof_url
                                        "
                                    >

                                       <p class="flex items-center gap-1.5 text-xs text-amber-600 font-semibold">
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
    </svg>
    Nenhum comprovante anexado pelo cliente
</p>

                                    </template>


                                    <p class="text-xs text-gray-500 font-semibold">
                                        Confirmar pagamento:
                                    </p>


                                    <button
    @click="confirmPayment(order.id, 'confirmado')"
    class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold text-sm flex items-center justify-center gap-2"
>
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    Pagamento confirmado
</button>


                                    <template x-if="acceptCash">

                                        <button
    @click="confirmPayment(order.id, 'pagamento_na_entrega')"
    class="w-full bg-amber-500 text-white py-2 rounded-lg font-semibold text-sm flex items-center justify-center gap-2"
>
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
    </svg>
    <span x-text="order.type === 'pickup'
        ? 'Pagamento será feito na retirada'
        : 'Pagamento será feito na entrega'"></span>
</button>

                                    </template>

                                </div>

                            </template>

                        </div>

                    </template>

                    <template
                        x-if="
                            order.status === 'recebido' &&
                            (
                                order.type === 'local' ||
                                order.payment_status
                            )
                        "
                    >

                        <button
                            @click="updateStatus(order.id, 'em_preparo')"
                            class="w-full bg-blue-500 text-white py-2 rounded-lg font-semibold text-sm"
                        >
                            Aceitar / Preparar
                        </button>

                    </template>


                    {{-- Preparando --}}

                    <template x-if="order.status === 'em_preparo'">

                        <button
                            @click="updateStatus(order.id, 'pronto')"
                            class="w-full bg-green-500 text-white py-2 rounded-lg font-semibold text-sm"
                        >
                            Marcar Pronto
                        </button>

                    </template>


                    {{-- Local pronto --}}

                    <template
                        x-if="
                            order.status === 'pronto' &&
                            order.type === 'local'
                        "
                    >

                        <div class="w-full bg-gray-100 text-gray-500 py-2 rounded-lg font-semibold text-sm text-center flex items-center justify-center gap-2">
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
    </svg>
    Pronto — aguardando retirada na mesa
</div>

                    </template>

                    {{-- Retirada pronta --}}
<template
    x-if="
        order.status === 'pronto' &&
        order.type === 'pickup'
    "
>
    <div class="flex flex-col gap-2">
        <div class="w-full bg-teal-50 text-teal-700 py-2 rounded-lg font-semibold text-sm text-center flex items-center justify-center gap-2">
            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            Pronto — aguardando o cliente retirar
        </div>

        <button
            @click="updateStatus(order.id, 'entregue')"
            class="w-full bg-teal-600 text-white py-2 rounded-lg font-semibold text-sm flex items-center justify-center gap-2"
        >
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
            </svg>
            Entregue ao cliente
        </button>
    </div>
</template>

                    {{-- Delivery pronto --}}

                    <template
                        x-if="
                            order.status === 'pronto' &&
                            order.type === 'delivery'
                        "
                    >

                        <div>

                            <p class="text-xs text-gray-500 mb-1 font-semibold">
                                Escolha o entregador:
                            </p>

                            <div class="grid grid-cols-2 gap-2">

                                <template
                                    x-for="entregador in entregadores"
                                    :key="entregador.id"
                                >

                                    <button
    @click="assignDelivery(order.id, entregador.id)"
    class="bg-indigo-500 text-white py-2 rounded-lg font-semibold text-sm flex items-center justify-center gap-2"
>
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <circle cx="5.5" cy="17" r="2.5" />
        <circle cx="18.5" cy="17" r="2.5" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M8 17h4.5l2-5H9l-2.5 3.5M14.5 12l1.5-5h2.5M16 12l2.5 3" />
    </svg>
    <span x-text="entregador.name"></span>
</button>

                                </template>

                            </div>

                        </div>

                    </template>

<button
    @click="printOrderReceipt(order)"
    class="w-full bg-gray-100 text-gray-700 py-2 rounded-lg font-semibold text-sm hover:bg-gray-200 flex items-center justify-center gap-2"
>
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
    </svg>
    Reimprimir
</button>

                    {{-- Chat --}}

                   <button
    @click="openChat(order.id)"
    class="w-full bg-gray-100 text-gray-700 py-2 rounded-lg font-semibold text-sm hover:bg-gray-200 relative flex items-center justify-center gap-2"
>
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.778-.332 48.294 48.294 0 005.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
    </svg>
    Chat com cliente

    <span
        x-show="unreadChats[order.id]"
        x-cloak
        class="absolute -top-1.5 -right-1.5 w-3.5 h-3.5 bg-red-500 rounded-full border-2 border-white animate-pulse"
    ></span>
</button>


                    {{-- Cancelar --}}

                    <button
    @click="openCancelModal(order.id)"
    class="w-full bg-red-100 text-red-600 py-2 rounded-lg font-semibold text-sm hover:bg-red-200 flex items-center justify-center gap-2"
>
    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
    </svg>
    Cancelar pedido
</button>

                </div>

            </div>

        </template>

    </div>


    <template x-if="orders.length === 0">

        <p class="text-gray-400 text-center py-20 text-lg">
            Nenhum pedido em andamento no momento.
        </p>

    </template>


    {{-- ========================================================= --}}
    {{-- MODAL COMPROVANTE PIX --}}
    {{-- ========================================================= --}}

    <div
        x-show="proofModalOpen"
        x-cloak
        class="fixed inset-0 bg-black/90 flex flex-col z-[100]"
        @click.self="closeProof()"
    >

        <div class="flex justify-between items-center px-4 py-3 bg-black/70 shrink-0">

            <p class="font-semibold text-white text-sm">
                Comprovante do Pix
            </p>

            <div class="flex items-center gap-3">

                <button
                    type="button"
                    @click="zoomOut()"
                    class="text-white text-lg w-8 h-8 flex items-center justify-center bg-white/10 rounded-full hover:bg-white/20"
                >
                    −
                </button>

                <span
                    class="text-white text-xs w-12 text-center"
                    x-text="Math.round(proofZoom * 100) + '%'"
                ></span>

                <button
                    type="button"
                    @click="zoomIn()"
                    class="text-white text-lg w-8 h-8 flex items-center justify-center bg-white/10 rounded-full hover:bg-white/20"
                >
                    +
                </button>

                <button
                    type="button"
                    @click="resetZoom()"
                    class="text-white text-xs px-2 py-1 bg-white/10 rounded hover:bg-white/20"
                >
                    Redefinir
                </button>

                <button
                    type="button"
                    @click="closeProof()"
                    class="text-white text-2xl leading-none w-11 h-11 flex items-center justify-center bg-white/20 rounded-full hover:bg-white/30 ml-1"
                >
                    ✕
                </button>

            </div>

        </div>


        <div
            class="flex-1 overflow-hidden relative select-none flex items-center justify-center"
            :class="
                proofZoom > 1
                    ? 'cursor-grab'
                    : 'cursor-zoom-in'
            "
            @click="proofZoom === 1 && closeProof()"
            @wheel.prevent="onProofWheel($event)"
            @mousedown="startPan($event)"
            @mousemove="doPan($event)"
            @mouseup="endPan()"
            @mouseleave="endPan()"
            @touchstart="startPanTouch($event)"
            @touchmove.prevent="doPanTouch($event)"
            @touchend="endPan()"
            @dblclick="toggleZoom()"
        >

            <img
                :src="proofModalUrl"
                draggable="false"
                class="max-w-[60vw] max-h-[60vh] object-contain pointer-events-none"
                :style="
                    'transform: translate(' +
                    proofPanX +
                    'px, ' +
                    proofPanY +
                    'px) scale(' +
                    proofZoom +
                    '); transition: ' +
                    (
                        proofPanning
                            ? 'none'
                            : 'transform 0.15s ease-out'
                    )
                "
            >

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- MODAL CANCELAMENTO --}}
    {{-- ========================================================= --}}

    <div
        x-show="cancelModalOpen"
        x-cloak
        class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4"
        @click.self="cancelModalOpen = false"
    >

        <div class="bg-white rounded-lg w-full max-w-sm p-6">

            <h3 class="text-lg font-bold text-gray-800 mb-4">
                Cancelar pedido #
                <span x-text="cancelOrderId"></span>
            </h3>


            <div class="space-y-2 mb-4">

                <template
                    x-for="reason in cancelReasons"
                    :key="reason"
                >

                    <button
                        @click="selectedCancelReason = reason"
                        class="w-full text-left px-3 py-2 rounded-lg border text-sm"
                        :class="
                            selectedCancelReason === reason
                                ? 'border-red-500 bg-red-50 text-red-700'
                                : 'border-gray-200 text-gray-700'
                        "
                        x-text="reason"
                    ></button>

                </template>


                <button
    @click="selectedCancelReason = 'custom'"
    class="w-full text-left px-3 py-2 rounded-lg border text-sm flex items-center gap-2"
    :class="
        selectedCancelReason === 'custom'
            ? 'border-red-500 bg-red-50 text-red-700'
            : 'border-gray-200 text-gray-700'
    "
>
    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
    </svg>
    Mensagem personalizada
</button>


                <template x-if="selectedCancelReason === 'custom'">

                    <textarea
                        x-model="customCancelReason"
                        rows="2"
                        placeholder="Digite o motivo..."
                        class="w-full rounded-md border-gray-300 shadow-sm text-sm mt-1"
                    ></textarea>

                </template>

            </div>


            <div class="flex gap-2">

                <button
                    @click="cancelModalOpen = false"
                    class="flex-1 border border-gray-300 text-gray-600 py-2 rounded-lg text-sm"
                >
                    Voltar
                </button>

                <button
                    @click="submitCancel()"
                    :disabled="!canConfirmCancel()"
                    class="flex-1 bg-red-600 text-white py-2 rounded-lg text-sm disabled:opacity-40"
                >
                    Confirmar cancelamento
                </button>

            </div>

        </div>

    </div>

           {{-- ========================================================= --}}
    {{-- MODAL EXCLUSÃO EM MASSA --}}
    {{-- ========================================================= --}}

    <div x-show="deleteModalOpen" x-cloak
         class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4"
         @click.self="deleteModalOpen = false">

        <div class="bg-white rounded-lg w-full max-w-sm p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-1">Excluir pedidos</h3>
            <p class="text-sm text-gray-500 mb-4">
                Você vai excluir <b x-text="selected.length"></b> pedido(s). Essa ação não pode ser desfeita.
                Digite a <b>senha do lojista</b> para confirmar.
            </p>

            <input type="password" x-model="deletePassword" x-ref="deletePasswordInput"
                   autocomplete="new-password" placeholder="Senha do lojista"
                   @keydown.enter="submitDelete()"
                   class="w-full rounded-md border-gray-300 shadow-sm text-sm">

            <p x-show="deleteError" x-text="deleteError" class="text-sm text-red-600 mt-2"></p>

            <div class="flex gap-2 mt-4">
                <button @click="deleteModalOpen = false"
                    class="flex-1 border border-gray-300 text-gray-600 py-2 rounded-lg text-sm">Voltar</button>
                <button @click="submitDelete()" :disabled="!deletePassword || deleting"
                    class="flex-1 bg-red-600 text-white py-2 rounded-lg text-sm font-semibold disabled:opacity-40">
                    <span x-show="!deleting">Excluir</span>
                    <span x-show="deleting">Excluindo...</span>
                </button>
            </div>
        </div>
    </div>


    {{-- ========================================================= --}}
    {{-- MODAL CHAT --}}
    {{-- ========================================================= --}}

    <div
        x-show="chatModalOpen"
        x-cloak
        class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4"
        @click.self="chatModalOpen = false"
    >

        <div
            class="bg-white rounded-lg w-full max-w-sm p-4 flex flex-col"
            style="height: 500px;"
        >

            <h3 class="font-bold text-gray-800 mb-3">
                Chat — Pedido #
                <span x-text="chatOrderId"></span>
            </h3>


            <div
                class="flex-1 border rounded-lg overflow-y-auto p-3 space-y-2 mb-3 bg-gray-50"
                x-ref="chatBox"
            >

                <template
                    x-for="(msg, i) in chatMessages"
                    :key="i"
                >

                    <div
                        :class="
                            msg.sender === 'cozinha'
                                ? 'text-right'
                                : 'text-left'
                        "
                    >

                        <span
                            class="inline-block px-3 py-1 rounded-lg text-sm"
                            :class="
                                msg.sender === 'cozinha'
                                    ? 'bg-indigo-600 text-white'
                                    : 'bg-gray-200 text-gray-800'
                            "
                            x-text="msg.message"
                        ></span>

                        <p
                            class="text-xs text-gray-400 mt-0.5"
                            x-text="msg.time"
                        ></p>

                    </div>

                </template>


                <template x-if="chatMessages.length === 0">

                    <p class="text-gray-400 text-sm text-center py-6">
                        Nenhuma mensagem ainda.
                    </p>

                </template>

            </div>


            <form
                @submit.prevent="sendChat()"
                class="flex gap-2"
            >

                <input
                    type="text"
                    x-model="chatNewMessage"
                    placeholder="Mensagem..."
                    class="flex-1 rounded-md border-gray-300 shadow-sm text-sm"
                >

                <button
                    type="submit"
                    class="bg-indigo-600 text-white px-3 py-2 rounded-lg text-sm"
                >
                    Enviar
                </button>

            </form>


            <button
                @click="chatModalOpen = false"
                class="text-gray-500 text-sm mt-2"
            >
                Fechar
            </button>

        </div>

    </div>

</div>


<script>

function kitchen() {

    return {

        orders: @json($ordersForJs),

        entregadores: @json($entregadores),

        stalledAlertMinutes: @json($store->stalled_alert_minutes),

          acceptCash: @json((bool) $store->accept_cash_on_delivery),

                now: Date.now(),

        clockTime: new Date().toLocaleString('pt-BR', { weekday: 'long', day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit' }),

        connectionStatus: 'connecting',

        printedOrderIds: new Set(),

        proofModalOpen: false,

        proofModalUrl: null,

        proofZoom: 1,

        proofPanX: 0,

        proofPanY: 0,

        proofPanning: false,

        proofPanStart: {
            x: 0,
            y: 0
        },

        proofPanOrigin: {
            x: 0,
            y: 0
        },

        cancelModalOpen: false,

        cancelOrderId: null,

        selectedCancelReason: null,

        customCancelReason: '',

        cancelReasons: [
            'Produto sem estoque',
            'Produto indisponível no momento',
            'Endereço fora da área de entrega',
        ],

        chatModalOpen: false,

        chatOrderId: null,

        chatMessages: [],

        chatNewMessage: '',

        unreadChats: {},

        chatChannelsSubscribed: new Set(),
        
        selectMode: false,

        selected: [],

        deleteModalOpen: false,

        deletePassword: '',

        deleteError: '',

        deleting: false,


        // =========================================================
        // INICIALIZAÇÃO
        // =========================================================

        init() {

            console.log('Inicializando tela da cozinha...');

                        // Atualiza relógio

            setInterval(() => {

                this.now = Date.now();

                this.clockTime = new Date().toLocaleString('pt-BR', { weekday: 'long', day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit' });

            }, 1000);


            // Monitora estado da conexão em tempo real

            try {

                const pusherConnection = window.Echo?.connector?.pusher?.connection;

                if (pusherConnection) {

                    this.connectionStatus = pusherConnection.state === 'connected' ? 'connected' : 'connecting';

                    pusherConnection.bind('state_change', (states) => {

                        this.connectionStatus = states.current === 'connected' ? 'connected' : 'connecting';

                    });

                } else {

                    // Fallback: assume conectado se o Echo existir mas não expuser o estado da conexão
                    this.connectionStatus = window.Echo ? 'connected' : 'connecting';

                }

            } catch (err) {

                console.warn('Não foi possível monitorar o estado da conexão:', err);

            }


            // Inscreve chats existentes

            this.orders.forEach(order => {

                this.subscribeOrderChat(order.id);

            });


                      // Canal de pedidos

            window.Echo
                .channel(
                    'store.{{ auth()->user()->store_id }}.orders'
                )
                .listen('.order.updated', (e) => {

                    console.log(
                        '📦 Evento de pedido recebido:',
                        e
                    );


                    const index = this.orders.findIndex(
                        order => order.id === e.order.id
                    );


                    /*
 * Remove pedidos finalizados.
 */

if (
    [
        'saiu_para_entrega',
        'entregue',
        'cancelado'
    ].includes(e.order.status)
    || (e.order.type === 'local' && e.order.status === 'pronto')
) {

    if (index !== -1) {

        this.orders.splice(index, 1);

    }

    return;

}

                    /*
                     * Pedido já existente.
                     */

                    if (index !== -1) {

                        this.orders[index] = e.order;

                    } else {

                        /*
                         * Pedido novo.
                         */

                        this.orders.push(e.order);
                        this.subscribeOrderChat(e.order.id);

                    }

                });

        },

        // =========================================================
        // CONTADORES
        // =========================================================

                localLabel(order) {

            if (order.comanda_number) {

                return 'Comanda ' + order.comanda_number +
                    (order.table_number ? ' · Mesa ' + order.table_number : '');

            }

            return order.table_name || 'LOCAL';

        },

        pickupCount() {

    return this.orders.filter(
        order => order.type === 'pickup'
    ).length;

},


needsPayment(order) {

    return ['delivery', 'pickup'].includes(order.type);

},


pickupEta(order) {

    const min = order.pickup_time_min;
    const max = order.pickup_time_max || min;

    if (!min) {
        return 'não informado';
    }

    const label = max !== min
        ? min + '–' + max + ' min'
        : min + ' min';

    const base = new Date(order.created_at_iso).getTime();

    if (isNaN(base)) {
        return label;
    }

    const limit = new Date(base + max * 60000)
        .toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' });

    return label + ' (até ' + limit + ')';

},

        deliveryCount() {

            return this.orders.filter(
                order => order.type === 'delivery'
            ).length;

        },


        localCount() {

            return this.orders.filter(
                order => order.type === 'local'
            ).length;

        },



        
        stalledCount() {

            return this.orders.filter(
                order => this.isStalled(order)
            ).length;

        },
        // =========================================================
        // VERIFICA SE DEVE IMPRIMIR
        // =========================================================

        shouldPrintImmediately(order) {

            if (order.type !== 'delivery') {
                return true;
            }

            // InfinityPay e Pix manual sempre esperam confirmação de pagamento
            // antes de imprimir — não existe mais opção de "imprimir tudo".
            return !['pix', 'infinitepay'].includes(order.payment_method);

        },


        // =========================================================
        // TEMPO DO PEDIDO
        // =========================================================

        elapsedMinutes(order) {

            try {

                if (
                    !order ||
                    !order.created_at_iso
                ) {

                    return null;

                }


                const createdAt =
                    new Date(
                        order.created_at_iso
                    ).getTime();


                if (isNaN(createdAt)) {

                    return null;

                }


                return Math.floor(
                    (
                        this.now -
                        createdAt
                    ) / 60000
                );

            } catch (err) {

                return null;

            }

        },


        // =========================================================
        // PEDIDO PARADO
        // =========================================================

        isStalled(order) {

            try {

                if (!this.stalledAlertMinutes) {

                    return false;

                }


                if (
                    !order ||
                    !order.updated_at
                ) {

                    return false;

                }


                const updatedAt =
                    new Date(
                        order.updated_at
                    ).getTime();


                if (isNaN(updatedAt)) {

                    return false;

                }


                const diffMinutes =
                    (
                        this.now -
                        updatedAt
                    ) / 60000;


                return (
                    diffMinutes >=
                    this.stalledAlertMinutes
                );

            } catch (err) {

                console.warn(
                    'Falha ao calcular isStalled:',
                    err
                );

                return false;

            }

        },


        // =========================================================
        // CHAT
        // =========================================================

        subscribeOrderChat(orderId) {

            if (
                this.chatChannelsSubscribed.has(
                    orderId
                )
            ) {

                return;

            }


            this.chatChannelsSubscribed.add(
                orderId
            );


            window.Echo
                .channel(
                    'order.' +
                    orderId +
                    '.chat'
                )
                .listen('.chat.message', (e) => {

                    if (
                        this.chatModalOpen &&
                        this.chatOrderId === orderId
                    ) {

                        this.chatMessages.push(e);


                        this.$nextTick(() => {

                            if (this.$refs.chatBox) {

                                this.$refs.chatBox.scrollTop =
                                    this.$refs.chatBox.scrollHeight;

                            }

                        });

                    } else if (
                        e.sender !== 'cozinha'
                    ) {

                        this.unreadChats[orderId] =
                            true;

                    }

                });

        },


        // =========================================================
        // COMPROVANTE PIX
        // =========================================================

        openProof(url) {

            this.proofModalUrl = url;

            this.proofModalOpen = true;

            this.resetZoom();

        },


        closeProof() {

            this.proofModalOpen = false;

            this.resetZoom();

        },


        resetZoom() {

            this.proofZoom = 1;

            this.proofPanX = 0;

            this.proofPanY = 0;

        },


        zoomIn() {

            this.proofZoom =
                Math.min(
                    this.proofZoom + 0.5,
                    4
                );

        },


        zoomOut() {

            this.proofZoom =
                Math.max(
                    this.proofZoom - 0.5,
                    1
                );


            if (
                this.proofZoom === 1
            ) {

                this.proofPanX = 0;

                this.proofPanY = 0;

            }

        },


        toggleZoom() {

            if (
                this.proofZoom > 1
            ) {

                this.resetZoom();

            } else {

                this.proofZoom = 2.5;

            }

        },


        onProofWheel(event) {

            const delta =
                event.deltaY < 0
                    ? 0.25
                    : -0.25;


            this.proofZoom =
                Math.min(
                    Math.max(
                        this.proofZoom + delta,
                        1
                    ),
                    4
                );


            if (
                this.proofZoom === 1
            ) {

                this.proofPanX = 0;

                this.proofPanY = 0;

            }

        },


        startPan(event) {

            if (
                this.proofZoom <= 1
            ) {

                return;

            }


            this.proofPanning = true;


            this.proofPanStart = {

                x: event.clientX,

                y: event.clientY

            };


            this.proofPanOrigin = {

                x: this.proofPanX,

                y: this.proofPanY

            };

        },


        doPan(event) {

            if (
                !this.proofPanning
            ) {

                return;

            }


            this.proofPanX =
                this.proofPanOrigin.x +
                (
                    event.clientX -
                    this.proofPanStart.x
                );


            this.proofPanY =
                this.proofPanOrigin.y +
                (
                    event.clientY -
                    this.proofPanStart.y
                );

        },


        endPan() {

            this.proofPanning = false;

        },


        startPanTouch(event) {

            if (
                this.proofZoom <= 1 ||
                event.touches.length !== 1
            ) {

                return;

            }


            this.proofPanning = true;


            this.proofPanStart = {

                x: event.touches[0].clientX,

                y: event.touches[0].clientY

            };


            this.proofPanOrigin = {

                x: this.proofPanX,

                y: this.proofPanY

            };

        },


        doPanTouch(event) {

            if (
                !this.proofPanning ||
                event.touches.length !== 1
            ) {

                return;

            }


            this.proofPanX =
                this.proofPanOrigin.x +
                (
                    event.touches[0].clientX -
                    this.proofPanStart.x
                );


            this.proofPanY =
                this.proofPanOrigin.y +
                (
                    event.touches[0].clientY -
                    this.proofPanStart.y
                );

        },



                  printOrderReceipt(order) {
            this.callPrint(`/cozinha/orders/${order.id}/print`);
        },

        testReceipt() {
            this.callPrint('/cozinha/impressoras/testar');
        },

        callPrint(url) {
            fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
            })
            .then(res => res.json())
            .then(data => alert(data.message))
            .catch(() => alert('Erro ao enviar para a impressora.'));
        },

        
        toggleSelectMode() {
            this.selectMode = !this.selectMode;
            this.selected = [];
        },

        toggleSelect(id) {
            const i = this.selected.indexOf(id);
            if (i === -1) { this.selected.push(id); } else { this.selected.splice(i, 1); }
        },

        selectAll() {
            this.selected = this.selected.length === this.orders.length
                ? []
                : this.orders.map(o => o.id);
        },

        openDeleteModal() {
            if (this.selected.length === 0) return;
            this.deletePassword = '';
            this.deleteError = '';
            this.deleteModalOpen = true;
            this.$nextTick(() => this.$refs.deletePasswordInput?.focus());
        },

        submitDelete() {
            if (!this.deletePassword || this.deleting) return;

            this.deleting = true;
            this.deleteError = '';

            fetch('/cozinha/orders/bulk-delete', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    password: this.deletePassword,
                    order_ids: this.selected,
                }),
            })
            .then(async res => {
                const data = await res.json().catch(() => ({}));
                if (!res.ok) throw new Error(data.message || 'Não foi possível excluir.');
                return data;
            })
            .then(data => {
                this.orders = this.orders.filter(o => !data.deleted.includes(o.id));
                this.deleteModalOpen = false;
                this.deletePassword = '';
                this.selected = [];
                this.selectMode = false;
                if (data.skipped > 0) alert(data.message);
            })
            .catch(err => { this.deleteError = err.message; })
            .finally(() => { this.deleting = false; });
        },

        // =========================================================
        // IMPRESSÃO (via navegador, sem QZ Tray)
        // =========================================================

        printOrderReceiptOld(order) {

            console.log(
                '🖨️ Imprimindo pedido #' +
                order.id
            );

            const html =
                this.buildReceiptHtml(order);

            try {

                const iframe =
                    document.createElement('iframe');

                iframe.style.position = 'fixed';
                iframe.style.right = '0';
                iframe.style.bottom = '0';
                iframe.style.width = '0';
                iframe.style.height = '0';
                iframe.style.border = '0';

                document.body.appendChild(iframe);

                const doc =
                    iframe.contentWindow.document;

                doc.open();

                doc.write(`
                    <html>
                    <head>
                        <meta charset="UTF-8">
                        <style>
                            @page {
                                size: 80mm auto;
                                margin: 0;
                            }
                            body {
                                margin: 0;
                                padding: 4mm;
                            }
                        </style>
                    </head>
                    <body>${html}</body>
                    </html>
                `);

                doc.close();

                setTimeout(() => {
                    try {
                        iframe.contentWindow.focus();
                        iframe.contentWindow.print();

                        console.log("✅ Pedido enviado para impressão.");
                    } finally {
                        setTimeout(() => iframe.remove(), 500);
                    }
                }, 350);

                console.log(
                    '✅ IMPRESSÃO ENVIADA! Pedido #' +
                    order.id
                );

            } catch (err) {

                console.error(
                    '❌ ERRO AO IMPRIMIR PEDIDO #' +
                    order.id +
                    ':',
                    err
                );

                /*
                 * Se não conseguir imprimir,
                 * abre a prévia para não perder o pedido.
                 */

                this.previewReceipt(
                    html,
                    order.id
                );

            }

        },


        // =========================================================
        // PRÉ-VISUALIZAÇÃO
        // =========================================================

        previewReceipt(html, orderId) {

            const win =
                window.open(
                    '',
                    '_blank',
                    'width=360,height=650'
                );


            if (!win) {

                alert(
                    'Seu navegador bloqueou o pop-up. ' +
                    'Permita pop-ups para ver a prévia ' +
                    'do recibo #' +
                    orderId +
                    '.'
                );

                return;

            }


            win.document.write(`

                <html>

                <head>

                    <title>
                        Prévia do recibo #${orderId}
                    </title>

                </head>

                <body
                    style="
                        margin:0;
                        padding:20px;
                        background:#e5e7eb;
                        display:flex;
                        justify-content:center;
                    "
                >

                    <div
                        style="
                            background:white;
                            padding:14px;
                            box-shadow:0 2px 8px rgba(0,0,0,.15);
                            width:fit-content;
                        "
                    >

                        ${html}

                    </div>

                </body>

                </html>

            `);


            win.document.close();

        },


        // =========================================================
        // TESTE DE IMPRESSÃO
        // =========================================================

            testReceiptOld() {

            console.log(
                '🧪 Iniciando teste de impressão...'
            );


            const fakeOrder = {

                id: 9999,

                type: 'delivery',

                status: 'recebido',

                payment_status:
                    'pagamento_na_entrega',

                customer_name:
                    'Cliente Teste',

                customer_whatsapp:
                    '(91) 90000-0000',

                address:
                    'Avenida Rômulo Maiorana',

                address_number:
                    '1537',

                neighborhood:
                    'Marco',

                complement:
                    'Apto 101',

                table_name:
                    null,

                payment_method:
                    'dinheiro',

                change_for:
                    100,

                delivery_fee:
                    8,

                total:
                    47.90,

                created_at:
                    new Date().toLocaleString(
                        'pt-BR'
                    ),

                items: [

                    {
                        quantity: 2,

                        product_name:
                            'Pizza Pepperoni',

                        notes:
                            'Sem orégano',

                        addons: [
                            'Borda recheada'
                        ]
                    },

                    {
                        quantity: 1,

                        product_name:
                            'Coca-Cola 2L',

                        notes:
                            '',

                        addons: []
                    }

                ]

            };


            this.printOrderReceipt(
                fakeOrder
            );

        },


        // =========================================================
        // HTML DO RECIBO
        // =========================================================

        buildReceiptHtml(order) {

    const paymentLabels = {
        pix: 'Pix',
        dinheiro: 'Dinheiro',
        credito: 'Cartão de Crédito',
        debito: 'Cartão de Débito',
    };

    const itemsHtml =
        order.items
            .map(item => `
                <div style="margin-bottom:6px;">
                    <div>
                        <b style="font-size:15px;">
                            ${item.quantity}x
                            ${item.product_name}
                        </b>
                    </div>

                    ${
                        item.addons.length
                            ? `
                                <div style="font-size:13px;">
                                    +
                                    ${item.addons.join(', ')}
                                </div>
                            `
                            : ''
                    }

                    ${
                        item.notes
                            ? `
                                <div style="font-size:13px; font-style:italic;">
                                    Obs:
                                    ${item.notes}
                                </div>
                            `
                            : ''
                    }
                </div>
            `)
            .join('');

    const deliveryBlock =
        order.type === 'delivery'
            ? `
                <div style="
                    border-top:1px dashed #000;
                    margin-top:8px;
                    padding-top:8px;
                    font-size:14px;
                ">
                    <div><b>Cliente:</b> ${order.customer_name || ''}</div>
                    <div><b>WhatsApp:</b> ${order.customer_whatsapp || ''}</div>
                    <div><b>Endereço:</b> ${order.address || ''}, ${order.address_number || ''}</div>
                    <div><b>Bairro:</b> ${order.neighborhood || ''}</div>
                    ${
                        order.complement
                            ? `<div><b>Complemento:</b> ${order.complement}</div>`
                            : ''
                    }
                </div>
            `
                               : `

                        <div
                            style="
                                border-top:1px dashed #000;
                                margin-top:8px;
                                padding-top:8px;
                                font-size:12px;
                            "
                        >

                                                        ${
                                order.comanda_number
                                    ? `<div><b>Comanda:</b> ${order.comanda_number}</div>`
                                    : ''
                            }

                            <div>
                                <b>Mesa:</b>
                                ${order.comanda_number ? (order.table_number || '—') : (order.table_name || '—')}
                            </div>

                            ${
                                order.waiter_name
                                    ? `
                                        <div>
                                            <b>Atendente:</b>
                                            ${order.waiter_name}
                                        </div>
                                    `
                                    : ''
                            }

                        </div>

                    `;

    const paymentBlock = `
        <div style="
            border-top:1px dashed #000;
            margin-top:8px;
            padding-top:8px;
            font-size:14px;
        ">
            <div>
                <b>Pagamento:</b>
                ${paymentLabels[order.payment_method] || order.payment_method || '—'}
            </div>

            ${
                order.payment_status === 'pagamento_na_entrega'
                    ? `<div><b>⚠ Cobrar na entrega</b></div>`
                    : ''
            }

            ${
                order.change_for
                    ? `
                        <div>
                            <b>Troco para:</b>
                            R$ ${Number(order.change_for).toFixed(2).replace('.', ',')}
                        </div>
                    `
                    : ''
            }

            ${
                order.delivery_fee > 0
                    ? `
                        <div>
                            <b>Taxa de entrega:</b>
                            R$ ${Number(order.delivery_fee).toFixed(2).replace('.', ',')}
                        </div>
                    `
                    : ''
            }

            <div style="font-size:16px; margin-top:4px;">
                <b>TOTAL: R$ ${Number(order.total).toFixed(2).replace('.', ',')}</b>
            </div>
        </div>
    `;

    return `
        <div style="
            width:280px;
            font-family:monospace;
            font-size:15px;
            line-height:1.35;
            color:#000;
        ">
            <div style="
                text-align:center;
                font-size:18px;
                font-weight:bold;
            ">
                {{ auth()->user()->store->name }}
            </div>

            <div style="
                text-align:center;
                font-size:13px;
                margin-bottom:6px;
            ">
                ${order.created_at || ''}
            </div>

            <div style="
                text-align:center;
                font-size:17px;
                font-weight:bold;
                border-top:1px dashed #000;
                border-bottom:1px dashed #000;
                padding:4px 0;
                margin-bottom:8px;
            ">
                PEDIDO #${order.id}
                —
                ${order.type === 'delivery' ? 'DELIVERY' : 'LOCAL'}
            </div>

            ${itemsHtml}
            ${deliveryBlock}
            ${paymentBlock}
        </div>
    `;
},

        // =========================================================
        // ATUALIZAR STATUS
        // =========================================================

        updateStatus(orderId, status) {

            fetch(
                `/cozinha/orders/${orderId}/status`,
                {

                    method: 'POST',

                    headers: {

                        'Content-Type':
                            'application/json',

                        'X-CSRF-TOKEN':
                            document.querySelector(
                                'meta[name="csrf-token"]'
                            ).content,

                        'X-HTTP-Method-Override':
                            'PATCH',

                    },

                    body: JSON.stringify({
                        status
                    }),

                }
            )

            .catch(err => {

                console.error(
                    'Erro ao atualizar status:',
                    err
                );

            });

        },


        // =========================================================
        // PAGAMENTO
        // =========================================================

        confirmPayment(
            orderId,
            paymentStatus
        ) {

            fetch(
                `/cozinha/orders/${orderId}/payment`,
                {

                    method: 'POST',

                    headers: {

                        'Content-Type':
                            'application/json',

                        'X-CSRF-TOKEN':
                            document.querySelector(
                                'meta[name="csrf-token"]'
                            ).content,

                    },

                    body: JSON.stringify({

                        payment_status:
                            paymentStatus

                    }),

                }
            )

            .catch(err => {

                console.error(
                    'Erro ao confirmar pagamento:',
                    err
                );

            });

        },


        // =========================================================
        // ENTREGADOR
        // =========================================================

        assignDelivery(
            orderId,
            deliveryUserId
        ) {

            fetch(
                `/cozinha/orders/${orderId}/assign-delivery`,
                {

                    method: 'POST',

                    headers: {

                        'Content-Type':
                            'application/json',

                        'X-CSRF-TOKEN':
                            document.querySelector(
                                'meta[name="csrf-token"]'
                            ).content,

                    },

                    body: JSON.stringify({

                        delivery_user_id:
                            deliveryUserId

                    }),

                }
            )

            .catch(err => {

                console.error(
                    'Erro ao atribuir entregador:',
                    err
                );

            });

        },


        // =========================================================
        // CANCELAMENTO
        // =========================================================

        openCancelModal(orderId) {

            this.cancelOrderId =
                orderId;

            this.selectedCancelReason =
                null;

            this.customCancelReason =
                '';

            this.cancelModalOpen =
                true;

        },


        canConfirmCancel() {

            if (
                !this.selectedCancelReason
            ) {

                return false;

            }


            if (
                this.selectedCancelReason ===
                'custom'
            ) {

                return (
                    this.customCancelReason
                        .trim()
                        .length > 0
                );

            }


            return true;

        },


        submitCancel() {

            const reason =
                this.selectedCancelReason ===
                'custom'

                    ? this.customCancelReason
                        .trim()

                    : this.selectedCancelReason;


            fetch(
                `/cozinha/orders/${this.cancelOrderId}/status`,
                {

                    method: 'POST',

                    headers: {

                        'Content-Type':
                            'application/json',

                        'X-CSRF-TOKEN':
                            document.querySelector(
                                'meta[name="csrf-token"]'
                            ).content,

                        'X-HTTP-Method-Override':
                            'PATCH',

                    },

                    body: JSON.stringify({

                        status:
                            'cancelado',

                        cancellation_reason:
                            reason

                    }),

                }
            )

            .catch(err => {

                console.error(
                    'Erro ao cancelar pedido:',
                    err
                );

            });


            this.cancelModalOpen =
                false;

        },


        // =========================================================
        // ABRIR CHAT
        // =========================================================

        openChat(orderId) {

            this.chatOrderId =
                orderId;

            this.chatMessages =
                [];

            this.chatModalOpen =
                true;

            this.unreadChats[
                orderId
            ] = false;


            this.subscribeOrderChat(
                orderId
            );


            fetch(
                `/pedido/${orderId}/chat/history`
            )

                .then(res =>
                    res.json()
                )

                .then(data => {

                    this.chatMessages =
                        data.messages;


                    this.$nextTick(() => {

                        if (
                            this.$refs.chatBox
                        ) {

                            this.$refs.chatBox.scrollTop =
                                this.$refs.chatBox.scrollHeight;

                        }

                    });

                })

                .catch(err => {

                    console.error(
                        'Erro ao carregar chat:',
                        err
                    );

                });

        },


        // =========================================================
        // ENVIAR CHAT
        // =========================================================

        sendChat() {

            if (
                !this.chatNewMessage.trim()
            ) {

                return;

            }


            const message =
                this.chatNewMessage;


            this.chatNewMessage =
                '';


            fetch(
                `/cozinha/orders/${this.chatOrderId}/chat`,
                {

                    method: 'POST',

                    headers: {

                        'Content-Type':
                            'application/json',

                        'X-CSRF-TOKEN':
                            document.querySelector(
                                'meta[name="csrf-token"]'
                            ).content,

                    },

                    body: JSON.stringify({
                        message
                    }),

                }
            )

            .catch(err => {

                console.error(
                    'Erro ao enviar mensagem:',
                    err
                );

            });

        }

    };

}

</script>

</body>
</html>