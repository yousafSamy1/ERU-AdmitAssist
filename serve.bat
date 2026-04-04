@echo off
title ERU Admission System - Dashboard
color 0B
echo ======================================================
echo    ERU Faculty of Commerce - Smart Admission System
echo ======================================================
echo.

:: 1. Start Python AI Backend (Port 8001)
echo [1/3] Launching Python AI Backend on http://127.0.0.1:8001 ...
start "Python AI Backend" cmd /k "cd /d %~dp0 && color 0A && echo Initializing AI Model... && python -m uvicorn backend_api:app --host 127.0.0.1 --port 8001"

:: 2. Small delay to let Python start loading (Embedding models take time)
timeout /t 25 >nul

:: 3. Start Laravel Server (Port 8000)
echo [2/3] Launching Laravel Server on http://127.0.0.1:8000 ...

:: 4. Open Browser
echo [3/3] Opening Dashboard in your browser...
timeout /t 2 >nul
start http://127.0.0.1:8000

:: Run Laravel (Current window)
echo.
echo Starting Laravel...
php artisan serve --host 127.0.0.1 --port 8000
