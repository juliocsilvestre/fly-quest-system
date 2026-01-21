# 🚀 Guia de Instalação - FlyQuest

## Para Instalar em Outro PC

### 📋 Pré-requisitos

1. **Docker Desktop** instalado

   - Windows: https://www.docker.com/products/docker-desktop
   - Linux: `sudo apt install docker docker-compose`
   - Mac: https://www.docker.com/products/docker-desktop

2. **Git** instalado (opcional, mas recomendado)
   - https://git-scm.com/downloads

---

## 🖥️ Instalação no Windows

### Passo 1: Baixar o Projeto

```powershell
# Se tiver Git
git clone <url-do-repositorio>
cd fly-quest-system

# Ou baixe o ZIP e extraia
```

### Passo 2: Executar o Script de Instalação

```powershell
# No PowerShell ou CMD, dentro da pasta do projeto
.\install.bat
```

### Passo 3: Aguardar

O script irá:

- ✅ Criar diretórios necessários
- ✅ Construir imagem Docker (3-5 minutos)
- ✅ Iniciar containers
- ✅ Instalar dependências PHP
- ✅ Popular banco de dados

### Passo 4: Acessar

Abra o navegador em: **http://localhost:8080**

---

## 🐧 Instalação no Linux

### Passo 1: Baixar o Projeto

```bash
# Se tiver Git
git clone <url-do-repositorio>
cd fly-quest-system

# Ou baixe o ZIP e extraia
```

### Passo 2: Dar permissão e executar

```bash
chmod +x install.sh
./install.sh
```

### Passo 3: Aguardar

O script irá fazer toda a instalação automaticamente.

### Passo 4: Acessar

Abra o navegador em: **http://localhost:8080**

---

## 🍎 Instalação no Mac

### Passo 1: Baixar o Projeto

```bash
git clone <url-do-repositorio>
cd fly-quest-system
```

### Passo 2: Executar

```bash
chmod +x install.sh
./install.sh
```

### Passo 3: Acessar

Abra o navegador em: **http://localhost:8080**

---

## 🔧 Comandos Manuais (Se o script não funcionar)

### Windows (PowerShell)

```powershell
# 1. Criar arquivo .env
Copy-Item .env.example .env

# 2. Criar diretórios
New-Item -ItemType Directory -Path storage\logs -Force
New-Item -ItemType Directory -Path database -Force

# 3. Iniciar Docker
docker-compose up -d --build

# 4. Aguardar 30 segundos
Start-Sleep -Seconds 30

# 5. Instalar dependências
docker-compose exec app composer install --no-interaction

# 6. Popular banco
Get-Content database\init.sql | docker-compose exec -T app sqlite3 database/sarpas.db

# 7. Acessar http://localhost:8080
```

### Linux/Mac (Bash)

```bash
# 1. Criar arquivo .env
cp .env.example .env

# 2. Criar diretórios
mkdir -p storage/logs database

# 3. Iniciar Docker
docker-compose up -d --build

# 4. Aguardar 30 segundos
sleep 30

# 5. Instalar dependências
docker-compose exec app composer install --no-interaction

# 6. Popular banco
cat database/init.sql | docker-compose exec -T app sqlite3 database/sarpas.db

# 7. Acessar http://localhost:8080
```

---

## ✅ Verificar se está Funcionando

### 1. Verificar Containers

```bash
docker ps
```

Deve mostrar:

```
CONTAINER ID   IMAGE                  STATUS         PORTS
xxx            fly-quest-system-app   Up X minutes   0.0.0.0:8080->80/tcp
```

### 2. Testar API

```bash
# Windows (PowerShell)
Invoke-WebRequest -Uri http://localhost:8080/api/areas -UseBasicParsing

# Linux/Mac (Bash)
curl http://localhost:8080/api/areas
```

Deve retornar JSON com áreas cadastradas.

### 3. Abrir no Navegador

http://localhost:8080

Deve mostrar o mapa com áreas.

---

## 🛠️ Gerenciar o Projeto

### Iniciar

```bash
docker-compose up -d
```

### Parar

```bash
docker-compose stop
```

### Reiniciar

```bash
docker-compose restart
```

### Ver Logs

```bash
docker-compose logs -f
```

### Acessar Shell do Container

