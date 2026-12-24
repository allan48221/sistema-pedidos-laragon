<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

        <!-- Configuração pública do sistema -->
        <script>
           window.APP_CONFIG = {
        reverbKey: @json(config('reverb.apps.apps.0.key')),
        reverbHost: @json(config('reverb_public.host')),
        reverbPort: {{ (int) config('reverb_public.port') }},
        reverbScheme: @json(config('reverb_public.scheme')),
         };
        </script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @include('partials.pwa-head')
    
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')
          @unless (request()->routeIs('*dashboard'))
    <div style="background:#fff">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" style="padding-top:14px">
            <a href="{{ route('dashboard') }}"
               style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:12px;background:#4f46e5;color:#fff;font-size:14px;font-weight:700;text-decoration:none">
                ← Voltar ao painel
            </a>
        </div>
    </div>
@endunless

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
        @include('partials.aviso-pagamento')
    </body>
</html>