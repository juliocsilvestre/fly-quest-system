#!/bin/bash

echo "🚀 Iniciando FlyQuest..."

# Verificar se já está rodando
if docker ps | grep -q flyquest-app; then
    echo "⚠️  Backend já está rodando"
else
    echo "🐳 Iniciando backend..."
    docker-compose up -d
    sleep 5
fi

# Iniciar frontend
cd frontend
echo "🎨 Iniciando frontend..."
mkdir -p ../logs
nohup npm run dev > ../logs/frontend.log 2>&1 &
cd ..

echo ""
echo "✅ FlyQuest iniciado!"
echo ""
echo "🌐 URLs de acesso:"
echo "   Frontend Vue: http://localhost:3000"
echo "   Backend API:  http://localhost:8080/api"
echo ""
