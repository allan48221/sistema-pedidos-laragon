@echo off
setlocal enabledelayedexpansion

:: ===== CONFIGURACOES =====
set MYSQLDUMP="C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqldump.exe"
set DB_NAME=sistema_pedidos
set DB_USER=root
set DB_PASS=
set BACKUP_DIR=C:\laragon\www\sistema-pedidos\backups
set DAYS_TO_KEEP=15

:: ===== GERA NOME DO ARQUIVO COM DATA/HORA (via PowerShell) =====
for /f %%I in ('powershell -NoProfile -Command "Get-Date -Format yyyy-MM-dd_HH-mm"') do set DATESTAMP=%%I

set FILENAME=%BACKUP_DIR%\backup_%DATESTAMP%.sql

:: ===== EXECUTA O BACKUP =====
echo Iniciando backup do banco %DB_NAME%...
%MYSQLDUMP% -u %DB_USER% %DB_NAME% > "%FILENAME%"

if %ERRORLEVEL% EQU 0 (
    echo Backup concluido com sucesso: %FILENAME%
) else (
    echo ERRO ao gerar o backup!
)

:: ===== APAGA BACKUPS COM MAIS DE X DIAS =====
echo Removendo backups com mais de %DAYS_TO_KEEP% dias...
forfiles /p "%BACKUP_DIR%" /s /m *.sql /d -%DAYS_TO_KEEP% /c "cmd /c del @path" 2>nul

echo Processo finalizado.