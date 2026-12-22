<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Acompanhar Pedido — {{ $order->store->name }}</title>
    <script>
        window.APP_CONFIG = {
            reverbKey: @json(config('reverb.apps.apps.0.key')),
            reverbHost: @json(config('reverb_public.host')),
            reverbPort: {{ (int) config('reverb_public.port') }},
            reverbScheme: @json(config('reverb_public.scheme')),
        };
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap">

@php
    $isPickup  = $order->type === 'pickup';
    $status    = $order->status;
    $cancelado = $status === 'cancelado';
    $onTheWay  = !$isPickup && $status === 'saiu_para_entrega';
    $ativo     = in_array($status, ['recebido', 'em_preparo', 'pronto', 'saiu_para_entrega']);
    $money     = fn ($v) => 'R$ ' . number_format((float) $v, 2, ',', '.');

    $steps = $isPickup
        ? ['recebido' => 'Recebido', 'em_preparo' => 'Em preparo', 'pronto' => 'Pronto', 'entregue' => 'Retirado']
        : ['recebido' => 'Pedido recebido', 'em_preparo' => 'Em preparo', 'pronto' => 'Pronto', 'saiu_para_entrega' => 'Saiu para entrega', 'entregue' => 'Entregue'];
    $current = (int) array_search($status, array_keys($steps));

    // Previsões
    $eta = null;
    if ($isPickup && $order->pickup_time_min) {
        $eta = $order->created_at->copy()->addMinutes($order->pickup_time_max ?? $order->pickup_time_min);
    } elseif (!$isPickup && $deliveryZone && $deliveryZone->estimated_time_min) {
        $eta = $order->created_at->copy()->addMinutes($deliveryZone->estimated_time_max ?? $deliveryZone->estimated_time_min);
    }

    // Textos do topo
    [$titulo, $subtitulo] = match (true) {
        $cancelado               => ['Pedido cancelado', $order->cancellation_reason ?: 'Fale com a loja se tiver dúvidas'],
        $status === 'recebido'   => ['Recebemos o seu pedido', 'Aguardando a cozinha confirmar'],
        $status === 'em_preparo' => $isPickup
            ? ['Estamos preparando', 'Avisamos aqui quando ficar pronto']
            : ['Seu pedido está sendo preparado', 'A cozinha já colocou a mão na massa'],
        $status === 'pronto'     => $isPickup
            ? ['Está pronto!', 'Pode vir retirar no balcão']
            : ['Seu pedido está pronto', 'Aguardando o entregador'],
        default                  => $isPickup
            ? ['Pedido retirado', 'Obrigado e bom apetite!']
            : ['Pedido entregue', 'Obrigado e bom apetite!'],
    };

    // Aviso de pagamento
    $formas = ['dinheiro' => 'dinheiro', 'credito' => 'cartão de crédito', 'debito' => 'cartão de débito', 'pix' => 'Pix'];
    $aviso = null;
    $avisoOk = false;
    if (!$cancelado) {
        if ($order->payment_status === 'confirmado') {
            $aviso = 'Pagamento confirmado';
            $avisoOk = true;
        } elseif ($order->payment_status === 'pagamento_na_entrega') {
            if ($isPickup) {
                $aviso = 'Pagamento na retirada';
            } elseif ($order->payment_method === 'dinheiro') {
                $aviso = 'Pagamento na entrega: deixe ' . $money($order->total) . ' separado.';
                if ($order->change_for) {
                    $aviso = 'Pagamento na entrega: troco para ' . $money($order->change_for) . '.';
                }
            } else {
                $aviso = 'Pagamento na entrega: ' . $money($order->total) . ' em ' . ($formas[$order->payment_method] ?? 'cartão') . '.';
            }
        } else {
            $aviso = 'Aguardando a confirmação do pagamento';
        }
    }

