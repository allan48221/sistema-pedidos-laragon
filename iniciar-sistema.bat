@echo off
echo Aguardando 6 segundos para voce abrir o Laragon manualmente...
echo (Abra o Laragon agora e clique em "Iniciar Tudo")
timeout /t 6 /nobreak

echo Garantindo link de storage...
cd /d C:\laragon\www\sistema-pedidos
php artisan storage:link >nul 2>&1

echo Abrindo Laravel (php artisan serve)...
start "1 - Laravel Serve" cmd /k "cd /d C:\laragon\www\sistema-pedidos && php artisan serve"

timeout /t 2 /nobreak > nul

echo Abrindo Reverb (tempo real)...
start "2 - Reverb" cmd /k "cd /d C:\laragon\www\sistema-pedidos && php artisan reverb:start"

timeout /t 2 /nobreak > nul

echo Abrindo Fila de impressao (queue:listen)...
start "3 - Fila de Impressao" cmd /k "cd /d C:\laragon\www\sistema-pedidos && php artisan queue:listen --tries=3"

timeout /t 2 /nobreak > nul

echo Abrindo Cloudflare Tunnel (sistema-pedidos)...
start "4 - Cloudflare Tunnel" cmd /k "cloudflared tunnel run sistema-pedidos"

echo.
echo ===================================================
echo Tudo pronto! Seu sistema esta disponivel em:
echo    https://app.sistemapedidos.shop
echo ===================================================
echo.