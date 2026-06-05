#!/bin/bash

# Script deployment otomatis KerjaKu (Docker Production)

# Keluar jika terjadi error
set -e

echo "=================================================="
echo "   KerjaKu (Docker) - Memulai Proses Deploy...    "
echo "=================================================="

# 1. Menarik kode terbaru
echo "--> 1. Menarik kode terbaru dari Git..."
git pull || echo "Gagal menarik kode git terbaru, melanjutkan langkah berikutnya..."

# 2. Build dan jalankan ulang container
echo "--> 2. Membangun ulang dan menjalankan container..."
docker compose down
docker compose up -d --build

# 3. Jalankan instalasi dependensi PHP & optimasi di container app
echo "--> 3. Menjalankan instalasi & optimasi Laravel di container..."
docker compose exec -T app composer install --no-dev --optimize-autoloader
docker compose exec -T app php artisan migrate --force

echo "--> 4. Mengoptimalkan performa (Caching Laravel)..."
docker compose exec -T app php artisan config:cache
docker compose exec -T app php artisan route:cache
docker compose exec -T app php artisan view:cache

# 4. Jalankan kompilasi frontend di container node
echo "--> 5. Mengompilasi aset frontend di container node..."
docker compose exec -T node npm install
docker compose exec -T node npm run build

# 5. Reset Queue / Cache jika ada
docker compose exec -T app php artisan cache:clear || true

echo "=================================================="
echo "  Deploy Docker & Optimasi Selesai dengan Sukses! "
echo "=================================================="
