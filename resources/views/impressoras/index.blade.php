<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impressoras — {{ auth()->user()->store->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
<div class="max-w-3xl mx-auto p-4 space-y-5">

   <div class="flex items-center justify-between">
    <h1 class="text-xl font-bold text-gray-800">🖨️ Impressoras</h1>
    <a href="{{ route('dashboard') }}"
       style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:12px;background:#4f46e5;color:#fff;font-size:14px;font-weight:700;text-decoration:none">
        ← Voltar ao painel
    </a>
</div>
    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg p-3">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg p-3">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg p-3">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    <datalist id="winprinters">
        @foreach ($windowsPrinters as $wp)
            <option value="{{ $wp }}"></option>
        @endforeach
    </datalist>

    {{-- MODO SIMPLES --}}
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h2 class="font-bold text-gray-800">Modo simples: 1 impressora USB</h2>
        <p class="text-xs text-gray-500 mt-1 mb-3">
            Para quem usa uma única impressora ligada por USB. Todos os pedidos saem nela automaticamente.
            Escolha (ou digite) o nome da impressora exatamente como aparece no Windows.
        </p>
        <form method="POST" action="{{ route('impressoras.simples') }}" class="flex gap-2 flex-wrap">
            @csrf
            <input list="winprinters" name="windows_name" required
                   value="{{ old('windows_name', $simples->windows_name ?? '') }}"
                   placeholder="Nome da impressora no Windows"
                   class="flex-1 min-w-[200px] rounded-lg border-gray-300 text-sm">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                {{ $simples ? 'Atualizar' : 'Usar esta impressora' }}
            </button>
        </form>
        @if (empty($windowsPrinters))
            <p class="text-[11px] text-amber-600 mt-2">Não consegui listar as impressoras do Windows. Digite o nome manualmente.</p>
        @endif
    </div>

    {{-- LISTA --}}
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h2 class="font-bold text-gray-800 mb-3">Impressoras cadastradas</h2>

        <div class="space-y-3">
            @forelse ($printers as $printer)
                <div class="border rounded-lg p-3 {{ $printer->active ? 'border-gray-200' : 'border-gray-100 bg-gray-50 opacity-70' }}">
                    <div class="flex justify-between items-start gap-2 flex-wrap">
                        <div>
                            <p class="font-semibold text-gray-800">
                                {{ $printer->name }}
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $printer->active ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-500' }}">
                                    {{ $printer->active ? 'ATIVA' : 'DESATIVADA' }}
                                </span>
                            </p>
                            <p class="text-xs text-gray-500">
                                @if ($printer->connection === 'network')
                                    Rede: {{ $printer->ip }}:{{ $printer->port }}
                                @else
                                    USB: {{ $printer->windows_name }}
                                @endif
                                · {{ $printer->copies }} via(s)
                            </p>
                            <p class="text-xs text-gray-600 mt-1">
                                Imprime:
                                @if ($printer->print_all)
                                    <b>tudo</b>
                                @elseif ($printer->categories->isEmpty())
                                    <b class="text-amber-600">nada (escolha categorias)</b>
                                @else
                                    <b>{{ $printer->categories->pluck('name')->join(', ') }}</b>
                                @endif
                            </p>
                        </div>

                        <div class="flex gap-1.5 flex-wrap">
                            <form method="POST" action="{{ route('impressoras.test', $printer) }}">@csrf
                                <button class="text-xs font-semibold bg-gray-100 hover:bg-gray-200 px-3 py-1.5 rounded-lg">Testar</button>
                            </form>
                            <form method="POST" action="{{ route('impressoras.toggle', $printer) }}">@csrf
                                <button class="text-xs font-semibold bg-gray-100 hover:bg-gray-200 px-3 py-1.5 rounded-lg">
                                    {{ $printer->active ? 'Desativar' : 'Ativar' }}
                                </button>
                            </form>
                            <a href="{{ route('impressoras.index', ['editar' => $printer->id]) }}#form"
                               class="text-xs font-semibold bg-gray-100 hover:bg-gray-200 px-3 py-1.5 rounded-lg">Editar</a>
                            <form method="POST" action="{{ route('impressoras.destroy', $printer) }}"
                                  onsubmit="return confirm('Remover esta impressora?')">
                                @csrf @method('DELETE')
                                <button class="text-xs font-semibold bg-red-50 text-red-600 hover:bg-red-100 px-3 py-1.5 rounded-lg">Excluir</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-400 text-center py-4">
                    Nenhuma impressora cadastrada. Sem impressora ativa, nada é impresso automaticamente.
                </p>
            @endforelse
        </div>
    </div>

    {{-- FORMULARIO --}}
    <div id="form" class="bg-white rounded-xl shadow-sm p-5"
         x-data="{ conn: @js(old('connection', $edit->connection ?? 'usb')), all: @js((bool) old('print_all', $edit->print_all ?? false)) }">

        <div class="flex justify-between items-center mb-3">
            <h2 class="font-bold text-gray-800">{{ $edit ? 'Editar impressora' : 'Adicionar impressora' }}</h2>
            @if ($edit)
                <a href="{{ route('impressoras.index') }}" class="text-xs text-gray-500">Cancelar edição</a>
            @endif
        </div>

        <form method="POST"
              action="{{ $edit ? route('impressoras.update', $edit) : route('impressoras.store') }}"
              class="space-y-3">
            @csrf
            @if ($edit) @method('PUT') @endif

            <div>
                <label class="text-xs font-semibold text-gray-700">Nome (ex: Cozinha, Bar)</label>
                <input type="text" name="name" required value="{{ old('name', $edit->name ?? '') }}"
                       class="mt-1 w-full rounded-lg border-gray-300 text-sm">
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-700">Conexão</label>
                <div class="flex gap-4 mt-1 text-sm">
                    <label class="flex items-center gap-1.5"><input type="radio" name="connection" value="usb" x-model="conn"> USB</label>
                    <label class="flex items-center gap-1.5"><input type="radio" name="connection" value="network" x-model="conn"> Rede (IP)</label>
                </div>
            </div>

            <div x-show="conn === 'usb'">
                <label class="text-xs font-semibold text-gray-700">Nome da impressora no Windows</label>
                <input list="winprinters" type="text" name="windows_name"
                       value="{{ old('windows_name', $edit->windows_name ?? '') }}"
                       class="mt-1 w-full rounded-lg border-gray-300 text-sm">
            </div>

            <div x-show="conn === 'network'" class="grid grid-cols-3 gap-2">
                <div class="col-span-2">
                    <label class="text-xs font-semibold text-gray-700">IP da impressora</label>
                    <input type="text" name="ip" placeholder="192.168.0.50"
                           value="{{ old('ip', $edit->ip ?? '') }}"
                           class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label class="text-xs font-semibold text-gray-700">Porta</label>
                    <input type="number" name="port" value="{{ old('port', $edit->port ?? 9100) }}"
                           class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                </div>
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-700">Largura do papel</label>
                <select name="columns" class="mt-1 rounded-lg border-gray-300 text-sm">
                    <option value="32" @selected((int) old('columns', $edit->columns ?? 32) === 32)>58mm</option>
                    <option value="48" @selected((int) old('columns', $edit->columns ?? 32) === 48)>80mm</option>
                    <option value="42" @selected((int) old('columns', $edit->columns ?? 32) === 42)>80mm (fonte menor)</option>
                </select>
            </div>

            <div>
                <label class="text-xs font-semibold text-gray-700">Número de vias</label>
                <input type="number" name="copies" min="1" max="5" value="{{ old('copies', $edit->copies ?? 1) }}"
                       class="mt-1 w-24 rounded-lg border-gray-300 text-sm">
            </div>

            <div class="border-t pt-3">
                <label class="flex items-center gap-2 text-sm font-semibold text-gray-700">
                    <input type="checkbox" name="print_all" value="1" x-model="all"> Imprime tudo (todas as categorias)
                </label>

                <div x-show="!all" class="mt-2">
                    <p class="text-xs text-gray-500 mb-1.5">Ou escolha as categorias que esta impressora imprime:</p>
                    <div class="grid grid-cols-2 gap-1.5">
                        @php $selected = collect(old('category_ids', $edit ? $edit->categories->pluck('id')->all() : [])); @endphp
                        @foreach ($categories as $cat)
                            <label class="flex items-center gap-2 text-sm border rounded-lg px-2.5 py-1.5">
                                <input type="checkbox" name="category_ids[]" value="{{ $cat->id }}"
                                       @checked($selected->contains($cat->id))>
                                {{ $cat->name }}
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="active" value="1" @checked(old('active', $edit->active ?? true))>
                Impressão automática ativa
            </label>

            <button class="bg-indigo-600 text-white px-5 py-2 rounded-lg text-sm font-semibold">
                {{ $edit ? 'Salvar alterações' : 'Cadastrar impressora' }}
            </button>
        </form>
    </div>

</div>
</body>
</html>
