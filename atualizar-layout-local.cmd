@echo off
cd /d "%~dp0"
powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0apply-local-layout.ps1"
if errorlevel 1 (
    echo.
    echo A atualizacao falhou. Confirme que o Docker Desktop esta aberto.
    pause
    exit /b 1
)
echo.
echo Abra http://localhost:3000/admin/dashboard e pressione Ctrl+F5.
pause
