@echo off
echo 🛑 Parando FlyQuest...

echo Parando frontend...
taskkill /F /IM node.exe 2>nul

echo Parando containers Docker...
docker-compose down

echo ✅ FlyQuest parado com sucesso!
pause
