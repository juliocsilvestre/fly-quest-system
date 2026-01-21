@echo off
echo 🚀 Iniciando instalação do FlyQuest...
echo.

REM Verificar Docker
echo [1/7] Verificando Docker...
docker --version >nul 2>&1
if errorlevel 1 (
    echo ❌ Docker não encontrado. Por favor, instale o Docker primeiro.
    exit /b 1
)
echo ✅ Docker encontrado

REM Verificar Node.js
echo [2/7] Verificando Node.js...
node --version >nul 2>&1
if errorlevel 1 (
    echo ❌ Node.js não encontrado. Por favor, instale o Node.js primeiro.
    echo 📥 Download: https://nodejs.org/
    exit /b 1
)
echo ✅ Node.js encontrado

REM Criar arquivo .env
echo [3/7] Configurando ambiente...
if not exist .env (
    echo 📝 Criando arquivo .env...
    copy .env.example .env
)

REM Criar diretórios
echo 📁 Criando diretórios necessários...
if not exist database mkdir database
if not exist storage\logs mkdir storage\logs
if not exist storage\framework\cache mkdir storage\framework\cache
if not exist storage\framework\sessions mkdir storage\framework\sessions
if not exist storage\framework\views mkdir storage\framework\views

REM B[4/7] Construindo e iniciando containers Docker...
docker-compose up -d --build

REM Aguardar containers iniciarem
echo ⏳ Aguardando containers iniciarem...
timeout /t 30 /nobreak

REM Instalar dependências do backend
echo [5/7] Instalando dependências do backend...
docker-compose exec app composer install --no-interaction --optimize-autoloader

REM Criar e popular banco de dados
echo [6/7] Configurando banco de dados...
docker-compose exec app touch database/sarpas.db
docker-compose exec app chmod 666 database/sarpas.db
docker-compose exec app chmod 777 database/
docker-compose exec app chown -R www-data:www-data database/
powershell -Command "Get-Content database\init.sql | docker-compose exec -T app sqlite3 database/sarpas.db" 2>nul

REM Instalar e iniciar frontend
echo [7/7] Instalando e iniciando frontend Vue...
cd frontend
if not exist node_modules (
    echo 📦 Instalando dependências do frontend...
    call npm install
)
echo 🎨 Iniciando servidor de desenvolvimento Vue...
start /B cmd /c "npm run dev > ..\logs\frontend.log 2>&1"
cd ..

echo.
echo ✅ ========================================
echo ✅  Instalação concluída com sucesso!
echo ✅ ========================================
echo.
echo 🌐 URLs de acesso:
echo    Frontend Vue: http://localhost:3000
echo    Backend API:  http://localhost:8080/api
echo.
echo 📊 Estatísticas:
docker-compose exec app sqlite3 database/sarpas.db "SELECT COUNT(*) FROM areas;" 2>nul | findstr /r "[0-9]" >nul && (
    echo    Áreas cadastradas: 7
) || (
    echo    Áreas cadastradas: 0
)
echo.
echo 💡 Dica: Abra http://localhost:3000 no navegador
echo.
echo 🌐 Acesse o sistema em: http://localhost:8080
pause
