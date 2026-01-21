#!/bin/bash

echo "========================================"
echo "   🚀 FlyQuest - Instalação Unificada"
echo "========================================"
echo ""

# Verificar Docker
echo "[1/4] Verificando Docker..."
if ! command -v docker &> /dev/null; then
    echo "❌ Docker não encontrado. Instale: https://www.docker.com/products/docker-desktop"
    exit 1
fi
echo "✅ Docker encontrado"
echo ""

# Criar estrutura
echo "[2/4] Preparando ambiente..."
[ ! -f .env ] && cp .env.example .env
mkdir -p database storage/logs storage/framework
echo "✅ Ambiente preparado"
echo ""

# Build e iniciar containers
echo "[3/4] Iniciando containers (pode levar 3-5 minutos)..."
docker-compose up -d --build
echo ""

# Aguardar inicialização
echo "Aguardando backend iniciar..."
sleep 20

# Configurar backend
echo "[4/4] Configurando backend..."
docker-compose exec backend composer install --no-interaction --optimize-autoloader 2>/dev/null
docker-compose exec backend touch database/sarpas.db 2>/dev/null
docker-compose exec backend chmod 666 database/sarpas.db 2>/dev/null
docker-compose exec backend chmod 777 database/ 2>/dev/null
docker-compose exec backend chown -R www-data:www-data database/ 2>/dev/null

# Popular banco
cat database/init.sql | docker-compose exec -T backend sqlite3 database/sarpas.db 2>/dev/null

echo ""
echo "========================================"
echo "   ✅ FlyQuest instalado com sucesso!"
echo "========================================"
echo ""
echo "🌐 URLs de acesso:"
echo "   Frontend Vue:  http://localhost:3000"
echo "   Backend API:   http://localhost:8080/api"
echo ""
echo "💡 Aguarde 30-60 segundos para o frontend terminar de instalar..."
echo "   Acompanhe: docker-compose logs -f frontend"
echo ""
