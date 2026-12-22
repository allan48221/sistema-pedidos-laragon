<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Backup e restauração</h2>
    </x-slot>

    @php
        $dias = [0 => 'Domingo', 1 => 'Segunda-feira', 2 => 'Terça-feira', 3 => 'Quarta-feira', 4 => 'Quinta-feira', 5 => 'Sexta-feira', 6 => 'Sábado'];
        $mb = fn ($bytes) => number_format($bytes / 1048576, 1, ',', '.') . ' MB';
    @endphp

    <div class="py-10 bg-gradient-to-b from-indigo-50/60 via-gray-50 to-gray-50 min-h-screen"
         x-data="{ restaurar: false, arquivo: '', texto: '', busy: false, recem: false }"
         @backup-enviado.window="arquivo = $event.detail.arquivo; texto = ''; recem = true; restaurar = true">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl flex items-center gap-2 text-sm">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error') || $errors->any())
                <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl flex items-start gap-2 text-sm">
                    <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                    <div>
                        @if (session('error')) <p>{{ session('error') }}</p> @endif
                        @foreach ($errors->all() as $erro) <p>{{ $erro }}</p> @endforeach
                    </div>
                </div>
            @endif

            {{-- IMPLANTAR BACKUP DE UM ARQUIVO --}}
            <section class="bg-white rounded-2xl shadow-sm overflow-hidden"
                     x-data="importador('{{ route('admin.backups.upload') }}', '{{ csrf_token() }}')">
                <header class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-green-100 text-green-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Implantar um backup</h3>
                        <p class="text-xs text-gray-500">Reinstalou o sistema? Escolha no seu computador o arquivo .zip do backup.</p>
                    </div>
                </header>

                <div class="p-6 space-y-3">
                    <label class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold cursor-pointer"
                           :class="enviando ? 'bg-gray-200 text-gray-500 pointer-events-none' : 'bg-green-600 text-white hover:bg-green-700'">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z" />
                        </svg>
                        <span x-text="enviando ? 'Enviando...' : 'Escolher arquivo de backup'"></span>
                        <input type="file" accept=".zip,application/zip" class="hidden" @change="enviar($event)">
                    </label>

                    <div x-show="enviando" x-cloak>
                        <div class="h-2 rounded bg-gray-200 overflow-hidden">
                            <div class="h-2 bg-green-600" :style="'width:' + progresso + '%'"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">
                            <span x-text="progresso"></span>% enviado. Não feche esta página até terminar.
                        </p>
                    </div>

                    <p x-show="erro" x-cloak class="text-sm text-red-600" x-text="erro"></p>
                </div>
            </section>

            {{-- AGENDAMENTO --}}
            <section class="bg-white rounded-2xl shadow-sm overflow-hidden">
                <header class="px-6 py-4 border-b border-gray-100 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Backup automático</h3>
                        <p class="text-xs text-gray-500">Escolha a frequência e o horário. Se o computador estiver desligado na hora, o backup sai assim que ele for ligado.</p>
                    </div>
                </header>

                <form action="{{ route('admin.backups.config') }}" method="POST" class="p-6 space-y-5"
                      x-data="{ freq: '{{ old('frequency', $config->frequency) }}' }">
                    @csrf
                    @method('PUT')

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Frequência</label>
                            <select name="frequency" x-model="freq"
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="off">Desligado</option>
                                <option value="daily">Diariamente</option>
                                <option value="weekly">Semanalmente</option>
                                <option value="monthly">Mensalmente</option>
                            </select>
                        </div>

                        <div x-show="freq !== 'off'">
                            <label class="block text-sm font-medium text-gray-700">Horário</label>
                            <input type="time" name="time" value="{{ old('time', $config->time) }}"
                                   class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div x-show="freq === 'weekly'" x-cloak>
                            <label class="block text-sm font-medium text-gray-700">Dia da semana</label>
                            <select name="weekday"
                                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach ($dias as $valor => $nome)
                                    <option value="{{ $valor }}" {{ (int) old('weekday', $config->weekday) === $valor ? 'selected' : '' }}>{{ $nome }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div x-show="freq === 'monthly'" x-cloak>
                            <label class="block text-sm font-medium text-gray-700">Dia do mês (1 a 28)</label>
                            <input type="number" name="month_day" min="1" max="28" value="{{ old('month_day', $config->month_day) }}"
                                   class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div x-show="freq !== 'off'">
                            <label class="block text-sm font-medium text-gray-700">Quantos backups manter</label>
                            <input type="number" name="keep" min="1" max="60" value="{{ old('keep', $config->keep) }}"
                                   class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <p class="text-xs text-gray-400 mt-1">Os mais antigos são apagados sozinhos.</p>
                        </div>
                    </div>

                    @if ($config->last_status)
                        <p class="text-xs text-gray-500">
                            Último backup automático: {{ $config->last_run_at?->format('d/m/Y H:i') }}
                            @if ($config->last_status === 'ok')
                                <span class="text-green-600 font-medium">concluído</span>
                            @elseif ($config->last_status === 'erro')
                                <span class="text-red-600 font-medium">falhou: {{ $config->last_message }}</span>
                            @else
                                <span class="text-amber-600 font-medium">em andamento</span>
                            @endif
                        </p>
                    @endif

                    <div class="flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-indigo-600 text-white px-5 py-2.5 rounded-xl font-semibold text-sm hover:bg-indigo-700">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            Salvar agendamento
                        </button>
                    </div>
                </form>
            </section>

            {{-- LISTA --}}
            <section class="bg-white rounded-2xl shadow-sm overflow-hidden">
                <header class="px-6 py-4 border-b border-gray-100 flex flex-wrap items-center gap-3 justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800">Backups salvos</h3>
                            <p class="text-xs text-gray-500">{{ count($backups) }} arquivo(s), {{ $mb($total) }} no total</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.backups.store') }}" method="POST" @submit="busy = true">
                        @csrf
                        <button type="submit" :disabled="busy"
                                class="inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-xl font-semibold text-sm hover:bg-indigo-700 disabled:opacity-60">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span x-text="busy ? 'Gerando backup...' : 'Fazer backup agora'"></span>
                        </button>
                    </form>
                </header>

                <div class="px-6 py-3 bg-gray-50 border-b border-gray-100 text-xs text-gray-500">
                    Os backups são gravados nesta pasta do computador:
                    <span class="font-mono text-gray-700 break-all">{{ $pasta }}</span>
                </div>

                <div class="divide-y divide-gray-100">
                    @forelse ($backups as $b)
                        <div class="px-6 py-4 flex flex-wrap items-center gap-x-4 gap-y-2">
                            <div class="flex-1 min-w-[220px]">
                                <p class="text-sm font-medium text-gray-800">
                                    {{ $b['data']->format('d/m/Y H:i') }}
                                    @if ($b['tipo'] === 'pre-restauracao')
                                        <span class="ml-2 text-xs font-semibold px-2 py-0.5 rounded bg-amber-100 text-amber-700">Segurança antes de restaurar</span>
                                    @endif
                                </p>
                                <p class="text-xs text-gray-500 break-all">
                                    {{ $b['arquivo'] }} · {{ $mb($b['tamanho']) }}
                                    @if (!empty($b['lojas'])) · {{ implode(', ', $b['lojas']) }} @endif
                                </p>
                            </div>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.backups.download', $b['arquivo']) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gray-300 text-xs font-medium text-gray-700 hover:bg-gray-50">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                    </svg>
                                    Baixar
                                </a>

                                <button type="button" @click="arquivo = '{{ $b['arquivo'] }}'; texto = ''; recem = false; restaurar = true"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-indigo-200 text-xs font-medium text-indigo-700 hover:bg-indigo-50">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                                    </svg>
                                    Restaurar
                                </button>

                                <form action="{{ route('admin.backups.destroy', $b['arquivo']) }}" method="POST"
                                      onsubmit="return confirm('Apagar este backup? Isso não pode ser desfeito.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-red-200 text-xs font-medium text-red-600 hover:bg-red-50">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                        Apagar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-400 text-sm text-center py-10">Nenhum backup ainda. Clique em "Fazer backup agora".</p>
                    @endforelse
                </div>
            </section>

            <a href="{{ route('admin.dashboard') }}" class="inline-block text-sm text-gray-500 hover:text-gray-700">&larr; Voltar ao painel</a>
        </div>

        {{-- CONFIRMAR RESTAURAÇÃO --}}
        <div x-show="restaurar" x-cloak style="position:fixed;inset:0;background:rgba(17,24,39,.55);z-index:50;overflow-y:auto;">
            <div class="min-h-full flex items-center justify-center p-4">
                <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6"
                     @click.outside="restaurar = false; if (recem) location.reload()">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 rounded-full bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                        </div>
                        <h3 class="font-semibold text-gray-800">Restaurar este backup?</h3>
                    </div>

                    <p class="text-sm text-gray-600">
                        Todos os dados e imagens atuais serão <strong>substituídos</strong> pelos do backup
                        <span class="font-mono text-xs break-all" x-text="arquivo"></span>,
                        inclusive os usuários (o seu também). Antes, o sistema guarda um backup de segurança do estado atual.
                        Depois de restaurar, você precisará entrar de novo.
                    </p>

                    <form method="POST"
                          :action="'{{ route('admin.backups.restore', ['arquivo' => '__ARQ__']) }}'.replace('__ARQ__', arquivo)"
                          @submit="busy = true" class="mt-4 space-y-3">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Digite <span class="font-mono">RESTAURAR</span> para confirmar</label>
                            <input type="text" name="confirmacao" x-model="texto" autocomplete="off"
                                   class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm text-sm focus:border-red-500 focus:ring-red-500">
                        </div>

                        <div class="flex justify-end gap-2 pt-1">
                            <button type="button" @click="restaurar = false; if (recem) location.reload()"
                                    class="px-4 py-2 rounded-xl border border-gray-300 text-sm text-gray-600 hover:bg-gray-50">Cancelar</button>
                            <button type="submit" :disabled="texto !== 'RESTAURAR' || busy"
                                    class="px-4 py-2 rounded-xl bg-red-600 text-white text-sm font-semibold hover:bg-red-700 disabled:opacity-50">
                                <span x-text="busy ? 'Restaurando...' : 'Restaurar agora'"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function importador(url, token) {
            return {
                enviando: false,
                progresso: 0,
                erro: '',

                async enviar(event) {
                    const arquivo = event.target.files[0];
                    event.target.value = '';

                    if (!arquivo) return;

                    if (!arquivo.name.toLowerCase().endsWith('.zip')) {
                        this.erro = 'Escolha o arquivo .zip do backup.';
                        return;
                    }

                    this.erro = '';
                    this.enviando = true;
                    this.progresso = 0;

                    const tamanhoParte = 1024 * 1024; // 1 MB por vez
                    const total = Math.max(1, Math.ceil(arquivo.size / tamanhoParte));
                    const id = Array.from(crypto.getRandomValues(new Uint8Array(12)))
                        .map(b => b.toString(16).padStart(2, '0')).join('');

                    try {
                        for (let i = 0; i < total; i++) {
                            const dados = new FormData();
                            dados.append('upload_id', id);
                            dados.append('indice', i);
                            dados.append('total', total);
                            dados.append('nome', arquivo.name);
                            dados.append('parte', arquivo.slice(i * tamanhoParte, (i + 1) * tamanhoParte), 'parte.bin');

                            const resp = await fetch(url, {
                                method: 'POST',
                                headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                                body: dados,
                            });

                            const json = await resp.json().catch(() => ({}));

                            if (!resp.ok || !json.ok) {
                                throw new Error(
                                    json.mensagem
                                    || (json.errors ? Object.values(json.errors).flat().join(' ') : null)
                                    || json.message
                                    || 'Falha no envio do arquivo.'
                                );
                            }

                            this.progresso = Math.round(((i + 1) / total) * 100);

                            if (json.concluido) {
                                this.$dispatch('backup-enviado', { arquivo: json.arquivo });
                            }
                        }
                    } catch (e) {
                        this.erro = e.message;
                    } finally {
                        this.enviando = false;
                    }
                },
            };
        }
    </script>
</x-app-layout>