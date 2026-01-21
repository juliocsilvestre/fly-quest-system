@echo off
setlocal enabledelayedexpansion
echo 🚀 Iniciando FlyQuest...
echo.

REM Verificar se Docker está rodando
echo [1/3] Verificando Docker...
docker ps >nul 2>&1
if errorlevel 1 (
    echo ⚠️  Docker Desktop não está rodando!
    echo.
    echo 🔄 Tentando iniciar Docker Desktop...
    start "" "C:\Program Files\Docker\Docker\Docker Desktop.exe"
    echo.
    echo ⏳ Aguardando Docker iniciar (isso pode levar 30-60 segundos^)...
    
    REM Aguardar até Docker estar disponível (timeout de 2 minutos)
    set /a counter=0
    :waitdocker
    timeout /t 5 /nobreak >nul
    docker ps >nul 2>&1
    if errorlevel 1 (
        set /a counter+=1
        if !counter! lss 24 (
            echo    Aguardando... !counter!/24
            goto waitdocker
        ) else (
            echo.
            echo ❌ Docker não iniciou após 2 minutos!
            echo    Por favor, inicie o Docker Desktop manualmente e tente novamente.
            pause
            exit /b 1
        )
    )
    echo ✅ Docker iniciado com sucesso!
) else (
    echo ✅ Docker já está rodando
)
echo.

REM Verificar se já está rodando
echo [2/3] Verificando containers...
docker ps | findstr flyquest >nul
if not errorlevel 1 (
    echo ⚠️  Containers já estão rodando
) else (
    echo 🐳 Iniciando containers...
    docker-compose up -d
    timeout /t 5 /nobreak >nul
    echo ✅ Containers iniciados
)
echo.

REM Iniciar frontend
echo [3/3] Iniciando frontend...
cd frontend
if not exist ..\logs mkdir ..\logs
start /B cmd /c "npm run dev > ..\logs\frontend.log 2>&1"
cd ..

echo.
echo ========================================
echo    ✅ FlyQuest iniciado com sucesso!
echo ========================================
echo.
echo 🌐 URLs de acesso:
echo    Frontend Vue:  http://localhost:3000
echo    Backend API:   http://localhost:8080/api
echo.
echo 💡 Dica: Use .\stop.bat para parar os serviços
echo.
pause
