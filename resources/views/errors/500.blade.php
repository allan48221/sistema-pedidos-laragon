<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erro interno — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-950 text-white min-h-screen flex items-center justify-center px-4">
    <div class="text-center max-w-md">
        <p class="text-7xl font-bold text-red-500 mb-4">Ops!</p>
        <h1 class="text-2xl font-bold mb-3">Algo deu errado</h1>
        <p class="text-slate-400 mb-8">
            Já fomos avisados sobre esse problema e estamos trabalhando para resolver. Tente novamente em instantes.
        </p>
        <a href="/" class="inline-block bg-blue-600 hover:bg-blue-500 transition text-white font-medium px-6 py-3 rounded-lg">
            Voltar ao início
        </a>
    </div>
</body>
</html>