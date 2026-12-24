<?php

namespace App\Http\Controllers;

use App\Models\Printer;
use App\Services\ActivityLogger;
use App\Services\PrinterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ImpressoraController extends Controller
{
    private function guard(): void
    {
        abort_unless(auth()->user()->role === 'lojista', 403);
    }

    private function own(Printer $printer): void
    {
        $this->guard();
        abort_if($printer->store_id !== auth()->user()->store_id, 403);
    }

    public function index(Request $request, PrinterService $service): View
    {
        $this->guard();

        $store = auth()->user()->store;

        $printers = Printer::with('categories')
            ->where('store_id', $store->id)
            ->orderBy('name')
            ->get();

        $categories = $store->categories()->orderBy('order')->get();
        $windowsPrinters = $service->windowsPrinters();

        $edit = $request->filled('editar')
            ? $printers->firstWhere('id', (int) $request->query('editar'))
            : null;

        $simples = $printers->first(fn ($p) => $p->connection === 'usb' && $p->name === 'Impressora USB');

        return view('impressoras.index', compact('printers', 'categories', 'windowsPrinters', 'edit', 'simples'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->guard();

        [$data, $categoryIds] = $this->payload($request);

        $printer = Printer::create($data + ['store_id' => auth()->user()->store_id]);
        $printer->categories()->sync($categoryIds);

        $this->log('printer_created', "Cadastrou a impressora \"{$printer->name}\"");

        return redirect()->route('impressoras.index')->with('success', 'Impressora cadastrada.');
    }

    public function update(Request $request, Printer $printer): RedirectResponse
    {
        $this->own($printer);

        [$data, $categoryIds] = $this->payload($request);

        $antes = $this->retrato($printer);

        $printer->update($data);
        $printer->categories()->sync($categoryIds);

        $depois = $this->retrato($printer);

        $mudancas = [];

        foreach ($depois as $campo => $valor) {
            if ($antes[$campo] !== $valor) {
                $mudancas[] = "{$campo}: {$antes[$campo]} → {$valor}";
            }
        }

        if ($mudancas) {
            $this->log('printer_updated', "Editou a impressora \"{$antes['nome']}\" (" . implode('; ', $mudancas) . ')');
        }

        return redirect()->route('impressoras.index')->with('success', 'Impressora atualizada.');
    }

    public function toggle(Printer $printer): RedirectResponse
    {
        $this->own($printer);

        $printer->update(['active' => !$printer->active]);

        $acao = $printer->active ? 'Ativou' : 'Desativou';
        $this->log('printer_updated', "{$acao} a impressora \"{$printer->name}\"");

        return back()->with('success', $printer->active ? 'Impressora ativada.' : 'Impressora desativada (nao imprime mais automatico).');
    }

    public function destroy(Printer $printer): RedirectResponse
    {
        $this->own($printer);

        $nome = $printer->name;

        $printer->delete();

        $this->log('printer_deleted', "Excluiu a impressora \"{$nome}\"");

        return redirect()->route('impressoras.index')->with('success', 'Impressora removida.');
    }

    public function test(Printer $printer, PrinterService $service): RedirectResponse
    {
        $this->own($printer);

        try {
            $service->printTest($printer);
        } catch (Throwable $e) {
            return back()->with('error', "Falha ao imprimir em \"{$printer->name}\": " . $e->getMessage());
        }

        return back()->with('success', "Teste enviado para \"{$printer->name}\".");
    }

    /** Modo simples: uma unica impressora USB que imprime tudo. */
    public function simple(Request $request): RedirectResponse
    {
        $this->guard();

        $request->validate(['windows_name' => ['required', 'string', 'max:150']]);

        $storeId = auth()->user()->store_id;

        $printer = Printer::updateOrCreate(
            ['store_id' => $storeId, 'name' => 'Impressora USB'],
            [
                'connection' => 'usb',
                'windows_name' => trim($request->input('windows_name')),
                'ip' => null,
                'port' => 9100,
                'copies' => 1,
                'print_all' => true,
                'active' => true,
            ]
        );

        $printer->categories()->sync([]);

        $desativadas = Printer::where('store_id', $storeId)
            ->where('id', '!=', $printer->id)
            ->where('active', true)
            ->update(['active' => false]);

        $extra = $desativadas ? " e desativou {$desativadas} outra(s) impressora(s)" : '';
        $this->log('printer_updated', "Usou o modo simples com a impressora \"{$printer->windows_name}\"{$extra}");

        return redirect()->route('impressoras.index')
            ->with('success', 'Pronto! Todos os pedidos serao impressos automaticamente nessa impressora USB. Use "Testar" para conferir.');
    }

    private function log(string $acao, string $descricao): void
    {
        ActivityLogger::log($acao, Str::limit($descricao, 250));
    }

    // "Retrato" da impressora, para comparar antes e depois
    private function retrato(Printer $printer): array
    {
        $categorias = $printer->categories()->get()->pluck('name')->sort()->join(', ');

        return [
            'nome' => (string) $printer->name,
            'conexão' => $printer->connection === 'network' ? 'Rede' : 'USB',
            'nome no Windows' => $printer->windows_name ?: 'vazio',
            'IP' => $printer->ip ?: 'vazio',
            'porta' => (string) $printer->port,
            'vias' => (string) $printer->copies,
            'colunas' => (string) $printer->columns,
            'imprime' => $printer->print_all ? 'tudo' : ($categorias ?: 'nada'),
            'ativa' => $printer->active ? 'sim' : 'não',
        ];
    }

    private function payload(Request $request): array
    {
        $v = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'connection' => ['required', 'in:usb,network'],
            'windows_name' => ['required_if:connection,usb', 'nullable', 'string', 'max:150'],
            'ip' => ['required_if:connection,network', 'nullable', 'string', 'max:100'],
            'port' => ['nullable', 'integer', 'between:1,65535'],
            'copies' => ['required', 'integer', 'between:1,5'],
            'columns' => ['required', 'in:32,42,48'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer'],
        ]);

        $isUsb = $v['connection'] === 'usb';
        $printAll = $request->boolean('print_all');

        $categoryIds = $printAll
            ? []
            : auth()->user()->store->categories()
                ->whereIn('id', $v['category_ids'] ?? [])
                ->pluck('id')
                ->all();

        return [[
            'name' => $v['name'],
            'connection' => $v['connection'],
            'windows_name' => $isUsb ? trim($v['windows_name']) : null,
            'ip' => $isUsb ? null : trim($v['ip']),
            'port' => $v['port'] ?? 9100,
            'copies' => $v['copies'],
            'columns' => (int) $v['columns'],
            'print_all' => $printAll,
            'active' => $request->boolean('active'),
        ], $categoryIds];
    }
}