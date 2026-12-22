<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de caixa #{{ $register->id }} — {{ $store->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
            .sheet { box-shadow: none !important; border: 0 !important; padding: 0 !important; margin: 0 auto !important; }
            @page { margin: 12mm; }
        }
    </style>
</head>
<body class="bg-gray-100">

    <div class="no-print max-w-3xl mx-auto px-4 pt-6 flex flex-wrap items-center justify-between gap-2">
        <a href="{{ route('caixa.index') }}"
           class="inline-flex items-center h-10 px-4 rounded-lg border border-gray-300 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50">
            Voltar ao caixa
        </a>

        <div class="flex gap-2">
            <a href="{{ route('atendente.select-table') }}"
               class="inline-flex items-center h-10 px-4 rounded-lg border border-gray-300 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Ir para as mesas
            </a>
            <button type="button" onclick="window.print()"
                    class="inline-flex items-center h-10 px-5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
                Imprimir
            </button>
        </div>
    </div>

    <div class="sheet max-w-3xl mx-auto my-4 bg-white rounded-2xl shadow-sm border border-gray-200 p-8 text-gray-800">

        {{-- Cabeçalho --}}
        <div class="text-center border-b pb-4">
            <h1 class="text-xl font-bold">{{ $store->name }}</h1>
            <p class="text-sm text-gray-600">
                Relatório de caixa #{{ $register->id }}
                — {{ $register->closed_at ? 'Fechamento' : 'Resumo parcial (caixa aberto)' }}
            </p>
        </div>

        <dl class="grid grid-cols-2 gap-x-6 gap-y-1 text-sm mt-4">
            <div class="flex justify-between"><dt class="text-gray-500">Aberto por</dt><dd class="font-semibold">{{ $register->opener?->name ?? '—' }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Abertura</dt><dd class="font-semibold">{{ $register->opened_at->format('d/m/Y H:i') }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Fechado por</dt><dd class="font-semibold">{{ $register->closer?->name ?? '—' }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Fechamento</dt><dd class="font-semibold">{{ $register->closed_at ? $register->closed_at->format('d/m/Y H:i') : '—' }}</dd></div>
        </dl>

        {{-- Formas de pagamento --}}
        <h2 class="font-bold mt-6 mb-2">Formas de pagamento</h2>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-500 border-b">
                    <th class="py-1.5">Forma</th>
                    <th class="py-1.5 text-center">Recebimentos</th>
                    <th class="py-1.5 text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach (\App\Models\Payment::METHODS as $key => $label)
                    <tr class="border-b">
                        <td class="py-1.5">{{ $label }}</td>
                        <td class="py-1.5 text-center">{{ $byMethod[$key]['count'] ?? 0 }}</td>
                        <td class="py-1.5 text-right">R$ {{ number_format($byMethod[$key]['total'] ?? 0, 2, ',', '.') }}</td>
                    </tr>
                @endforeach

                @if (isset($byMethod['cartao']))
                    <tr class="border-b">
                        <td class="py-1.5">Cartão (antigo)</td>
                        <td class="py-1.5 text-center">{{ $byMethod['cartao']['count'] }}</td>
                        <td class="py-1.5 text-right">R$ {{ number_format($byMethod['cartao']['total'], 2, ',', '.') }}</td>
                    </tr>
                @endif
            </tbody>
            <tfoot>
                <tr class="font-bold">
                    <td class="py-2">Total vendido</td>
                    <td class="py-2 text-center">{{ $payments->count() }}</td>
                    <td class="py-2 text-right">R$ {{ number_format($totalSold, 2, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        {{-- Conferência do dinheiro --}}
        <h2 class="font-bold mt-6 mb-2">Conferência do dinheiro</h2>
        <dl class="text-sm space-y-1">
            <div class="flex justify-between"><dt class="text-gray-600">Valor inicial (troco)</dt><dd>R$ {{ number_format($register->opening_amount, 2, ',', '.') }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-600">Dinheiro recebido</dt><dd>R$ {{ number_format($cashReceived, 2, ',', '.') }}</dd></div>
            <div class="flex justify-between border-t pt-1 font-semibold"><dt>Esperado na gaveta</dt><dd>R$ {{ number_format($expected, 2, ',', '.') }}</dd></div>

            @if ($register->closed_at)
                <div class="flex justify-between"><dt class="text-gray-600">Contado</dt><dd>R$ {{ number_format($register->closing_amount, 2, ',', '.') }}</dd></div>
                <div class="flex justify-between font-bold">
                    <dt>Diferença</dt>
                    <dd class="{{ $register->difference == 0 ? '' : ($register->difference > 0 ? 'text-green-700' : 'text-red-700') }}">
                        R$ {{ number_format($register->difference, 2, ',', '.') }}
                    </dd>
                </div>
            @endif
        </dl>

        @if ($register->notes)
            <p class="text-sm mt-3"><span class="font-semibold">Observação:</span> {{ $register->notes }}</p>
        @endif

        {{-- Produtos vendidos --}}
        <h2 class="font-bold mt-6 mb-2">Produtos vendidos</h2>
        @if (count($products) > 0)
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 border-b">
                        <th class="py-1.5">Produto</th>
                        <th class="py-1.5 text-center">Qtd.</th>
                        <th class="py-1.5 text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $name => $p)
                        <tr class="border-b">
                            <td class="py-1.5">{{ $name }}</td>
                            <td class="py-1.5 text-center">{{ $p['qty'] }}</td>
                            <td class="py-1.5 text-right">R$ {{ number_format($p['total'], 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-sm text-gray-500">Nenhuma venda registrada neste turno.</p>
        @endif

        {{-- Comandas recebidas --}}
        <h2 class="font-bold mt-6 mb-2">Comandas recebidas</h2>
        @if ($payments->isNotEmpty())
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 border-b">
                        <th class="py-1.5">Hora</th>
                        <th class="py-1.5">Mesa</th>
                        <th class="py-1.5">Forma</th>
                        <th class="py-1.5">Recebido por</th>
                        <th class="py-1.5 text-right">Valor</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payments as $pay)
                        <tr class="border-b">
                            <td class="py-1.5 whitespace-nowrap">{{ $pay->created_at->format('d/m H:i') }}</td>
                            <td class="py-1.5">{{ $pay->table?->name ?? '—' }}</td>
                            <td class="py-1.5">{{ \App\Models\Payment::label($pay->method) }}</td>
                            <td class="py-1.5">{{ $pay->user?->name ?? '—' }}</td>
                            <td class="py-1.5 text-right whitespace-nowrap">R$ {{ number_format($pay->amount, 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-sm text-gray-500">Nenhuma comanda recebida neste turno.</p>
        @endif

        {{-- Assinaturas --}}
        <div class="grid grid-cols-2 gap-10 mt-12 text-center text-xs text-gray-500">
            <div class="border-t border-gray-400 pt-1">Responsável pelo caixa</div>
            <div class="border-t border-gray-400 pt-1">Conferido por</div>
        </div>

        <p class="text-center text-xs text-gray-400 mt-6">Emitido em {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    @if (request('print'))
        <script>
            window.addEventListener('load', function () {
                setTimeout(function () { window.print(); }, 400);
            });
        </script>
    @endif
</body>
</html>