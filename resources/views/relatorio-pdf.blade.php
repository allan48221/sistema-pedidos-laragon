<button type="button" onclick="gerarPdf()"
    class="inline-flex items-center gap-1.5 text-sm font-semibold text-white bg-gray-900 hover:bg-black px-4 py-2 rounded-lg transition">
    {!! $icon('download', 'w-4 h-4') !!}
    Gerar PDF
</button>

<script type="text/template" id="relatorio-pdf">
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Relatório {{ $start->format('d-m-Y') }} a {{ $end->format('d-m-Y') }}</title>
    <style>
        @page { size: A4; margin: 14mm; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, Helvetica, sans-serif; color: #111; font-size: 12px; padding: 12px; }
        @media print { body { padding: 0; } }
        header { display: flex; justify-content: space-between; align-items: flex-end; border-bottom: 3px solid #111; padding-bottom: 10px; }
        h1 { font-size: 22px; }
        h2 { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; margin: 20px 0 6px; }
        .info { text-align: right; line-height: 1.6; }
        .cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-top: 14px; }
        .card { border: 1px solid #bbb; border-radius: 8px; padding: 10px; }
        .card span { display: block; font-size: 10px; text-transform: uppercase; color: #555; }
        .card b { display: block; font-size: 18px; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; font-size: 10px; text-transform: uppercase; color: #555; border-bottom: 1px solid #111; padding: 5px 4px; }
        td { border-bottom: 1px solid #ddd; padding: 6px 4px; }
        tr, .card { break-inside: avoid; }
        h2 { break-after: avoid; }
        .n { text-align: right; white-space: nowrap; }
    </style>
</head>
<body>
    <header>
        <div>
            <h1>{{ auth()->user()->store->name }}</h1>
            <p>Relatório de vendas</p>
        </div>
        <div class="info">
            <p><b>Período:</b> {{ $start->format('d/m/Y') }} a {{ $end->format('d/m/Y') }}</p>
            <p><b>Atendente:</b> {{ $waiter === 'none' ? 'Cliente (site / QR Code)' : ($waiter ? ($waiterOptions->firstWhere('id', $waiter)?->name ?? '—') : 'Todos') }}</p>
            <p>Emitido em {{ now()->timezone('America/Sao_Paulo')->format('d/m/Y H:i') }}</p>
        </div>
    </header>

    <div class="cards">
        <div class="card"><span>Valor vendido</span><b>{{ $money($stats['revenue']) }}</b></div>
        <div class="card"><span>Ticket médio</span><b>{{ $money($stats['average_ticket']) }}</b></div>
        <div class="card"><span>Pedidos</span><b>{{ $stats['total_orders'] }}</b></div>
        <div class="card"><span>Concluídos</span><b>{{ $stats['delivered'] }}</b></div>
        <div class="card"><span>Cancelados</span><b>{{ $stats['cancelled'] }}</b></div>
        <div class="card"><span>Cancelamento</span><b>{{ $stats['cancellation_rate'] }}%</b></div>
    </div>

    <h2>Vendas por tipo</h2>
    <table>
        <tr><th>Tipo</th><th class="n">Pedidos</th><th class="n">Valor</th></tr>
        @foreach (['delivery' => 'Delivery', 'pickup' => 'Retirada', 'local' => 'Mesa'] as $chave => $nome)
            <tr><td>{{ $nome }}</td><td class="n">{{ $byType[$chave]['orders'] }}</td><td class="n">{{ $money($byType[$chave]['revenue']) }}</td></tr>
        @endforeach
    </table>

    <h2>Formas de pagamento</h2>
    <table>
        <tr><th>Forma</th><th class="n">Pedidos</th><th class="n">Valor</th></tr>
        @forelse ($byPayment as $pay)
            <tr>
                <td>{{ ['dinheiro' => 'Dinheiro', 'pix' => 'Pix', 'credito' => 'Cartão de crédito', 'debito' => 'Cartão de débito', 'infinitepay' => 'InfinitePay (online)'][$pay->payment_method] ?? 'Mesa / não informado' }}</td>
                <td class="n">{{ $pay->orders }}</td>
                <td class="n">{{ $money($pay->revenue) }}</td>
            </tr>
        @empty
            <tr><td colspan="3">Nenhuma venda no período.</td></tr>
        @endforelse
    </table>

    <h2>Entregas por entregador</h2>
    <table>
        <tr><th>Entregador</th><th class="n">Entregas</th><th class="n">Taxas</th><th class="n">Total</th></tr>
        @forelse ($byCourier as $courier)
            <tr><td>{{ $courier->name }}</td><td class="n">{{ $courier->deliveries }}</td><td class="n">{{ $money($courier->fees) }}</td><td class="n">{{ $money($courier->total) }}</td></tr>
        @empty
            <tr><td colspan="4">Nenhuma entrega concluída.</td></tr>
        @endforelse
    </table>

    <h2>Vendas por atendente / caixa</h2>
    <table>
        <tr><th>Nome</th><th class="n">Pedidos</th><th class="n">Cancelados</th><th class="n">Valor</th></tr>
        @forelse ($byWaiter as $row)
            <tr><td>{{ $row->name }}</td><td class="n">{{ $row->orders }}</td><td class="n">{{ $row->cancelled }}</td><td class="n">{{ $money($row->revenue) }}</td></tr>
        @empty
            <tr><td colspan="4">Nenhum pedido no período.</td></tr>
        @endforelse
    </table>

    <h2>Produtos mais vendidos</h2>
    <table>
        <tr><th>Produto</th><th class="n">Vendidos</th></tr>
        @forelse ($topProducts->filter(fn ($p) => $p->total_sold > 0)->values() as $i => $product)
            <tr><td>{{ $i + 1 }}. {{ $product->name }}</td><td class="n">{{ $product->total_sold }}</td></tr>
        @empty
            <tr><td colspan="2">Nenhuma venda no período.</td></tr>
        @endforelse
    </table>
</body>
</html>
</script>

<script>
    function gerarPdf() {
        const janela = window.open('', '_blank');

        if (!janela) {
            alert('Permita pop-ups para gerar o PDF.');
            return;
        }

        janela.document.write(document.getElementById('relatorio-pdf').innerHTML);
        janela.document.close();
        setTimeout(() => { janela.focus(); janela.print(); }, 400);
    }
</script>
