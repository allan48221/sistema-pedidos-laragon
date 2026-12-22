{{-- Tags do PWA. Inclua com @include('partials.pwa-head') dentro do <head> --}}
<link rel="manifest" href="{{ asset('manifest.json') }}">
<meta name="theme-color" content="#1a2c5a">

{{-- Suporte ao iOS/Safari, que não segue 100% o padrão do manifest.json --}}
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Pedidos">
<link rel="apple-touch-icon" href="{{ asset('images/icons/icon-192.png') }}">

<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker
                .register('{{ asset('sw.js') }}')
                .catch(function (error) {
                    console.error('Falha ao registrar o service worker:', error);
                });
        });
    }
</script>