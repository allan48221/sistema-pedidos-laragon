@echo off
echo Iniciando o Laragon...
start "" "C:\laragon\laragon.exe"

echo Aguardando o Laragon subir (Apache + MySQL)...
timeout /t 8 /nobreak > nul

echo Garantindo link de storage...
cd /d C:\laragon\www\sistema-pedidos
php artisan storage:link >nul 2>&1

echo Abrindo Laravel (php artisan serve)...
start "1 - Laravel Serve" cmd /k "cd /d C:\laragon\www\sistema-pedidos && php artisan serve"

timeout /t 2 /nobreak > nul

echo Abrindo Reverb (tempo real)...
start "2 - Reverb" cmd /k "cd /d C:\laragon\www\sistema-pedidos && php artisan reverb:start"

timeout /t 2 /nobreak > nul

echo Abrindo Cloudflare Tunnel - Site (porta 8000)...
start "3 - Cloudflare Site" cmd /k "cloudflared tunnel --url http://localhost:8000"

timeout /t 2 /nobreak > nul

echo Abrindo Cloudflare Tunnel - Reverb (porta 8080)...
start "4 - Cloudflare Reverb" cmd /k "cloudflared tunnel --url http://localhost:8080"

echo.
echo ===================================================
echo Tudo aberto! Agora faca o seguinte:
echo 1. Copie as duas URLs que aparecerem nos terminais
echo    "3 - Cloudflare Site" e "4 - Cloudflare Reverb"
echo 2. Cole no arquivo .env (APP_URL e REVERB_HOST)
echo 3. Rode: php artisan config:clear ^&^& npm run build
echo 4. Reinicie o terminal "2 - Reverb"
echo ===================================================
echo.
pause