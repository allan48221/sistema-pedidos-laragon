<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sistema-pedidoS') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @include('partials.pwa-head')
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-5 sm:pt-0 px-4"
             style="background-image: url('{{ asset('images/login-background.svg') }}'); background-size: cover; background-position: center; background-attachment: fixed;">

            <div class="bg-white rounded-full p-2 shadow-lg">
    <a href="/">
        <img src="{{ asset('images/logo.png') }}" class="w-20 h-20 rounded-full object-cover" alt="Logo">
    </a>
</div>


<p class="mt-3 text-white text-sm font-semibold italic tracking-wide">
    app.sistemapedidos.shop
</p>

            <div class="w-full max-w-sm mt-5 px-5 py-4 bg-white shadow-md overflow-hidden rounded-2xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>