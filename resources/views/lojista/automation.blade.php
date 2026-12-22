<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Configurar funcionamento</h2>
    </x-slot>

    <div class="py-10 bg-gradient-to-b from-indigo-50/60 via-gray-50 to-gray-50 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center gap-2 text-sm">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('lojista.automation.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- 1. AUTO-ACEITAR PEDIDO --}}
                <section class="bg-white rounded-2xl shadow-sm overflow-hidden">
                    <header class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-green-100 text-green-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Auto-aceitar pedido</h3>
                            <p class="text-xs text-gray-500">
                                O pedido entra direto em "Em preparo" na cozinha, sem precisar clicar em "Aceitar / Preparar".
                            </p>
                        </div>
                    </header>

                    <div class="p-6 space-y-3">
                        <label class="flex items-center justify-between gap-4 px-4 py-3 rounded-xl border border-gray-200 hover:bg-gray-50 cursor-pointer">
                            <span class="text-sm text-gray-700">Pedido local (mesa / QR Code)</span>
                            <span class="relative inline-flex shrink-0">
                                <input type="checkbox" name="auto_accept_local" value="1" class="peer sr-only"
                                    {{ old('auto_accept_local', $store->auto_accept_local) ? 'checked' : '' }}>
                                <span class="h-6 w-11 rounded-full bg-gray-300 transition peer-checked:bg-indigo-600 peer-focus-visible:ring-2 peer-focus-visible:ring-indigo-300"></span>
                                <span class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
                            </span>
                        </label>

                        <label class="flex items-center justify-between gap-4 px-4 py-3 rounded-xl border border-gray-200 hover:bg-gray-50 cursor-pointer">
                            <span class="text-sm text-gray-700">Pedido delivery</span>
                            <span class="relative inline-flex shrink-0">
                                <input type="checkbox" name="auto_accept_delivery" value="1" class="peer sr-only"
                                    {{ old('auto_accept_delivery', $store->auto_accept_delivery) ? 'checked' : '' }}>
                                <span class="h-6 w-11 rounded-full bg-gray-300 transition peer-checked:bg-indigo-600 peer-focus-visible:ring-2 peer-focus-visible:ring-indigo-300"></span>
                                <span class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
                            </span>
                        </label>

                        <label class="flex items-center justify-between gap-4 px-4 py-3 rounded-xl border border-gray-200 hover:bg-gray-50 cursor-pointer">
                            <span class="text-sm text-gray-700">Pedido de retirada na loja</span>
                            <span class="relative inline-flex shrink-0">
                                <input type="checkbox" name="auto_accept_pickup" value="1" class="peer sr-only"
                                    {{ old('auto_accept_pickup', $store->auto_accept_pickup) ? 'checked' : '' }}>
                                <span class="h-6 w-11 rounded-full bg-gray-300 transition peer-checked:bg-indigo-600 peer-focus-visible:ring-2 peer-focus-visible:ring-indigo-300"></span>
                                <span class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
                            </span>
                        </label>

                        <label class="flex items-center justify-between gap-4 px-4 py-3 rounded-xl border border-gray-200 hover:bg-gray-50 cursor-pointer">
                            <span class="text-sm text-gray-700">Pedido via Pix</span>
                            <span class="relative inline-flex shrink-0">
                                <input type="checkbox" name="auto_accept_pix" value="1" class="peer sr-only"
                                    {{ old('auto_accept_pix', $store->auto_accept_pix) ? 'checked' : '' }}>
                                <span class="h-6 w-11 rounded-full bg-gray-300 transition peer-checked:bg-indigo-600 peer-focus-visible:ring-2 peer-focus-visible:ring-indigo-300"></span>
                                <span class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
                            </span>
                        </label>

                        <div class="flex gap-3 rounded-xl bg-amber-50 border border-amber-200 p-4 text-xs text-amber-800">
                            <svg class="w-5 h-5 shrink-0 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                            <p>
                                <strong>Pedido via Pix desativado</strong> (padrão): o pedido fica em "Aguardando pagamento" na cozinha, para você confirmar manualmente ao ver o comprovante.<br>
                                <strong>Pedido via Pix ativado:</strong> o pedido já entra direto em "Em preparo", com o pagamento marcado como confirmado automaticamente, sem checagem manual do comprovante.
                            </p>
                        </div>
                    </div>
                </section>

                {{-- 2. PAGAMENTO --}}
                <section class="bg-white rounded-2xl shadow-sm overflow-hidden"
                         x-data="{ gateway: '{{ old('payment_gateway', $store->payment_gateway ?? 'manual') }}' }">
                    <header class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Pagamento</h3>
                            <p class="text-xs text-gray-500">Comprovante, forma de recebimento do delivery e dinheiro.</p>
                        </div>
                    </header>

                    <div class="p-6 space-y-6">

                        {{-- Exigir comprovante do Pix --}}
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-lg bg-gray-100 text-gray-500 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-800">Exigir comprovante do Pix</p>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        Ativado: o cliente precisa anexar o comprovante na compra e você o vê na tela da cozinha.
                                        Desativado: o campo de anexo não aparece e a combinação do pagamento fica por conta do chat ou do contato direto.
                                    </p>
                                </div>
                            </div>
                            <label class="relative inline-flex shrink-0 cursor-pointer mt-1">
                                <input type="checkbox" name="require_pix_proof" value="1" class="peer sr-only"
                                    {{ old('require_pix_proof', $store->require_pix_proof) ? 'checked' : '' }}>
                                <span class="h-6 w-11 rounded-full bg-gray-300 transition peer-checked:bg-indigo-600 peer-focus-visible:ring-2 peer-focus-visible:ring-indigo-300"></span>
                                <span class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
                            </label>
                        </div>

                        <div class="border-t border-gray-100"></div>

                        {{-- Forma de recebimento do delivery --}}
                        <div>
                            <p class="text-sm font-medium text-gray-800">Forma de recebimento do delivery</p>
                            <p class="text-xs text-gray-500 mt-0.5 mb-3">
                                Define como os pagamentos de pedidos delivery são processados. Não afeta pedidos locais (mesa / QR Code).
                            </p>

                            <div class="grid sm:grid-cols-2 gap-3">
                                <label class="cursor-pointer border rounded-xl p-4 transition flex items-start gap-3"
                                       :class="gateway === 'manual' ? 'border-indigo-500 ring-2 ring-indigo-500 bg-indigo-50' : 'border-gray-300 hover:bg-gray-50'">
                                    <input type="radio" name="payment_gateway" value="manual" x-model="gateway" class="sr-only">
                                    <span class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0"
                                          :class="gateway === 'manual' ? 'bg-indigo-100 text-indigo-600' : 'bg-gray-100 text-gray-500'">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184" />
                                        </svg>
                                    </span>
                                    <span>
                                        <span class="block font-semibold text-sm text-gray-800">Manual</span>
                                        <span class="block text-xs text-gray-500 mt-0.5">Comprovante de Pix ou pagamento na entrega.</span>
                                    </span>
                                </label>

                                <label class="cursor-pointer border rounded-xl p-4 transition flex items-start gap-3"
                                       :class="gateway === 'infinitepay' ? 'border-indigo-500 ring-2 ring-indigo-500 bg-indigo-50' : 'border-gray-300 hover:bg-gray-50'">
                                    <input type="radio" name="payment_gateway" value="infinitepay" x-model="gateway" class="sr-only">
                                    <span class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0"
                                          :class="gateway === 'infinitepay' ? 'bg-indigo-100 text-indigo-600' : 'bg-gray-100 text-gray-500'">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                        </svg>
                                    </span>
                                    <span>
                                        <span class="block font-semibold text-sm text-gray-800">InfinityPay</span>
                                        <span class="block text-xs text-gray-500 mt-0.5">Pagamento automático via link: Pix ou cartão em até 12x.</span>
                                    </span>
                                </label>
                            </div>

                            <div x-show="gateway === 'infinitepay'" x-cloak class="mt-4 rounded-xl bg-gray-50 border border-gray-200 p-4">
                                <label class="text-sm font-medium text-gray-700 block mb-1">Sua InfiniteTag (sem o símbolo $)</label>
                                <input type="text" name="infinitepay_handle" placeholder="Ex: pizzariadoze"
                                    value="{{ old('infinitepay_handle', $store->infinitepay_handle) }}"
                                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <p class="text-xs text-gray-500 mt-2">
                                    Encontre sua InfiniteTag no canto superior esquerdo do app InfinitePay. Com o InfinityPay ativado, o cliente escolhe entre pagar agora (Pix ou cartão, confirmado automaticamente) ou pagar na entrega em dinheiro.
                                </p>
                                @error('infinitepay_handle') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="border-t border-gray-100"></div>

                        {{-- Dinheiro --}}
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-lg bg-gray-100 text-gray-500 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-800">Aceitar dinheiro na entrega / retirada</p>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        Desativado: o cliente só paga online pela InfinityPay (Pix ou crédito).
                                    </p>
                                    @error('accept_cash_on_delivery') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <label class="relative inline-flex shrink-0 cursor-pointer mt-1">
                                <input type="checkbox" name="accept_cash_on_delivery" value="1" class="peer sr-only"
                                    {{ old('accept_cash_on_delivery', $store->accept_cash_on_delivery) ? 'checked' : '' }}>
                                <span class="h-6 w-11 rounded-full bg-gray-300 transition peer-checked:bg-indigo-600 peer-focus-visible:ring-2 peer-focus-visible:ring-indigo-300"></span>
                                <span class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
                            </label>
                        </div>
                    </div>
                </section>

                {{-- 3. AUTO-AVANÇAR PARA PRONTO --}}
                <section class="bg-white rounded-2xl shadow-sm overflow-hidden"
                         x-data="{ enabled: {{ old('auto_ready_enabled', $store->auto_ready_enabled) ? 'true' : 'false' }} }">
                    <header class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8.689c0-.864.933-1.406 1.683-.977l7.108 4.061a1.125 1.125 0 010 1.954l-7.108 4.061A1.125 1.125 0 013 16.811V8.69zM12.75 8.689c0-.864.933-1.406 1.683-.977l7.108 4.061a1.125 1.125 0 010 1.954l-7.108 4.061a1.125 1.125 0 01-1.683-.977V8.69z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-800">Auto-avançar para "Pronto"</h3>
                            <p class="text-xs text-gray-500">
                                Depois de um tempo em "Em preparo", o pedido passa sozinho para "Pronto".
                            </p>
                        </div>
                        <label class="relative inline-flex shrink-0 cursor-pointer">
                            <input type="checkbox" name="auto_ready_enabled" value="1" x-model="enabled" class="peer sr-only">
                            <span class="h-6 w-11 rounded-full bg-gray-300 transition peer-checked:bg-indigo-600 peer-focus-visible:ring-2 peer-focus-visible:ring-indigo-300"></span>
                            <span class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
                        </label>
                    </header>

                    <div x-show="enabled" x-cloak class="p-6 grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium text-gray-700 block mb-1">Minutos para pedido local</label>
                            <input type="number" name="auto_ready_minutes_local" min="1" max="240"
                                value="{{ old('auto_ready_minutes_local', $store->auto_ready_minutes_local) }}"
                                placeholder="Ex: 20"
                                class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('auto_ready_minutes_local') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700 block mb-1">Minutos para pedido delivery</label>
                            <input type="number" name="auto_ready_minutes_delivery" min="1" max="240"
                                value="{{ old('auto_ready_minutes_delivery', $store->auto_ready_minutes_delivery) }}"
                                placeholder="Ex: 30"
                                class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('auto_ready_minutes_delivery') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section>

                {{-- 4. AUTO-ATRIBUIR ENTREGADOR --}}
                <section class="bg-white rounded-2xl shadow-sm overflow-hidden">
                    <header class="px-6 py-4 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-800">Auto-atribuir entregador</h3>
                            <p class="text-xs text-gray-500">
                                Quando um pedido delivery fica pronto, o sistema escolhe o próximo entregador da fila (revezamento entre todos os cadastrados), em vez de você escolher manualmente.
                            </p>
                        </div>
                        <label class="relative inline-flex shrink-0 cursor-pointer">
                            <input type="checkbox" name="auto_assign_delivery_enabled" value="1" class="peer sr-only"
                                {{ old('auto_assign_delivery_enabled', $store->auto_assign_delivery_enabled) ? 'checked' : '' }}>
                            <span class="h-6 w-11 rounded-full bg-gray-300 transition peer-checked:bg-indigo-600 peer-focus-visible:ring-2 peer-focus-visible:ring-indigo-300"></span>
                            <span class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
                        </label>
                    </header>
                </section>

                {{-- 5. ESTIMATIVA DE RETIRADA --}}
                <section class="bg-white rounded-2xl shadow-sm overflow-hidden">
                    <header class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Estimativa de tempo: retirada na loja</h3>
                            <p class="text-xs text-gray-500">
                                Aparece para o cliente ao escolher "Retirar na loja", no acompanhamento do pedido e na tela da cozinha. Deixe em branco para não exibir.
                            </p>
                        </div>
                    </header>

                    <div class="p-6 grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm font-medium text-gray-700 block mb-1">Mínimo (min)</label>
                            <input type="number" name="pickup_time_min" min="1" max="240"
                                value="{{ old('pickup_time_min', $store->pickup_time_min) }}"
                                placeholder="Ex: 15"
                                class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('pickup_time_min') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700 block mb-1">Máximo (min)</label>
                            <input type="number" name="pickup_time_max" min="1" max="240"
                                value="{{ old('pickup_time_max', $store->pickup_time_max) }}"
                                placeholder="Ex: 25"
                                class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('pickup_time_max') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section>

                {{-- 6. ALERTA DE PEDIDO PARADO --}}
                <section class="bg-white rounded-2xl shadow-sm overflow-hidden">
                    <header class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Alerta de pedido parado</h3>
                            <p class="text-xs text-gray-500">
                                Se um pedido ficar sem mudar de status por mais tempo que o definido, o card dele pisca em vermelho na tela da cozinha. Deixe em branco para desativar.
                            </p>
                        </div>
                    </header>

                    <div class="p-6">
                        <label class="text-sm font-medium text-gray-700 block mb-1">Minutos parado até piscar</label>
                        <input type="number" name="stalled_alert_minutes" min="1" max="240"
                            value="{{ old('stalled_alert_minutes', $store->stalled_alert_minutes) }}"
                            placeholder="Ex: 15"
                            class="w-full sm:w-64 rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('stalled_alert_minutes') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </section>

                {{-- BARRA DE SALVAR --}}
                <div class="sticky bottom-4 z-10">
                    <div class="bg-white/90 backdrop-blur rounded-2xl shadow-lg border border-gray-200 px-5 py-3 flex items-center justify-between">
                        <p class="text-sm text-gray-500 hidden sm:block">Revise as alterações antes de salvar.</p>
                        <button type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-indigo-600 text-white px-6 py-2.5 rounded-xl font-semibold text-sm hover:bg-indigo-700">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            Salvar configurações
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>