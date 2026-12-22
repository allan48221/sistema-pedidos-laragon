<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caixa — {{ $store->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">

    @include('partials.staff-header')

    <main class="max-w-5xl mx-auto px-4 py-6 space-y-6">

        <div>
            <h2 class="text-xl font-bold text-gray-800">Caixa</h2>
            <p class="text-sm text-gray-500">Abertura, resumo do turno e fechamento.</p>
        </div>

        @if (! $register)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-1">
                    <h2 class="font-bold text-gray-800">Caixa fechado</h2>
                    <span class="bg-gray-100 text-gray-600 text-xs font-bold px-3 py-1 rounded-full">FECHADO</span>
                </div>
                <p class="text-sm text-gray-500 mb-4">Informe o valor em dinheiro (troco) que está na gaveta para abrir.</p>

                <form method="POST" action="{{ route('caixa.open') }}" class="flex flex-col sm:flex-row gap-3 sm:items-end">
                    @csrf
                    <div class="flex-1">
                        <label class="text-sm font-semibold text-gray-700">Valor inicial (R$)</label>
                        <input type="number" name="opening_amount" step="0.01" min="0" value="0" required
                               class="mt-1 w-full h-12 rounded-xl border-gray-300 shadow-sm">
                    </div>
                    <button type="submit"
                            class="inline-flex items-center justify-center h-12 px-8 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-semibold transition">
                        Abrir caixa
                    </button>
                </form>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-2">
                        <h2 class="font-bold text-gray-800">Caixa aberto</h2>
                        <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full">ABERTO</span>
                    </div>
                    <p class="text-sm text-gray-500">
                        Aberto por {{ $register->opener?->name ?? '—' }} em {{ $register->opened_at->format('d/m/Y H:i') }}
                    </p>

                    <dl class="mt-4 space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-gray-600">Valor inicial</dt><dd class="font-semibold">R$ {{ number_format($register->opening_amount, 2, ',', '.') }}</dd></div>

                        @foreach (\App\Models\Payment::METHODS as $key => $label)
                            <div class="flex justify-between">
                                <dt class="text-gray-600">{{ $label }} recebido</dt>
                                <dd class="font-semibold">R$ {{ number_format($summary['by_method'][$key] ?? 0, 2, ',', '.') }}</dd>
                            </div>
                        @endforeach

                        @if (($summary['by_method']['cartao'] ?? 0) > 0)
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Cartão (antigo) recebido</dt>
                                <dd class="font-semibold">R$ {{ number_format($summary['by_method']['cartao'], 2, ',', '.') }}</dd>
                            </div>
                        @endif

                        <div class="flex justify-between border-t pt-2"><dt class="text-gray-600">Total vendido no turno</dt><dd class="font-bold">R$ {{ number_format($summary['total'], 2, ',', '.') }}</dd></div>
                        <div class="flex justify-between"><dt class="text-gray-800 font-semibold">Dinheiro esperado na gaveta</dt><dd class="font-bold text-indigo-600">R$ {{ number_format($summary['expected'], 2, ',', '.') }}</dd></div>
                    </dl>

                    <a href="{{ route('caixa.report', $register) }}" target="_blank"
                       class="mt-5 inline-flex items-center justify-center h-11 px-5 rounded-xl border border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-50 transition">
                        Imprimir resumo parcial
                    </a>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h2 class="font-bold text-gray-800 mb-1">Fechar caixa</h2>
                    <p class="text-sm text-gray-500">Ao fechar, o relatório do turno abre pronto para imprimir.</p>

                    @if ($openTabs > 0)
                        <p class="text-sm text-amber-600 mt-3">Atenção: existem {{ $openTabs }} mesa(s) com comanda aberta. Elas não entram neste fechamento.</p>
                    @endif

                    <form method="POST" action="{{ route('caixa.close') }}"
                          onsubmit="return confirm('Fechar o caixa agora?')" class="space-y-3 mt-4">
                        @csrf
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Dinheiro contado na gaveta (R$)</label>
                            <input type="number" name="closing_amount" step="0.01" min="0" required
                                   class="mt-1 w-full h-12 rounded-xl border-gray-300 shadow-sm">
                        </div>
                        <div>
                            <label class="text-sm font-semibold text-gray-700">Observação (opcional)</label>
                            <textarea name="notes" rows="2" class="mt-1 w-full rounded-xl border-gray-300 shadow-sm text-sm"></textarea>
                        </div>
                        <button type="submit"
                                class="w-full h-12 bg-red-600 hover:bg-red-700 text-white rounded-xl font-semibold transition">
                            Fechar caixa
                        </button>
                    </form>
                </div>
            </div>
        @endif

        @if ($history->isNotEmpty())
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <h2 class="font-bold text-gray-800 mb-3">Últimos fechamentos</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500 border-b">
                                <th class="py-2 pr-3">Fechado em</th>
                                <th class="py-2 pr-3">Por</th>
                                <th class="py-2 pr-3">Esperado</th>
                                <th class="py-2 pr-3">Contado</th>
                                <th class="py-2 pr-3">Diferença</th>
                                <th class="py-2 text-right">Relatório</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($history as $h)
                                <tr class="border-b last:border-0">
                                    <td class="py-2 pr-3 whitespace-nowrap">{{ $h->closed_at->format('d/m/Y H:i') }}</td>
                                    <td class="py-2 pr-3">{{ $h->closer?->name ?? '—' }}</td>
                                    <td class="py-2 pr-3 whitespace-nowrap">R$ {{ number_format($h->expected_amount, 2, ',', '.') }}</td>
                                    <td class="py-2 pr-3 whitespace-nowrap">R$ {{ number_format($h->closing_amount, 2, ',', '.') }}</td>
                                    <td class="py-2 pr-3 whitespace-nowrap font-semibold {{ $h->difference == 0 ? 'text-gray-700' : ($h->difference > 0 ? 'text-green-600' : 'text-red-600') }}">
                                        R$ {{ number_format($h->difference, 2, ',', '.') }}
                                    </td>
                                    <td class="py-2 text-right">
                                        <a href="{{ route('caixa.report', $h) }}" target="_blank"
                                           class="inline-flex items-center h-9 px-3 rounded-lg border border-gray-300 text-gray-700 text-xs font-semibold hover:bg-gray-50">
                                            Imprimir
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </main>
</body>
</html>