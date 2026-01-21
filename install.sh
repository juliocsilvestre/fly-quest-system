#!/bin/bash

echo "🚀 Iniciando instalação do FlyQuest..."
echo ""

# Verificar Docker
echo "[1/7] Verificando Docker..."
if ! command -v docker &> /dev/null; then
    echo "❌ Docker não encontrado. Por favor, instale o Docker primeiro."
    exit 1
fi
echo "✅ Docker encontrado"

# Verificar Node.js
echo "[2/7] Verificando Node.js..."
if ! command -v node &> /dev/null; then
    echo "❌ Node.js não encontrado. Por favor, instale o Node.js primeiro."
    echo "📥 Download: https://nodejs.org/"
    exit 1
fi
echo "✅ Node.js encontrado"

# Criar arquivo .env
echo "[3/7] Configurando ambiente..."
if [ ! -f .env ]; then
    echo "📝 Criando arquivo .env..."
    cp .env.example .env
fi

# Criar diretório do banco de dados
echo "📁 Criando diretórios necessários..."
mkdir -p database
mkdir -p storage/logs storage/framework/cache storage/framework/sessions storage/framework/views

# Buil[4/7] Construindo e iniciando containers Docker..."
docker-compose up -d --build

# Aguardar containers iniciarem
echo "⏳ Aguardando containers iniciarem..."
sleep 30

# Instalar dependências do backend
echo "[5/7] Instalando dependências do backend..."
docker-compose exec app composer install --no-interaction --optimize-autoloader

# Criar e popular banco de dados
echo "[6/7] Configurando banco de dados..."
docker-compose exec app touch database/sarpas.db
docker-compose exec app chmod 666 database/sarpas.db
docker-compose exec app chmod 777 database/
docker-compose exec app chown -R www-data:www-data database/
cat database/init.sql | docker-compose exec -T app sqlite3 database/sarpas.db 2>/dev/null

# Instalar e iniciar frontend
echo "[7/7] Instalando e iniciar frontend Vue..."
cd frontend
if [ ! -d "node_modules" ]; then
    echo "📦 Instalando dependências do frontend..."
    npm install
fi
echo "🎨 Iniciando servidor de desenvolvimento Vue..."
mkdir -p ../logs
nohup npm run dev > ../logs/frontend.log 2>&1 &
cd ..

echo ""
echo "✅ ========================================"
echo "✅  Instalação concluída com sucesso!"
echo "✅ ========================================"
echo ""
echo "🌐 URLs de acesso:"
echo "   Frontend Vue: http://localhost:3000"
echo "   Backend API:  http://localhost:8080/api"
echo ""
echo "📊 Estatísticas:"
AREA_COUNT=$(docker-compose exec app sqlite3 database/sarpas.db "SELECT COUNT(*) FROM areas;" 2>/dev/null | tr -d '\r')
echo "   Áreas cadastradas: ${AREA_COUNT:-0}"
echo ""
echo "💡 Dica: Abra http://localhost:3000 no navegador"
echo "
echo "🌐 Acesse o sistema em: http://localhost:8080"
