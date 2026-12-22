<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Localização e zonas de entrega</h2>
</x-slot>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

@php
    // Cada zona agora carrega seu próprio tipo (circle|polygon), seu próprio
    // centro (quando circle) e sua própria lista de pontos (quando polygon).
    // Ajuste os nomes das colunas ($z->type, $z->center_latitude, etc.)
    // conforme o seu model/migration.
        $zonesForJs = $zones->map(fn ($z) => [
        'color'          => $z->color,
        'type'           => $z->type ?? 'circle', // 'circle' | 'polygon'
        'radius_km'      => $z->radius_meters ? (float) $z->radius_meters / 1000 : 2,
        'center_lat'     => $z->center_latitude ?? null,
        'center_lng'     => $z->center_longitude ?? null,
        'points'         => $z->points ?? [], // já vem como array por causa do cast no model
        'fee'            => (float) $z->fee,
        'free_shipping'  => $z->free_shipping,
        'estimated_time_min' => $z->estimated_time_min,
        'estimated_time_max' => $z->estimated_time_max,
    ]);
@endphp

<div class="py-12" x-data="deliveryZonesMap()" x-init="initMap()">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

        @if (session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
        @endif

        @error('latitude') <div class="mb-4 p-3 bg-red-100 text-red-700 rounded text-sm">{{ $message }}</div> @enderror

        <form action="{{ route('lojista.delivery-fee.update') }}" method="POST" @submit="prepareSubmit" class="bg-white shadow rounded-lg p-6 space-y-6">
            @csrf
            @method('PUT')

            <input type="hidden" name="latitude" x-ref="latInput">
            <input type="hidden" name="longitude" x-ref="lngInput">

            <div>
                <p class="text-sm font-medium text-gray-700 mb-1">1. Marque a localização da sua loja</p>
                <p class="text-xs text-gray-400 mb-3">Arraste o marcador preto até o endereço exato da loja no mapa.</p>
                <div id="delivery-map" style="height: 420px;" class="rounded-lg border"></div>
                <div class="mt-4">
    <p class="text-sm font-medium text-gray-700">Endereço da loja</p>
    <p class="text-xs text-gray-400 mb-2">O cliente vê este endereço nos pedidos de retirada. Sem número, digite S/N.</p>
    <div style="display:grid;grid-template-columns:minmax(0,2fr) minmax(0,1fr);gap:12px">
        <div>
            <label for="address_street" class="block text-xs text-gray-600 mb-1">Rua</label>
            <input type="text" id="address_street" name="address_street" maxlength="120" required
                value="{{ old('address_street', $store->address_street) }}" placeholder="Ex: Rua das Flores"
                class="w-full rounded-md border-gray-300 shadow-sm text-sm">
            @error('address_street') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="address_number" class="block text-xs text-gray-600 mb-1">Número</label>
            <input type="text" id="address_number" name="address_number" maxlength="20" required
                value="{{ old('address_number', $store->address_number) }}" placeholder="Ex: 123"
                class="w-full rounded-md border-gray-300 shadow-sm text-sm">
            @error('address_number') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="address_district" class="block text-xs text-gray-600 mb-1">Bairro</label>
            <input type="text" id="address_district" name="address_district" maxlength="60" required
                value="{{ old('address_district', $store->address_district) }}" placeholder="Ex: Centro"
                class="w-full rounded-md border-gray-300 shadow-sm text-sm">
            @error('address_district') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="address_city" class="block text-xs text-gray-600 mb-1">Cidade</label>
            <input type="text" id="address_city" name="address_city" maxlength="60" required
                value="{{ old('address_city', $store->address_city) }}" placeholder="Ex: Belém - PA"
                class="w-full rounded-md border-gray-300 shadow-sm text-sm">
            @error('address_city') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>
</div>

            

            <div>
                <div class="flex items-center justify-between mb-1">
                    <p class="text-sm font-medium text-gray-700">2. Configure as zonas de entrega</p>
                    <div class="flex items-center gap-1">
                        <button type="button" @click="undo()" :disabled="historyIndex <= 0"
                            class="w-8 h-8 flex items-center justify-center rounded border text-gray-600 disabled:opacity-30 disabled:cursor-not-allowed hover:bg-gray-50"
                            title="Desfazer última alteração">
                            ←
                        </button>
                        <button type="button" @click="redo()" :disabled="historyIndex >= history.length - 1"
                            class="w-8 h-8 flex items-center justify-center rounded border text-gray-600 disabled:opacity-30 disabled:cursor-not-allowed hover:bg-gray-50"
                            title="Refazer alteração">
                            →
                        </button>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mb-3">
                    Cada zona é independente e fica <strong>fixa por padrão</strong>. Clique em
                    <strong>"Editar"</strong> na zona desejada para destravá-la: aí sim você pode
                    arrastar o círculo pra qualquer lugar do mapa, ou — se for polígono — clicar no
                    mapa pra ir marcando os pontos até fechar a área. Clique em "Concluir edição" quando terminar.
                    Se as áreas se sobrepuserem, vale a zona mais específica. Use as setinhas acima para
                    desfazer/refazer qualquer alteração.
                </p>

                <div class="space-y-3">
                    <template x-for="(zone, index) in zones" :key="index">
                        <div class="border rounded-lg p-3 space-y-2"
                             :class="editingZone === index ? 'ring-2 ring-indigo-400' : ''">

                            <div class="flex items-center gap-2 flex-wrap">
                                <select :name="`zones[${index}][color]`" x-model="zone.color" @change="commit()"
                                    class="rounded-md border-gray-300 shadow-sm text-sm">
                                    <option value="#3B82F6">🔵 Azul</option>
                                    <option value="#22C55E">🟢 Verde</option>
                                    <option value="#EAB308">🟡 Amarelo</option>
                                    <option value="#EF4444">🔴 Vermelho</option>
                                    <option value="#A855F7">🟣 Roxo</option>
                                    <option value="#F97316">🟠 Laranja</option>
                                </select>

                                <select :name="`zones[${index}][type]`" x-model="zone.type" @change="onTypeChange(index)"
                                    class="rounded-md border-gray-300 shadow-sm text-sm">
                                    <option value="circle">⚪ Círculo (raio)</option>
                                    <option value="polygon">✏️ Área livre (clique no mapa)</option>
                                </select>

                                <template x-if="zone.type === 'circle'">
                                    <div class="flex items-center gap-1">
                                        <input type="number" step="0.1" min="0.1" x-model.number="zone.radius_km"
                                            @input="renderAll()" @change="commit()"
                                            class="w-20 rounded-md border-gray-300 shadow-sm text-sm">
                                        <span class="text-xs text-gray-500">km</span>
                                    </div>
                                </template>

                                <div class="flex items-center gap-1">
                                    <span class="text-xs text-gray-500">R$</span>
                                    <input type="number" step="0.01" min="0" :name="`zones[${index}][fee]`"
                                        x-model="zone.fee" :readonly="zone.free_shipping" @change="snapshot()"
                                        class="w-20 rounded-md border-gray-300 shadow-sm text-sm"
                                        :class="zone.free_shipping ? 'bg-gray-100 text-gray-400' : ''">
                                </div>

                                                              <label class="flex items-center gap-1 text-xs text-gray-600 whitespace-nowrap">
                                    <input type="checkbox" :name="`zones[${index}][free_shipping]`" value="1"
                                        x-model="zone.free_shipping" @change="if (zone.free_shipping) zone.fee = 0; snapshot()">
                                    Grátis
                                </label>

                                <div class="flex items-center gap-1 text-xs text-gray-500 whitespace-nowrap">
                                    <span>⏱</span>
                                    <input type="number" min="1" max="999" placeholder="Mín" :name="`zones[${index}][estimated_time_min]`"
                                        x-model.number="zone.estimated_time_min" @change="snapshot()"
                                        class="w-14 rounded-md border-gray-300 shadow-sm text-xs py-1 px-1.5">
                                    <span>–</span>
                                    <input type="number" min="1" max="999" placeholder="Máx" :name="`zones[${index}][estimated_time_max]`"
                                        x-model.number="zone.estimated_time_max" @change="snapshot()"
                                        class="w-14 rounded-md border-gray-300 shadow-sm text-xs py-1 px-1.5">
                                    <span>min</span>
                                </div>

                                <button type="button" @click="removeZone(index)" class="text-red-500 text-sm ml-auto">✕</button>
                            </div>

                            <template x-if="zone.type === 'circle'">
                                <div class="flex items-center gap-2 text-xs">
                                    <button type="button"
                                        @click="toggleEdit(index)"
                                        class="px-2 py-1 rounded border text-xs font-medium"
                                        :class="editingZone === index ? 'bg-indigo-600 text-white border-indigo-600' : 'text-indigo-600 border-indigo-300'">
                                        <span x-text="editingZone === index ? 'Concluir edição' : 'Editar posição'"></span>
                                    </button>
                                    <span class="text-gray-400" x-show="editingZone !== index">Arraste o marcador colorido para mover · clique em Editar para destravar</span>
                                    <span class="text-indigo-500" x-show="editingZone === index">Arraste o marcador no mapa para posicionar</span>
                                </div>
                            </template>

                            <template x-if="zone.type === 'polygon'">
                                <div class="flex items-center gap-2 text-xs flex-wrap">
                                    <button type="button"
                                        @click="toggleEdit(index)"
                                        class="px-2 py-1 rounded border text-xs font-medium"
                                        :class="editingZone === index ? 'bg-indigo-600 text-white border-indigo-600' : 'text-indigo-600 border-indigo-300'">
                                        <span x-text="editingZone === index ? 'Concluir edição' : (zone.points.length ? 'Editar pontos' : 'Desenhar no mapa')"></span>
                                    </button>
                                    <button type="button" @click="clearPoints(index)" class="text-gray-500 underline">
                                        Limpar pontos
                                    </button>
                                    <span class="text-gray-400" x-text="`${zone.points.length} ponto(s)`"></span>
                                </div>
                            </template>

                            <!-- Campos ocultos enviados no submit -->
                            <input type="hidden" :name="`zones[${index}][radius_meters]`"
                                :value="Math.round((zone.radius_km || 0) * 1000)">
                            <input type="hidden" :name="`zones[${index}][center_lat]`" :value="zone.center_lat">
                            <input type="hidden" :name="`zones[${index}][center_lng]`" :value="zone.center_lng">
                            <input type="hidden" :name="`zones[${index}][points]`" :value="JSON.stringify(zone.points)">
                        </div>
                    </template>

                    <button type="button" @click="addZone()" class="text-indigo-600 text-sm font-medium">
                        + Adicionar zona
                    </button>

                    <template x-if="zones.length === 0">
                        <p class="text-gray-400 text-sm">Nenhuma zona cadastrada ainda.</p>
                    </template>

                    @error('zones') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t">
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                    Salvar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function deliveryZonesMap() {
        return {
            map: null,
            storeMarker: null,

            // Camadas leaflet de cada zona, indexadas pelo índice da zona
            // { shape: L.Circle|L.Polygon|null, centerMarker: L.Marker|null, vertexMarkers: L.Marker[] }
            zoneLayers: {},

            // índice da zona que está destravada para edição no mapa (só uma por vez)
            editingZone: null,

            // histórico de desfazer/refazer: cada item é um "retrato" (JSON) do
            // array de zonas inteiro, em algum momento
            history: [],
            historyIndex: -1,

            colorOptions: [
                { hex: '#3B82F6', label: '🔵 Azul' },
                { hex: '#22C55E', label: '🟢 Verde' },
                { hex: '#EAB308', label: '🟡 Amarelo' },
                { hex: '#EF4444', label: '🔴 Vermelho' },
                { hex: '#A855F7', label: '🟣 Roxo' },
                { hex: '#F97316', label: '🟠 Laranja' },
            ],

            zones: @json($zonesForJs),

            initMap() {
                const initialLat = {{ $store->latitude ?? -1.4558 }};
                const initialLng = {{ $store->longitude ?? -48.4902 }};

                this.map = L.map('delivery-map').setView([initialLat, initialLng], 13);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors',
                }).addTo(this.map);

                // marcador da loja (preto), separado das zonas
                this.storeMarker = L.marker([initialLat, initialLng], {
                    draggable: true,
                    icon: L.divIcon({
                        className: '',
                        html: '<div style="width:16px;height:16px;border-radius:50%;background:#111827;border:2px solid white;box-shadow:0 0 0 1px #111827;"></div>',
                        iconSize: [16, 16],
                        iconAnchor: [8, 8],
                    }),
                }).addTo(this.map);

                // preenche o centro de zonas círculo que ainda não têm centro salvo
                this.zones.forEach(zone => {
                    if (zone.type === 'circle' && (zone.center_lat === null || zone.center_lng === null)) {
                        zone.center_lat = initialLat;
                        zone.center_lng = initialLng;
                    }
                });

                // clique no mapa: só faz algo se alguma zona estiver em modo de desenho
                this.map.on('click', (e) => this.onMapClick(e));

                this.$nextTick(() => {
                    this.renderAll();
                    this.snapshot(); // primeiro estado do histórico = como a página carregou
                });
            },

            // Salva o estado atual das zonas no histórico (pra desfazer/refazer depois)
            snapshot() {
                // se o usuário desfez algumas ações e agora fez uma alteração nova,
                // descarta o "futuro" antigo que não faz mais sentido
                this.history = this.history.slice(0, this.historyIndex + 1);
                this.history.push(JSON.stringify(this.zones));
                this.historyIndex = this.history.length - 1;

                // limita o histórico pra não crescer pra sempre
                if (this.history.length > 60) {
                    this.history.shift();
                    this.historyIndex--;
                }
            },

            // Atalho: redesenha o mapa E registra o estado atual no histórico.
            // Usar isso (em vez de renderAll() sozinho) sempre que uma ação do
            // usuário deve poder ser desfeita.
            commit() {
                this.renderAll();
                this.snapshot();
            },

            undo() {
                if (this.historyIndex <= 0) return;
                this.historyIndex--;
                this.zones = JSON.parse(this.history[this.historyIndex]);
                this.editingZone = null;
                this.updateDrawUiState();
                this.renderAll();
            },

            redo() {
                if (this.historyIndex >= this.history.length - 1) return;
                this.historyIndex++;
                this.zones = JSON.parse(this.history[this.historyIndex]);
                this.editingZone = null;
                this.updateDrawUiState();
                this.renderAll();
            },

            // liga/desliga o cursor de "modo edição" e trava o marcador da loja,
            // pra ele não capturar o clique/arrasto no lugar do mapa
            updateDrawUiState() {
                const editing = this.editingZone !== null;

                this.map.getContainer().style.cursor = editing ? 'crosshair' : '';

                if (editing) {
                    this.storeMarker.dragging.disable();
                } else {
                    this.storeMarker.dragging.enable();
                }
            },

            markerIcon(color, size = 14) {
                return L.divIcon({
                    className: '',
                    html: `<div style="width:${size}px;height:${size}px;border-radius:50%;background:${color};border:2px solid white;box-shadow:0 0 2px rgba(0,0,0,.5);"></div>`,
                    iconSize: [size, size],
                    iconAnchor: [size / 2, size / 2],
                });
            },

                      addZone() {
                const center = this.storeMarker.getLatLng();
                this.zones.push({
                    color: '#3B82F6',
                    type: 'circle',
                    radius_km: 2,
                    center_lat: center.lat,
                    center_lng: center.lng,
                    points: [],
                    fee: 0,
                    free_shipping: false,
                    estimated_time_min: null,
                    estimated_time_max: null,
                });
                this.$nextTick(() => this.commit());
            },

            removeZone(index) {
                if (this.editingZone === index) this.editingZone = null;
                this.zones.splice(index, 1);
                this.commit();
            },

            onTypeChange(index) {
                const zone = this.zones[index];
                if (zone.type === 'circle' && (zone.center_lat === null || zone.center_lng === null)) {
                    const center = this.storeMarker.getLatLng();
                    zone.center_lat = center.lat;
                    zone.center_lng = center.lng;
                }
                this.commit();
            },

            toggleEdit(index) {
                this.editingZone = this.editingZone === index ? null : index;
                this.updateDrawUiState();
                this.renderAll();
            },

            clearPoints(index) {
                this.zones[index].points = [];
                this.commit();
            },

            onMapClick(e) {
                if (this.editingZone === null) return;
                const zone = this.zones[this.editingZone];
                if (!zone || zone.type !== 'polygon') return;

                // ignora cliques muito rápidos em sequência (< 150ms) — geralmente é
                // um clique-arrasto acidental sendo lido como vários cliques
                const now = Date.now();
                if (this._lastClickAt && (now - this._lastClickAt) < 150) return;
                this._lastClickAt = now;

                zone.points.push([e.latlng.lat, e.latlng.lng]);
                this.commit();
            },

            // Remove todas as camadas leaflet e redesenha tudo a partir do estado atual
            renderAll() {
                Object.values(this.zoneLayers).forEach(layer => {
                    if (layer.shape) this.map.removeLayer(layer.shape);
                    if (layer.centerMarker) this.map.removeLayer(layer.centerMarker);
                    (layer.vertexMarkers || []).forEach(m => this.map.removeLayer(m));
                });
                this.zoneLayers = {};

                this.zones.forEach((zone, index) => this.renderZone(index));
            },

            renderZone(index) {
                const zone = this.zones[index];
                const entry = { shape: null, centerMarker: null, vertexMarkers: [] };

                // por padrão TODA zona fica fixa (não arrasta, não recebe clique).
                // Só a zona que estiver em edição (editingZone) fica interativa.
                const allowInteraction = this.editingZone === index;

                if (zone.type === 'circle') {
                    if (zone.center_lat === null || zone.center_lng === null) {
                        const c = this.storeMarker.getLatLng();
                        zone.center_lat = c.lat;
                        zone.center_lng = c.lng;
                    }

                    const center = [zone.center_lat, zone.center_lng];

                    entry.shape = L.circle(center, {
                        radius: (zone.radius_km || 0) * 1000,
                        color: zone.color,
                        fillColor: zone.color,
                        fillOpacity: 0.2,
                        interactive: allowInteraction,
                    }).addTo(this.map);

                    // marcador arrastável independente = move só essa zona
                    entry.centerMarker = L.marker(center, {
                        draggable: allowInteraction,
                        interactive: allowInteraction,
                        icon: this.markerIcon(zone.color, 16),
                    }).addTo(this.map);

                    entry.centerMarker.on('drag', (e) => {
                        const pos = e.target.getLatLng();
                        entry.shape.setLatLng(pos);
                    });

                    entry.centerMarker.on('dragend', (e) => {
                        const pos = e.target.getLatLng();
                        zone.center_lat = pos.lat;
                        zone.center_lng = pos.lng;
                        this.snapshot();
                    });
                }

                if (zone.type === 'polygon') {
                    // blindagem: garante que points é sempre um array de pares [lat,lng] válidos.
                    // Isso evita que uma zona salva com dado corrompido derrube a tela inteira.
                    let safePoints = [];
                    if (Array.isArray(zone.points)) {
                        safePoints = zone.points.filter(p =>
                            Array.isArray(p) && p.length === 2 &&
                            typeof p[0] === 'number' && typeof p[1] === 'number'
                        );
                    } else if (typeof zone.points === 'string') {
                        // caso venha uma string JSON por engano, tenta recuperar
                        try {
                            const parsed = JSON.parse(zone.points);
                            if (Array.isArray(parsed)) {
                                safePoints = parsed.filter(p => Array.isArray(p) && p.length === 2);
                            }
                        } catch (e) {
                            safePoints = [];
                        }
                    }
                    zone.points = safePoints;
                }

                if (zone.type === 'polygon' && zone.points.length > 0) {
                    if (zone.points.length >= 3) {
                        entry.shape = L.polygon(zone.points, {
                            color: zone.color,
                            fillColor: zone.color,
                            fillOpacity: 0.2,
                            interactive: allowInteraction,
                        }).addTo(this.map);
                    } else {
                        // menos de 3 pontos: mostra como linha, ainda não fecha área
                        entry.shape = L.polyline(zone.points, {
                            color: zone.color,
                            dashArray: '4',
                            interactive: allowInteraction,
                        }).addTo(this.map);
                    }

                    zone.points.forEach((pt, vIndex) => {
                        const vertex = L.marker(pt, {
                            draggable: allowInteraction,
                            interactive: allowInteraction,
                            icon: this.markerIcon(zone.color, 10),
                        }).addTo(this.map);

                        vertex.on('drag', (e) => {
                            const pos = e.target.getLatLng();
                            zone.points[vIndex] = [pos.lat, pos.lng];
                            const latlngs = zone.points;
                            if (entry.shape) entry.shape.setLatLngs(latlngs);
                        });

                        vertex.on('dragend', () => this.snapshot());

                        entry.vertexMarkers.push(vertex);
                    });
                }

                this.zoneLayers[index] = entry;
            },

            prepareSubmit() {
                const pos = this.storeMarker.getLatLng();
                this.$refs.latInput.value = pos.lat;
                this.$refs.lngInput.value = pos.lng;
            },
        };
    }
</script>

</x-app-layout>