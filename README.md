# 🛩️ FlyQuest - Sistema de Gestão Aeronáutica

Sistema moderno de gestão de pareceres aeronáuticos com visualização de áreas em mapa interativo.

## ✨ Stack Tecnológica

### Backend

- **Laravel Lumen 10** - Micro-framework PHP
- **Docker** - Containerização
- **Nginx + PHP-FPM** - Web server
- **SQLite** - Banco de dados

### Frontend

- **Vue 3.4** - Framework progressivo
- **Vite 5** - Build tool moderno
- **Pinia** - State management
- **Leaflet.js** - Mapas interativos
- **Sass** - CSS preprocessor

## 🚀 Quick Start

### Pré-requisitos

- Docker & Docker Compose
- Node.js 18+

### Instalação Completa (1 Comando)

**Windows PowerShell:**

```powershell
.\setup.bat
```

> **Nota**: No PowerShell, o `.\` é obrigatório para executar scripts locais

**Linux/Mac:**

```bash
chmod +x setup.sh
./setup.sh
```

O script instala e inicia **automaticamente**:

- ✅ Backend (Lumen + Docker)
- ✅ Frontend (Vue 3 + Vite)
- ✅ Banco de dados com dados iniciais

### Acesso

- **Frontend**: http://localhost:3000
- **Backend API**: http://localhost:8080/api

### Gerenciar

**Iniciar:**

```powershell
.\start.bat      # Windows PowerShell
./start.sh       # Linux/Mac
```

**Parar:**

```powershell
.\stop.bat       # Windows PowerShell
./stop.sh        # Linux/Mac
```

## 📦 Sem Docker (Desenvolvimento Local)

Se preferir rodar sem Docker:

```bash
# Instalar dependências
composer install

# Copiar arquivo de ambiente
cp .env.example .env

# Criar banco de dados
touch database/sarpas.db

# Executar migrações
php artisan migrate --seed

# Iniciar servidor
php -S localhost:8000 -t public
```

## � Sistema de Filas (Queue System)

O projeto implementa um **sistema de filas robusto** para processar tarefas assíncronas:

- ✅ **Processamento em background** de tarefas pesadas
- ✅ **2 workers automáticos** via Supervisor
- ✅ **Retry automático** em caso de falha
- ✅ **APIs prontas** para gerenciar filas

**Jobs disponíveis:**

- `ProcessParecerJob` - Processar pareceres com validações pesadas
- `SendEmailNotificationJob` - Enviar emails assíncronos
- `GenerateReportJob` - Gerar relatórios em background
- `ValidateCoordinatesJob` - Validar coordenadas com GPXz.io API 🌍

**Endpoints:**

```bash
POST /api/queue/process-parecer      # Adicionar parecer à fila
POST /api/queue/send-email           # Enviar email assíncrono
POST /api/queue/generate-report      # Gerar relatório
POST /api/queue/batch-process        # Processar múltiplos em lote
POST /api/queue/validate-coordinates # Validar coordenadas geográficas
GET  /api/queue/stats                # Estatísticas da fila
```

📖 **[Documentação Completa do Sistema de Filas](docs/QUEUE_SYSTEM.md)**  
🌍 **[Integração GPXz.io - Validação de Coordenadas](docs/GPXZ_INTEGRATION.md)**

## �🗄️ Migrações de Banco de Dados

O sistema utiliza migrations do Laravel para gerenciar o schema do banco:

```bash
# Executar migrações
php artisan migrate

# Reverter última migração
php artisan migrate:rollback

# Resetar banco e executar novamente
php artisan migrate:fresh

