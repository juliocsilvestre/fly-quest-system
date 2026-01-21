#!/bin/bash

# Script de desenvolvimento - FlyQuest

case "$1" in
    start)
        echo "🚀 Iniciando containers..."
        docker-compose up -d
        echo "✅ Containers iniciados!"
        echo "🌐 Acesse: http://localhost:8080"
        ;;
    stop)
        echo "🛑 Parando containers..."
        docker-compose stop
        echo "✅ Containers parados!"
        ;;
    restart)
        echo "🔄 Reiniciando containers..."
        docker-compose restart
        echo "✅ Containers reiniciados!"
        ;;
    logs)
        echo "📋 Logs do sistema..."
        docker-compose logs -f
        ;;
    shell)
        echo "🐚 Acessando shell do container..."
        docker-compose exec app bash
        ;;
    migrate)
        echo "🗄️  Executando migrações..."
        docker-compose exec app php artisan migrate
        echo "✅ Migrações concluídas!"
        ;;
    migrate-fresh)
        echo "🗄️  Resetando banco e executando migrações..."
        docker-compose exec app php artisan migrate:fresh --seed
        echo "✅ Banco resetado!"
        ;;
    db)
        echo "🗄️  Acessando banco de dados..."
        docker-compose exec app sqlite3 database/sarpas.db
        ;;
    build)
        echo "🔨 Reconstruindo containers..."
        docker-compose down
        docker-compose up -d --build
        echo "✅ Containers reconstruídos!"
        ;;
    clean)
        echo "🧹 Limpando containers e volumes..."
        docker-compose down -v
        echo "✅ Limpeza concluída!"
        ;;
    *)
        echo "FlyQuest - Script de Desenvolvimento"
        echo ""
        echo "Uso: ./dev.sh [comando]"
        echo ""
        echo "Comandos disponíveis:"
        echo "  start         - Inicia os containers"
        echo "  stop          - Para os containers"
        echo "  restart       - Reinicia os containers"
        echo "  logs          - Exibe logs em tempo real"
        echo "  shell         - Acessa shell do container"
        echo "  migrate       - Executa migrações"
        echo "  migrate-fresh - Reseta banco e executa migrações"
        echo "  db            - Acessa banco de dados SQLite"
        echo "  build         - Reconstrói os containers"
        echo "  clean         - Remove containers e volumes"
        echo ""
        ;;
esac
