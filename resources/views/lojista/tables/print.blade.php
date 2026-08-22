<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>{{ $table->name }} — QR Code</title>
</head>
<body style="font-family: sans-serif; text-align: center; padding: 40px;">
    <h1 style="font-size: 28px; margin-bottom: 10px;">{{ $table->store->name }}</h1>
    <h2 style="font-size: 22px; margin-bottom: 20px;">{{ $table->name }}</h2>

    <div>
        {!! QrCode::size(280)->generate($tableUrl) !!}
    </div>

    <p style="margin-top: 20px; font-size: 14px; color: #666;">
        Escaneie o código para fazer seu pedido
    </p>

    <script>
        window.onload = function () {
            window.print();
        };
    </script>
</body>
</html>