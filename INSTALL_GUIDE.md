# 🚀 FlyQuest - Instalação Simplificada

## Por que um único script?

Antes tínhamos vários scripts (`.bat`, `.sh`, `install`, `start`, `stop`) porque estávamos gerenciando **frontend e backend separadamente**. Agora usamos **Docker Compose** para orquestrar tudo junto!

## ✨ Como Funciona

### Docker Compose Unificado

O `docker-compose.yml` agora tem 2 serviços:

- **backend**: Lumen + Nginx + PHP-FPM (porta 8080)
- **frontend**: Vue + Vite + Node (porta 3000)

Tudo roda junto com um único comando!

---

## 📦 Instalação

### Pré-requisitos

- **Docker Desktop** instalado
- Nada mais! Sem Node.js, sem PHP, sem nada local!

### Instalar e Iniciar Tudo

**Windows:**

```powershell
.\setup.bat
```

**Linux/Mac:**

```bash
chmod +x setup.sh
./setup.sh
```

### O que o script faz:

1. ✅ Verifica se Docker está instalado
2. ✅ Cria estrutura de pastas
3. ✅ Builda backend (PHP, Composer, Nginx)
4. ✅ Builda frontend (Node, npm, Vite)
5. ✅ Configura banco SQLite com permissões corretas
6. ✅ Popula banco com dados iniciais
7. ✅ Inicia ambos os containers

### Tempo de instalação:

- **Primeira vez**: 2-3 minutos (build das imagens)
- **Próximas vezes**: 10-20 segundos

---

## 🌐 Acessar

Aguarde 30-60 segundos após o script e acesse:

- **Frontend (Interface)**: http://localhost:3000
- **Backend (API)**: http://localhost:8080/api

---

## 🛠️ Gerenciar o Projeto

### Iniciar containers (após parar)

```bash
docker-compose up -d
```

### Parar containers

```bash
docker-compose down
```

### Ver logs em tempo real

```bash
# Todos
docker-compose logs -f

# Apenas frontend
docker-compose logs -f frontend

# Apenas backend
docker-compose logs -f backend
```

### Ver status dos containers

```bash
docker-compose ps
```

### Reiniciar um serviço específico

```bash
docker-compose restart frontend
docker-compose restart backend
```

---

## 🔧 Comandos Úteis

### Executar comandos no backend

```bash
# Acessar shell do container
docker-compose exec backend bash

# Rodar comandos PHP
docker-compose exec backend php -v
docker-compose exec backend composer --version

# Ver banco de dados
docker-compose exec backend sqlite3 database/sarpas.db "SELECT * FROM areas;"
```

### Executar comandos no frontend

```bash
# Acessar shell do container
docker-compose exec frontend sh

# Instalar pacotes npm
docker-compose exec frontend npm install pacote-novo
```

### Rebuild completo (após mudanças no Dockerfile)

```bash
docker-compose down
docker-compose up -d --build
```

---

## 🐛 Troubleshooting

### Porta 3000 ou 8080 em uso

Pare o que está usando a porta ou mude no `docker-compose.yml`:

```yaml
ports:
  - "3001:3000" # Muda porta do frontend para 3001
  - "8081:80" # Muda porta do backend para 8081
```

### Frontend não instala dependências

```bash
docker-compose exec frontend npm install --force
docker-compose restart frontend
```

### Erro de permissão no banco

```bash
docker-compose exec backend chmod 666 database/sarpas.db
docker-compose exec backend chmod 777 database/
docker-compose exec backend chown -R www-data:www-data database/
```

### Resetar tudo do zero

```bash
docker-compose down -v
rm -rf database/sarpas.db
.\setup.bat  # ou ./setup.sh
```

---

## 📚 Estrutura de Arquivos

```
fly-quest-system/
├── docker-compose.yml          # Orquestração dos containers
├── Dockerfile                   # Build do backend
├── setup.bat / setup.sh        # Script único de instalação
│
├── frontend/                    # Vue 3 + Vite
│   ├── src/
│   ├── package.json
│   └── vite.config.js
│
├── app/                         # Lumen backend
├── routes/
├── database/
└── public/
```

---

## ❓ FAQ

### Por que Docker Compose?

- **Portabilidade**: Funciona igual em Windows, Mac, Linux
- **Isolamento**: Não polui sua máquina com dependências
- **Reprodutível**: Mesma versão para todo mundo
- **Simples**: Um comando roda tudo

### Preciso instalar Node.js ou PHP?

**Não!** Tudo roda dentro dos containers Docker.

### Como atualizar o projeto?

```bash
git pull
docker-compose down
.\setup.bat  # Rebuilda tudo
```

### Posso desenvolver normalmente?

**Sim!** Os volumes mapeiam suas pastas locais:

- Edite código local → Reflete no container
- Frontend com hot-reload (Vite)
- Backend recarrega automaticamente

---

## ✅ Vantagens do Sistema Atual

| Antes                                               | Agora                    |
| --------------------------------------------------- | ------------------------ |
| Múltiplos scripts (.bat, .sh, install, start, stop) | Um único script setup    |
| Node.js local obrigatório                           | Tudo em Docker           |
| Gerenciar frontend/backend separadamente            | Docker Compose orquestra |
| Configuração manual                                 | Automático               |
| 5-10 passos                                         | 1 comando                |

---

**FlyQuest** - Sistema unificado e profissional! 🚀