```bash
docker-compose exec app bash
```

### Parar e Remover Tudo

```bash
docker-compose down
```

---

## 🐛 Problemas Comuns

### Erro: "Porta 8080 já em uso"

**Solução 1:** Pare o que está usando a porta 8080

**Solução 2:** Altere a porta no `docker-compose.yml`:

```yaml
ports:
  - "8081:80" # Mude para 8081
```

Então acesse: http://localhost:8081

---

### Erro: "Docker não encontrado"

**Solução:** Instale o Docker Desktop:

- Windows/Mac: https://www.docker.com/products/docker-desktop
- Linux: `sudo apt install docker docker-compose`

---

### Erro: "Cannot connect to Docker daemon"

**Solução Windows/Mac:** Inicie o Docker Desktop

**Solução Linux:**

```bash
sudo systemctl start docker
sudo usermod -aG docker $USER
# Faça logout e login novamente
```

---

### Erro: "Dependências não instaladas"

**Solução:**

```bash
docker-compose exec app composer install --no-interaction
```

---

### Erro: "Network Error" ao criar área

**Causa:** Permissões do banco SQLite ou CORS

**Solução:**

```bash
docker-compose exec app chmod 666 database/sarpas.db
docker-compose exec app chmod 777 database/
docker-compose exec app chown -R www-data:www-data database/
docker-compose restart app
```

**Solução Windows:**

```powershell
Get-Content database\init.sql | docker-compose exec -T app sqlite3 database/sarpas.db
```

**Solução Linux/Mac:**

```bash
cat database/init.sql | docker-compose exec -T app sqlite3 database/sarpas.db
```

---

### Mapa não carrega

**Solução:**

1. Verifique conexão com internet (Leaflet usa CDN)
2. Abra o console do navegador (F12)
3. Verifique erros JavaScript

---

## 📦 Atualizar o Projeto

### Se baixou atualização

```bash
# 1. Parar containers
docker-compose down

# 2. Puxar atualizações (se Git)
git pull

# 3. Reconstruir
docker-compose up -d --build

# 4. Reinstalar dependências
docker-compose exec app composer install --no-interaction
```

---

## 🔄 Resetar Projeto Completamente

```bash
# Parar e remover tudo
docker-compose down -v

# Remover banco
rm database/sarpas.db

# Reinstalar
# Windows
.\install.bat

# Linux/Mac
./install.sh
```

---

## 📊 Comandos Úteis

### Ver todas as áreas

```bash
docker-compose exec app sqlite3 database/sarpas.db "SELECT * FROM areas;"
```

### Contar pareceres

```bash
docker-compose exec app sqlite3 database/sarpas.db "SELECT COUNT(*) FROM pareceres;"
```

### Backup do banco

```bash
# Windows
Copy-Item database\sarpas.db database\backup_sarpas.db

# Linux/Mac
cp database/sarpas.db database/backup_sarpas.db
```

---

## 📞 Suporte

Se nada funcionar:

1. ✅ Verifique se Docker está instalado: `docker --version`
2. ✅ Verifique se Docker está rodando: `docker ps`
3. ✅ Veja os logs: `docker-compose logs`
4. ✅ Tente os comandos manuais acima
5. ✅ Entre em contato: suporte@flyquest.com

---

## ✨ Resumo Rápido

```bash
# 1 LINHA - Instalar tudo (Backend + Frontend)
# Windows
.\install.bat

# Linux/Mac
chmod +x install.sh && ./install.sh

# Acessar
Frontend: http://localhost:3000
Backend:  http://localhost:8080/api
```

## 📊 O Que o Script Faz

1. ✅ Verifica pré-requisitos (Docker + Node.js)
2. ✅ Configura ambiente (.env)
3. ✅ Cria diretórios necessários
4. ✅ Builda imagem Docker
5. ✅ Inicia containers (Nginx + PHP-FPM)
6. ✅ Instala 104 pacotes PHP via Composer
7. ✅ Cria banco SQLite e popula com 7 áreas
8. ✅ Instala dependências Vue (node_modules)
9. ✅ Inicia servidor Vite em background
10. ✅ Mostra URLs e estatísticas

---

**FlyQuest** - Sistema funcionando em qualquer PC com Docker! 🚀
