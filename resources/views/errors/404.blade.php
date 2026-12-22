<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página não encontrada — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-950 text-white min-h-screen flex items-center justify-center px-4">
    <div class="text-center max-w-md">
        <p class="text-7xl font-bold text-blue-500 mb-4">404</p>
        <h1 class="text-2xl font-bold mb-3">Página não encontrada</h1>
        <p class="text-slate-400 mb-8">
            O link que você acessou não existe ou foi removido.
        </p>
        <a href="/" class="inline-block bg-blue-600 hover:bg-blue-500 transition text-white font-medium px-6 py-3 rounded-lg">
            Voltar ao início
        </a>
    </div>
</body>
</html>