@endphp

   <style>
        *{box-sizing:border-box}
        body{margin:0;background:{{ $onTheWay ? '#fff' : ($isPickup && !$cancelado ? '#eef3fb' : '#f3f4f8') }};font-family:'Plus Jakarta Sans',sans-serif;color:#111827}
        [x-cloak]{display:none!important}
        h1{margin:0;font-weight:800;line-height:1.2}
        .page{max-width:430px;margin:0 auto;min-height:100vh;padding-bottom:28px}
        .row{display:flex;justify-content:space-between;align-items:center;gap:12px}
        .pill{padding:6px 12px;border-radius:99px;font-weight:600;background:rgba(255,255,255,.16)}
        .muted{color:#6b7280;font-size:13px}
        .card{zoom:.9;margin:16px 16px 0;background:#fff;border-radius:24px;padding:20px}
        .warn{border-radius:14px;padding:12px 14px;font-size:14px;font-weight:600;background:#fef3c7;color:#92400e}
        .warn.ok{background:#dbe6f9;color:#065f46}
        .btn{width:100%;min-height:54px;border:0;border-radius:18px;background:#1e408c;color:#fff;font:800 15px 'Plus Jakarta Sans',sans-serif;display:flex;align-items:center;justify-content:center;gap:10px;cursor:pointer;text-decoration:none;position:relative}
        .btn.teal{background:#1e408c}
        .btn.outline{background:#fff;color:#1e408c;border:2px solid #1e408c}
        .hero ~ div .btn{zoom:.9}
        .dot{position:absolute;top:-4px;right:-4px;width:14px;height:14px;border-radius:99px;background:#ef4444;border:2px solid #fff}

        /* Delivery: topo */
       .hero{zoom:.80;background:linear-gradient(160deg,#312e81,#1e408c 70%,#2a56b8);color:#fff;padding:24px 24px 64px;border-radius:0 0 36px 36px;display:flex;flex-direction:column;align-items:center;gap:14px;text-align:center}
        .hero.red{background:linear-gradient(160deg,#7f1d1d,#dc2626)}
        .hero .row{align-self:stretch;font-size:14px}
        .hero h1{font-size:26px;max-width:290px}
        .hero p{margin:0;font-size:14px;color:#dbe6f9}
        .sc-item{opacity:0;transform-box:fill-box;transform-origin:center;animation:sc-drop 2.1s ease-in infinite}
        .sc-i2{animation-delay:.7s}
        .sc-i3{animation-delay:1.4s}
        .sc-bag{transform-origin:340px 222px;animation:sc-bag .7s ease-in-out infinite}
        .sc-spin{transform-origin:340px 160px;animation:sc-spin 2.4s linear infinite}
        @keyframes sc-drop{0%{transform:translateY(-22px) rotate(-12deg);opacity:0}20%,75%{opacity:1}100%{transform:translateY(58px) rotate(8deg);opacity:0}}
        @keyframes sc-bag{50%{transform:scale(1.04,.95)}}
        @keyframes sc-spin{to{transform:rotate(360deg)}}
        .eta{margin:-40px 16px 0;position:relative;box-shadow:0 12px 32px rgba(49,46,129,.16);display:flex;justify-content:space-between;align-items:center;padding:18px 20px}
        .eta strong{display:block;font-size:30px;line-height:1.1;color:#1e408c}
        .live{display:flex;align-items:center;gap:7px;background:#eef2ff;color:#1e408c;font-size:12px;font-weight:800;padding:8px 12px;border-radius:99px}
        .live i{width:8px;height:8px;border-radius:99px;background:#1e408c;animation:pulse 1.6s infinite}
        @keyframes pulse{0%{box-shadow:0 0 0 0 rgba(30,64,140,.5)}100%{box-shadow:0 0 0 9px rgba(79,70,229,0)}}

        /* Linha do tempo */
        .step{display:flex;gap:14px}
        .step .col{display:flex;flex-direction:column;align-items:center}
        .step .ball{width:32px;height:32px;border-radius:99px;background:#f3f4f6;display:flex;align-items:center;justify-content:center}
        .step .line{width:4px;height:22px;background:#e5e7eb}
        .step span{padding-top:6px;font-size:15px;color:#6b7280}
        .step.done .ball,.step.done .line{background:#1e408c}
        .step.done span{color:#111827;font-weight:600}
        .step.now .ball{background:#fff;border:8px solid #1e408c;box-shadow:0 0 0 5px #e0e7ff}
        .step.now span{padding-top:5px;font-size:17px;font-weight:800;color:#1e408c}

        /* Comanda */
        .comanda{border-radius:24px 24px 0 0;padding-bottom:14px}
        .zig{display:block;width:calc(100% - 32px);height:12px;margin:0 16px}
        .items{display:flex;flex-direction:column;gap:10px}
        .items .row{font-size:15px;font-weight:600;align-items:flex-start}
        .items .row.total{font-size:18px;font-weight:800}
        .items .row.muted{font-size:13px;font-weight:400}
        .sep{border-top:2px dashed #e5e7eb}

        /* A caminho */
        .mapbox{position:relative;height:56vh;min-height:360px;max-height:560px;background:#e6ecf7}
        #map,.mapbox>svg{width:100%;height:100%;display:block}
        .mapbox .top{position:absolute;left:16px;right:16px;top:20px;z-index:500;font-size:14px}
      .sheet{zoom:.9;position:relative;z-index:600;margin-top:-44px;background:#fff;border-radius:32px 32px 0 0;padding:14px 20px 24px;box-shadow:0 -10px 30px rgba(22,47,105,.16);display:flex;flex-direction:column;gap:18px}
        .grip{width:44px;height:5px;border-radius:99px;background:#d1d5db;align-self:center}
        .bars{display:flex;gap:6px}
        .bars i{flex:1;height:8px;border-radius:99px;background:#e5e7eb}
        .bars i.done{background:#1e408c}
        .bars i.now{background:#fbbf24}
        .driver{display:flex;align-items:center;gap:14px;background:#eef2ff;border-radius:20px;padding:14px}
        .circle{width:48px;height:48px;border:0;border-radius:99px;display:flex;align-items:center;justify-content:center;flex:none;position:relative}
        .pin{width:44px;height:44px;border-radius:99px;display:flex;align-items:center;justify-content:center;border:3px solid #fff;box-shadow:0 4px 12px rgba(0,0,0,.25)}

        /* Retirada */
       .pickup{zoom:.80;background:linear-gradient(180deg,#162f69 0,#1e408c 570px,#eef3fb 570px);min-height:100vh;padding:24px 16px 28px;display:flex;flex-direction:column;gap:18px}
        .pickup .head{color:#fff;font-size:14px;padding:0 8px}
        .pickup .status{display:flex;flex-direction:column;align-items:center;gap:10px;color:#fff;text-align:center}
        .pickup .status h1{font-size:30px}
        .ticket{background:#fff;border-radius:28px;box-shadow:0 18px 40px rgba(22,47,105,.28)}
        .ticket .senha{font-size:76px;line-height:1.1;font-weight:800;color:#1e408c}
        .cut{display:flex;align-items:center}
        .cut b{width:14px;height:28px;background:#1e408c;border-radius:0 99px 99px 0}
        .cut b:last-child{border-radius:99px 0 0 99px}
        .cut i{flex:1;border-top:3px dashed #d1d5db;margin:0 8px}
        .track{display:flex;gap:6px;padding:0 4px}
        .track div{flex:1;text-align:center;font-size:11px;color:#4b5563}
        .track i{display:block;height:8px;border-radius:99px;background:#cbd5e1;margin-bottom:8px}
        .track .done,.track .now{color:#162f69;font-weight:600}
        .track .now{font-weight:800}
        .track .done i{background:#1e408c}
        .track .now i{background:#f59e0b}

        /* Chat */
        .overlay{position:fixed;inset:0;background:rgba(17,24,39,.55);z-index:1000;display:flex;align-items:flex-end;justify-content:center}
        .chat{width:100%;max-width:430px;height:75vh;background:#fff;border-radius:28px 28px 0 0;padding:18px;display:flex;flex-direction:column;gap:12px}
        .msgs{flex:1;overflow-y:auto;background:#f9fafb;border-radius:16px;padding:12px}
        .msg{margin-bottom:8px}
        .msg.me{text-align:right}
        .msg span{display:inline-block;padding:8px 12px;border-radius:14px;background:#e5e7eb;font-size:14px;text-align:left}
        .msg.me span{background:#1e408c;color:#fff}
        .msg small{display:block;font-size:11px;color:#6b7280}
        .chat form{display:flex;gap:8px}
        .chat input{flex:1;min-width:0;border:1px solid #d1d5db;border-radius:14px;padding:12px;font-size:16px}
        .chat form button{border:0;border-radius:14px;background:#1e408c;color:#fff;font-weight:800;padding:0 18px}
    </style>
</head>

<body>
<div class="page" style="{{ $isPickup && !$cancelado ? 'padding-bottom:0' : '' }}"
     x-data="orderChat({{ $order->id }}, '{{ route('public.order.chat', $order) }}')">

    @if (session('warning'))
        <div class="warn" style="border-radius:0">{{ session('warning') }}</div>
    @endif

    {{-- ===================== RETIRADA ===================== --}}
    @if ($isPickup && !$cancelado)
    <div class="pickup">
        <div class="row head">
            <b>{{ $order->store->name }}</b>
            <span class="pill">Retirada na loja</span>
        </div>

        <div class="status">
            <svg width="120" height="120" viewBox="0 0 120 120" aria-hidden="true">
                <circle cx="60" cy="60" r="58" fill="rgba(255,255,255,0.12)"/>
                <circle cx="60" cy="60" r="44" fill="#fff"/>
                <path d="M40 50h40l-4 34H44z" fill="#1e408c"/>
                <path d="M50 52v-6a10 10 0 0 1 20 0v6" fill="none" stroke="#1e408c" stroke-width="5" stroke-linecap="round"/>
                @if (in_array($status, ['pronto', 'entregue']))
                    <path d="M51 66l7 7 12-13" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                @endif
            </svg>
            <h1>{{ $titulo }}</h1>
            <div style="font-size:15px;color:#dbe6f9">
                {{ $subtitulo }}
                @if ($eta && in_array($status, ['recebido', 'em_preparo']))
                    <br><b style="color:#fff">Previsão: {{ $eta->format('H:i') }}</b>
                @endif
            </div>
        </div>

        <div class="ticket">
            <div style="padding:22px 20px 18px;text-align:center">
                <div style="font-size:12px;font-weight:800;letter-spacing:.14em;color:#6b7280">SENHA DE RETIRADA</div>
                <div class="senha">{{ $order->id }}</div>
                <div style="font-size:14px;color:#4b5563">Mostre esta tela no balcão</div>
            </div>
            <div class="cut"><b></b><i></i><b></b></div>
            <div class="items" style="padding:16px 20px 20px;gap:8px">
                @foreach ($order->items as $item)
                    <div class="row">
                        <span>{{ $item->quantity }}x {{ $item->product?->name ?? 'Produto' }}</span>
                        <span style="white-space:nowrap">{{ $money($item->price * $item->quantity) }}</span>
                    </div>
                    @foreach ($item->addons as $addon)
                        <div class="row muted" style="font-weight:400;font-size:13px">
                            <span>+ {{ $addon->productAddon?->name }}</span>
                            @if ($addon->price > 0)<span>{{ $money($addon->price * $item->quantity) }}</span>@endif
                        </div>
                    @endforeach
                    @if ($item->notes)<div class="muted">Obs: {{ $item->notes }}</div>@endif
                @endforeach
                <div class="row total" style="padding-top:6px"><span>Total</span><span>{{ $money($order->total) }}</span></div>
                @if ($aviso)<div class="warn {{ $avisoOk ? 'ok' : '' }}" style="text-align:center;font-size:13px">{{ $aviso }}</div>@endif
            </div>
        </div>

        <div class="track">
            @foreach ($steps as $label)
                <div class="{{ $loop->index < $current ? 'done' : ($loop->index === $current ? 'now' : '') }}"><i></i>{{ $label }}</div>
            @endforeach
        </div>

       @php $endereco = $order->store->pickup_address; @endphp

@if ($endereco && $status !== 'entregue')
    <details>
        <summary class="btn teal" style="list-style:none;cursor:pointer"> Como chegar</summary>
        <div style="background:#fff;border-radius:20px;padding:16px 18px;border:1px solid #ccfbf1;margin-top:10px">
            <div style="font-size:12px;font-weight:800;letter-spacing:.08em;color:#6b7280">RETIRE NESTE ENDEREÇO</div>
            <div style="font-size:16px;font-weight:600;margin-top:4px">{{ $endereco }}</div>
            <a href="https://waze.com/ul?q={{ urlencode($endereco) }}&navigate=yes" target="_blank" rel="noopener"
               style="display:flex;align-items:center;justify-content:center;min-height:44px;margin-top:12px;border-radius:14px;background:#33ccff;color:#0b2a36;font-weight:800;font-size:14px;text-decoration:none">
                Abrir no Waze
            </a>
        </div>
    </details>
@endif

        @if ($ativo)
            <button type="button" class="btn outline" @click="openChat()">
                Falar com a cozinha <span class="dot" x-show="unread" x-cloak></span>
            </button>
        @endif
    </div>

    {{-- ===================== DELIVERY A CAMINHO ===================== --}}
    @elseif ($onTheWay)
    <div class="mapbox">
        <div id="map" style="display:none"></div>
        <svg id="map-placeholder" viewBox="0 0 390 560" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Aguardando a localização do entregador">
            <rect width="390" height="560" fill="#e6ecf7"/>
            <g stroke="#fff" stroke-width="16" fill="none"><path d="M-10 150H400M-10 300H400M-10 440H400M80 -10V570M220 -10V570M330 -10V570"/></g>
            <rect x="100" y="170" width="100" height="110" rx="14" fill="##dbe6f9"/>
            <rect x="45" y="345" width="300" height="44" rx="22" fill="#fff"/>
            <text x="195" y="372" text-anchor="middle" font-size="13" font-weight="600" fill="#1e408c">Aguardando a localização do entregador</text>
        </svg>
        <div class="row top">
            <span class="pill" style="background:#fff;font-weight:800;padding:8px 14px">{{ $order->store->name }}</span>
            <span class="pill" style="background:#111827;color:#fff;padding:8px 14px">Pedido #{{ $order->id }}</span>
        </div>
    </div>

    <div class="sheet">
        <div class="grip"></div>
        <div class="row" style="align-items:flex-end">
            <h1 style="font-size:24px">Saiu para<br>entrega!</h1>
            @if ($eta && $eta->isFuture())
                <div style="text-align:right">
                    <div class="muted" style="font-size:12px;font-weight:600">Chega até</div>
                   <div style="font-size:28px;line-height:1.1;font-weight:800;color:#1e408c">{{ $eta->format('H:i') }}</div>
                </div>
            @endif
        </div>

        <div class="bars" role="img" aria-label="Etapa 4 de 5">
            <i class="done"></i><i class="done"></i><i class="done"></i><i class="now"></i><i></i>
        </div>

        <div class="driver">
            <div class="circle" style="background:#1e408c;color:#fff"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg></div>
            <div style="flex:1">
                <div style="font-size:15px;font-weight:800">Seu entregador</div>
                <div style="font-size:13px;color:#4b5563">Está a caminho com o pedido</div>
            </div>
            <button type="button" class="circle" style="background:#fff;color:#1e408c" aria-label="Falar com o entregador" @click="openChat()">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 5h16v11H9l-5 4z"/></svg>
                <span class="dot" x-show="unread" x-cloak></span>
            </button>
        </div>

        <div class="items" style="border:2px dashed #d1d5db;border-radius:20px;padding:16px;gap:8px">
            @foreach ($order->items as $item)
                <div class="row">
                    <span>{{ $item->quantity }}x {{ $item->product?->name ?? 'Produto' }}</span>
                    <span style="white-space:nowrap">{{ $money($item->price * $item->quantity) }}</span>
                </div>
                @foreach ($item->addons as $addon)
                    <div class="row muted" style="font-weight:400;font-size:13px">
                        <span>+ {{ $addon->productAddon?->name }}</span>
                        @if ($addon->price > 0)<span>{{ $money($addon->price * $item->quantity) }}</span>@endif
                    </div>
                @endforeach
                @if ($item->notes)<div class="muted">Obs: {{ $item->notes }}</div>@endif
            @endforeach
            @if ($order->delivery_fee > 0)
                <div class="row muted"><span>Taxa de entrega</span><span>{{ $money($order->delivery_fee) }}</span></div>
            @endif
            <div class="row total"><span>Total</span><span>{{ $money($order->total) }}</span></div>
        </div>

        @if ($aviso)<div class="warn {{ $avisoOk ? 'ok' : '' }}">{{ $aviso }}</div>@endif
    </div>

    {{-- ===================== DELIVERY (demais etapas) ===================== --}}
    @else
    <div class="hero {{ $cancelado ? 'red' : '' }}">
        <div class="row">
            <b>{{ $order->store->name }}</b>
            <span class="pill">Pedido #{{ $order->id }}</span>
        </div>

        @unless ($cancelado)
            {{-- Sacola sendo montada --}}
            <svg width="188" height="188" viewBox="204 24 272 272" aria-hidden="true">
                <circle cx="340" cy="160" r="128" fill="none" stroke="rgba(255,255,255,0.18)" stroke-width="12"/>
                @if ($status === 'entregue')
                    <circle cx="340" cy="160" r="128" fill="none" stroke="#fbbf24" stroke-width="12"/>
                @else
                    <circle class="sc-spin" cx="340" cy="160" r="128" fill="none" stroke="#fbbf24" stroke-width="12" stroke-linecap="round" stroke-dasharray="200 804"/>
                @endif
                <circle cx="340" cy="160" r="102" fill="#fff"/>
                @if (in_array($status, ['recebido', 'em_preparo']))
                    <circle class="sc-item" cx="316" cy="108" r="14" fill="#f59e0b"/>
                    <rect class="sc-item sc-i2" x="327" y="92" width="26" height="26" rx="7" fill="#10b981"/>
                    <path class="sc-item sc-i3" d="M366 94l16 28h-32z" fill="#ef4444"/>
                @endif
                <g class="{{ $status === 'entregue' ? '' : 'sc-bag' }}">
                    <path d="M316 160v-12a24 24 0 0 1 48 0v12" fill="none" stroke="#312e81" stroke-width="9" stroke-linecap="round"/>
                    <path d="M284 156h112l-9 60a8 8 0 0 1-8 6h-78a8 8 0 0 1-8-6z" fill="#1e408c"/>
                    <path d="M284 156h112l-2 14H286z" fill="#6366f1"/>
                    <circle cx="340" cy="194" r="17" fill="#fff"/>
                    <path d="M332 194l6 6 11-12" fill="none" stroke="#1e408c" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
                </g>
            </svg>
        @endunless

        <h1>{{ $titulo }}</h1>
        <p>{{ $subtitulo }}</p>
    </div>

    @if ($eta && !$cancelado && $status !== 'entregue')
        <div class="card eta">
            <div>
                <div class="muted" style="font-size:11px;font-weight:600">Previsão de entrega</div>
                <strong>{{ $eta->format('H:i') }}</strong>
            </div>
            <div class="live"><i></i>Ao vivo</div>
        </div>
    @endif

    @unless ($cancelado)
        <div class="card">
            @foreach ($steps as $label)
                @php $passou = $loop->index < $current || $status === 'entregue'; @endphp
                <div class="step {{ $passou ? 'done' : ($loop->index === $current ? 'now' : '') }}">
                    <div class="col">
                        <div class="ball">
                            @if ($passou)
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" aria-hidden="true"><path d="M5 13l4 4L19 7"/></svg>
                            @endif
                        </div>
                        @unless ($loop->last)<div class="line"></div>@endunless
                    </div>
                    <span>{{ $label }}</span>
                </div>
            @endforeach
        </div>
    @endunless

    <div class="card comanda items">
        <div style="font-size:12px;font-weight:800;letter-spacing:.08em;color:#6b7280">SUA COMANDA</div>
        @foreach ($order->items as $item)
            <div class="row">
                <span>{{ $item->quantity }}x {{ $item->product?->name ?? 'Produto' }}</span>
                <span style="white-space:nowrap">{{ $money($item->price * $item->quantity) }}</span>
            </div>
            @foreach ($item->addons as $addon)
                <div class="row muted" style="font-weight:400;font-size:13px">
                    <span>+ {{ $addon->productAddon?->name }}</span>
                    @if ($addon->price > 0)<span>{{ $money($addon->price * $item->quantity) }}</span>@endif
                </div>
            @endforeach
            @if ($item->notes)<div class="muted">Obs: {{ $item->notes }}</div>@endif
        @endforeach
        @if ($order->delivery_fee > 0)
            <div class="row muted"><span>Taxa de entrega</span><span>{{ $money($order->delivery_fee) }}</span></div>
        @endif
        <div class="sep"></div>
        <div class="row total"><span>Total</span><span>{{ $money($order->total) }}</span></div>
        @if ($aviso && $order->payment_status !== 'pagamento_na_entrega')<div class="warn {{ $avisoOk ? 'ok' : '' }}">{{ $aviso }}</div>@endif
    </div>
    <svg class="zig" viewBox="0 0 358 12" preserveAspectRatio="none" aria-hidden="true"><path d="M0 0H358V2L348 12L338 2L328 12L318 2L308 12L298 2L288 12L278 2L268 12L258 2L248 12L238 2L228 12L218 2L208 12L198 2L188 12L178 2L168 12L158 2L148 12L138 2L128 12L118 2L108 12L98 2L88 12L78 2L68 12L58 2L48 12L38 2L28 12L18 2L8 12L0 4Z" fill="#fff"/></svg>

    @if ($ativo)
        <div style="margin:16px 16px 0">
            <button type="button" class="btn" @click="openChat()">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 5h16v11H9l-5 4z"/></svg>
                Falar com a cozinha
                <span class="dot" x-show="unread" x-cloak></span>
            </button>
        </div>
    @endif
    @endif

    {{-- ===================== CHAT ===================== --}}
    @if ($ativo)
    <div class="overlay" x-show="open" x-cloak @click.self="open = false">
        <div class="chat">
            <div class="row">
                <b>Falar com <span x-text="chatTarget"></span></b>
                <button type="button" @click="open = false" aria-label="Fechar" style="border:0;background:none;font-size:22px">✕</button>
            </div>
            <div class="msgs" x-ref="messagesBox">
                <template x-for="(msg, i) in messages" :key="i">
                    <div class="msg" :class="msg.sender === 'cliente' && 'me'">
                        <span x-text="msg.message"></span>
                        <small x-text="msg.time"></small>
                    </div>
                </template>
                <template x-if="messages.length === 0">
                    <p class="muted" style="text-align:center">Nenhuma mensagem ainda.</p>
                </template>
            </div>
            <form @submit.prevent="send()">
                <input type="text" x-model="newMessage" placeholder="Digite sua mensagem...">
                <button type="submit">Enviar</button>
            </form>
        </div>
    </div>
    @endif
</div>

<script>
  
     document.addEventListener('DOMContentLoaded', function () {

    const orderId = @json($order->id);
    let currentStatus = @json($order->status);

    if (!window.Echo) {
        console.error('Reverb/Echo não foi inicializado.');
        return;
    }

    console.log('Acompanhamento em tempo real iniciado:', orderId);

    window.Echo
        .channel('store.{{ $order->store_id }}.orders')
        .listen('.order.updated', (e) => {

            console.log('Evento recebido pelo cliente:', e);

            if (Number(e.order?.id) !== Number(orderId)) {
                return;
            }

            if (e.order.status !== currentStatus) {

                currentStatus = e.order.status;

                console.log('Status atualizado:', currentStatus);

                window.location.reload();
            }

        });

});

    function orderChat(orderId, chatUrl) {
        return {
            open: false,
            unread: false,
            messages: [],
            newMessage: '',
            chatTarget: @js($onTheWay ? 'o entregador' : 'a cozinha'),

            init() {
                if (!@js($ativo)) return;

                fetch(`/pedido/${orderId}/chat/history`)
                    .then(res => res.json())
                    .then(data => { this.messages = data.messages; })
                    .catch(err => console.error('Erro ao carregar o chat:', err));

                window.Echo?.channel('order.' + orderId + '.chat')
                    .listen('.chat.message', (e) => {
                        this.messages.push(e);
                        if (!this.open && e.sender !== 'cliente') this.unread = true;
                        this.scrollDown();
                    });
            },

            openChat() {
                this.open = true;
                this.unread = false;
                this.scrollDown();
            },

            scrollDown() {
                this.$nextTick(() => {
                    const box = this.$refs.messagesBox;
                    if (box) box.scrollTop = box.scrollHeight;
                });
            },

            send() {
                const message = this.newMessage.trim();
                if (!message) return;
                this.newMessage = '';

                fetch(chatUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ message }),
                }).catch(err => console.error('Erro ao enviar mensagem:', err));
            },
        };
    }

    document.addEventListener('DOMContentLoaded', () => {
        // Histórico de pedidos no navegador
        window.saveOrderToHistory?.('{{ $order->store->slug }}', {
            id: {{ $order->id }},
            total: {{ $order->total }},
            status: @js($order->status),
            date: @js($order->created_at->format('d/m/Y H:i')),
        });

        // Status ao vivo (canal só deste pedido)
        window.Echo?.channel('order.{{ $order->id }}.tracking')
            .listen('.status.updated', () => location.reload());
    });
</script>

@if ($onTheWay)
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const inicio = @js($order->delivery && $order->delivery->latitude && $order->delivery->longitude
                ? [(float) $order->delivery->latitude, (float) $order->delivery->longitude] : null);
            const casa = @js($order->delivery_latitude && $order->delivery_longitude
                ? [(float) $order->delivery_latitude, (float) $order->delivery_longitude] : null);
            let map, moto, linha;

            const pino = (cor, desenho) => L.divIcon({
                className: '',
                iconSize: [44, 44],
                iconAnchor: [22, 22],
                html: `<div class="pin" style="background:${cor}"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">${desenho}</svg></div>`,
            });

            const mostrar = (pos) => {
                if (!map) {
                    document.getElementById('map-placeholder').style.display = 'none';
                    document.getElementById('map').style.display = 'block';
                    map = L.map('map', { zoomControl: false }).setView(pos, 15);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors',
                    }).addTo(map);
                    moto = L.marker(pos, {
                        zIndexOffset: 1000,
                        icon: pino('#1e408c', '<circle cx="5" cy="17" r="3"/><circle cx="19" cy="17" r="3"/><path d="M8 17h6l3-7-2-5h-3M13 10H6v4"/>'),
                    }).addTo(map);
                    if (casa) {
                        L.marker(casa, { icon: pino('#111827', '<path d="M4 11l8-7 8 7v9H4z"/>') }).addTo(map);
                        linha = L.polyline([pos, casa], { color: '#1e408c', weight: 5, dashArray: '8 10' }).addTo(map);
                        map.fitBounds([pos, casa], { padding: [70, 70] });
                    }
                    return;
                }
                moto.setLatLng(pos);
                linha?.setLatLngs([pos, casa]);
                map.panTo(pos);
            };

            if (inicio) mostrar(inicio);

            window.Echo?.channel('order.{{ $order->id }}.tracking')
                .listen('.location.updated', (e) => mostrar([e.latitude, e.longitude]));
        });
    </script>
@endif
</body>
</html>
