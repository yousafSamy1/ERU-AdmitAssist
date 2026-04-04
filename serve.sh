#!/bin/bash

echo "======================================================"
echo "   ERU Faculty of Commerce - Smart Admission System"
echo "======================================================"
echo ""

# 1. Start Python AI Backend (Port 8001) in a new background process
echo "[1/3] Launching Python AI Backend on http://127.0.0.1:8001 ..."
# Using 'start' because it's usually Git Bash on Windows
start "Python AI Backend" cmd /k "python -m uvicorn backend_api:app --host 127.0.0.1 --port 8001"

# 2. Delay to allow AI model to load (Embedding models take time)
sleep 25

# 3. Open Browser
echo "[2/3] Opening Dashboard in your browser..."
start http://127.0.0.1:8000

# 4. Run Laravel (Current window)
echo "[3/3] Starting Laravel Server on http://127.0.0.1:8000 ..."
php artisan serve --host 127.0.0.1 --port 8000
