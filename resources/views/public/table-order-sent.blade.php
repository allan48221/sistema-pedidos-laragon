<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido enviado — {{ $store->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">

    <div class="text-center px-4">
        <div class="text-5xl mb-4">✅</div>
        <h1 class="text-xl font-bold text-gray-800 mb-2">Pedido enviado para a cozinha!</h1>
        <p class="text-gray-500 mb-6">{{ $table->name }} — {{ $store->name }}</p>

        <a href="{{ route('public.table.menu', ['slug' => $store->slug, 'code' => $table->code]) }}"
           class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold">
            Fazer novo pedido
        </a>
    </div>

</body>
</html>