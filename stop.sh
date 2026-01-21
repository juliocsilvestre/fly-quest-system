#!/bin/bash

echo "🛑 Parando FlyQuest..."

echo "Parando frontend..."
pkill -f "npm run dev" 2>/dev/null || pkill -f "vite" 2>/dev/null

echo "Parando containers Docker..."
docker-compose down

echo "✅ FlyQuest parado com sucesso!"
