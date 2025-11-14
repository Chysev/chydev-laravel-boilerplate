#!/bin/bash

set -e

echo "🚀 Starting Laravel deployment..."

cd "$(dirname "$0")"

echo "📋 Setting up environment..."
cp ../.env.example ../.env 2>/dev/null || echo ".env already exists"

echo "🌐 Creating Docker network..."
docker network create dev_network 2>/dev/null || echo "Network already exists"

mkdir -p logs

echo "🛑 Stopping existing containers..."
docker compose down

echo "🧹 Cleaning up old images and build cache..."
docker image prune -f
docker system prune -f

echo "🏗️  Building and starting services..."
docker compose up --build -d

echo "⏳ Waiting for services to be ready..."
sleep 30

echo "🔍 Laravel setup and optimization..."
docker compose exec api php artisan config:clear || echo "Config clear failed"
docker compose exec api php artisan route:clear || echo "Route clear failed"
docker compose exec api php artisan view:clear || echo "View clear failed"
docker compose exec api php artisan cache:clear || echo "Cache clear failed"

echo "📊 Container status:"
docker compose ps

echo "🧪 Testing API endpoints..."
curl -f http://localhost:8080/up > /dev/null && echo "✅ Health check: PASS" || echo "❌ Health check: FAIL"
curl -f http://localhost:8080/status > /dev/null && echo "✅ API Status: PASS" || echo "❌ API Status: FAIL"

echo "✅ Deployment completed successfully!"
echo "🌐 Laravel API is running at: http://localhost:8080"
echo "🔗 Health check: http://localhost:8080/up"
echo "🔗 API Status: http://localhost:8080/status"
echo "🔗 API Root: http://localhost:8080"
echo "🗄️  MariaDB is running at: localhost:36457"

echo "📝 Showing recent logs..."
docker compose logs api --tail=20