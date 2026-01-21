@echo off
echo ========================================
echo    🚀 FlyQuest - Instalação Unificada
echo ========================================
echo.

REM Verificar Docker
echo [1/4] Verificando Docker...
docker --version >nul 2>&1
if errorlevel 1 (
    echo ❌ Docker não encontrado. Instale: https://www.docker.com/products/docker-desktop
    exit /b 1
)
echo ✅ Docker encontrado
echo.

REM Criar estrutura
echo [2/4] Preparando ambiente...
if not exist .env copy .env.example .env
if not exist database mkdir database
if not exist storage\logs mkdir storage\logs
if not exist storage\framework mkdir storage\framework
echo ✅ Ambiente preparado
echo.

REM Build e iniciar containers
echo [3/4] Iniciando containers (pode levar 3-5 minutos)...
docker-compose up -d --build
echo.

REM Aguardar inicialização
echo Aguardando backend iniciar...
timeout /t 20 /nobreak >nul

REM Configurar backend
echo [4/4] Configurando backend...
docker-compose exec backend composer install --no-interaction --optimize-autoloader 2>nul
docker-compose exec backend touch database/sarpas.db 2>nul
docker-compose exec backend chmod 666 database/sarpas.db 2>nul
docker-compose exec backend chmod 777 database/ 2>nul
docker-compose exec backend chown -R www-data:www-data database/ 2>nul

REM Popular banco
powershell -Command "Get-Content database\init.sql | docker-compose exec -T backend sqlite3 database/sarpas.db" 2>nul

echo.
echo ========================================
echo    ✅ FlyQuest instalado com sucesso!
echo ========================================
echo.
echo 🌐 URLs de acesso:
echo    Frontend Vue:  http://localhost:3000
echo    Backend API:   http://localhost:8080/api
echo.
echo 💡 Aguarde 30-60 segundos para o frontend terminar de instalar...
echo    Acompanhe: docker-compose logs -f frontend
echo.
pause