# Com dados de teste
php artisan migrate:fresh --seed
```

### Estrutura das Tabelas

**users**

- id, nome, email, password, perfil, timestamps

**areas**

- id, nome, tipo, geojson, cor_exibicao, descricao, timestamps

**pareceres**

- id, user_id, area_id, titulo, descricao, status, latitude, longitude, observacoes, timestamps

**jobs** (Sistema de Filas)

- id, queue, payload, attempts, reserved_at, available_at, created_at

**failed_jobs** (Jobs Falhados)

- id, uuid, connection, queue, payload, exception, failed_at

## 📡 API Endpoints

### Áreas

```
GET    /api/areas          - Listar todas as áreas
POST   /api/areas          - Criar nova área
GET    /api/areas/{id}     - Buscar área específica
PUT    /api/areas/{id}     - Atualizar área
DELETE /api/areas/{id}     - Deletar área
```

### Pareceres

```
GET    /api/pareceres          - Listar todos os pareceres
POST   /api/pareceres          - Criar novo parecer
GET    /api/pareceres/{id}     - Buscar parecer específico
PUT    /api/pareceres/{id}     - Atualizar parecer
DELETE /api/pareceres/{id}     - Deletar parecer
```

## 🗺️ Funcionalidades do Mapa

- **Visualização de Áreas**: Todas as áreas cadastradas são exibidas com cores personalizadas
- **Controle de Camadas**: Ative/desative camadas individualmente
- **Desenho de Áreas**: Ferramenta para desenhar polígonos, retângulos e círculos
- **Marcadores de Pareceres**: Visualize pareceres com latitude/longitude
- **Popup Informativo**: Clique nas áreas para ver detalhes
- **Base Maps**: Alterne entre OpenStreetMap e imagens de satélite

## 🎨 Interface

### Desktop

- Barra superior fixa com ações rápidas
- Controles flutuantes sobre o mapa
- Modais centralizados para cadastros

### Mobile

- Design otimizado touch-first
- Menu inferior com ícones
- Controles adaptados para telas pequenas
- Gestos intuitivos no mapa

## 🔧 Estrutura do Projeto

```
fly-quest-system/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # Controladores da API
│   │   └── Middleware/        # Middlewares (CORS, Auth)
│   └── Models/                # Models Eloquent
├── bootstrap/                 # Inicialização do Lumen
├── config/                    # Configurações
├── database/
│   ├── migrations/            # Migrações do banco
│   └── sarpas.db             # Banco SQLite
├── docker/
│   ├── nginx/                 # Configuração Nginx
│   └── supervisor/            # Configuração Supervisor
├── public/
│   └── index.php             # Entry point
├── resources/
│   └── views/                # Views Blade
├── routes/
│   ├── api.php               # Rotas API
│   └── web.php               # Rotas Web
├── docker-compose.yml        # Orquestração Docker
├── Dockerfile                # Imagem Docker
└── composer.json             # Dependências PHP
```

## 🛠️ Tecnologias Utilizadas

### Backend

- **PHP 8.2**: Linguagem base
- **Laravel Lumen 10**: Framework micro
- **Eloquent ORM**: Gerenciamento de dados
- **SQLite**: Banco de dados

### Frontend

- **HTML5/CSS3**: Estrutura e estilo
- **JavaScript ES6+**: Lógica da aplicação
- **Leaflet.js 1.9.4**: Biblioteca de mapas
- **Leaflet Draw**: Ferramentas de desenho
- **Font Awesome 6**: Ícones

### DevOps

- **Docker**: Containerização
- **Nginx**: Servidor web
- **PHP-FPM**: Processador PHP
- **Supervisor**: Gerenciador de processos

## 📱 Mobile First

O sistema foi desenvolvido com foco em dispositivos móveis:

- Layout responsivo com breakpoints otimizados
- Touch gestures no mapa
- Menu inferior para fácil acesso
- Modais adaptados para telas pequenas
- Otimização de performance para conexões lentas

## 🔐 Segurança

- CORS configurado
- Validação de dados no backend
- Prepared statements (proteção SQL injection)
- Headers de segurança no Nginx

## 📈 Performance

- Assets estáticos com cache de 1 ano
- Compressão gzip habilitada
- Lazy loading de camadas
- Otimização de queries do banco

## 🤝 Contribuindo

1. Fork o projeto
2. Crie uma branch para sua feature (`git checkout -b feature/AmazingFeature`)
3. Commit suas mudanças (`git commit -m 'Add some AmazingFeature'`)
4. Push para a branch (`git push origin feature/AmazingFeature`)
5. Abra um Pull Request

## 📄 Licença

Este projeto é proprietário da FlyQuest.

## 👥 Equipe

Desenvolvido com ❤️ pela equipe FlyQuest

## 📞 Suporte

Para suporte, envie um email para suporte@flyquest.com

---

**FlyQuest** - Transformando a gestão aeronáutica 🚀
