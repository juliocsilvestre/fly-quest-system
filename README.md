# FlyQuest - Laravel + Vue.js + API REST

Sistema de Gestão de Pareceres Aeronáuticos com backend Laravel-inspired e frontend Vue.js com CRUD completo

## 🔧 Stack Tecnológica

- **Backend**: PHP 8.2+ com padrão Laravel (Routes, Controllers, Models)
- **Frontend**: Vue.js 3 (CDN - sem build necessário)
- **API**: RESTful API completa com CORS
- **Banco**: SQLite local
- **Maps**: Leaflet.js
- **UI**: Bootstrap 5

## 🚀 Como Rodar

### 1. Iniciar servidor

```bash
cd fly-quest
php -S localhost:8002 -t public
```

### 2. Acessar

```
http://localhost:8002
```

### 3. Login

Use **qualquer email e senha** (sistema demo sem validação real)

**Sugestão**: admin@flyquest.com / password

## 📊 Dados Iniciais Incluídos

O projeto já vem com dados de demonstração prontos:

### Usuários (5)

- Admin (admin@flyquest.com)
- Operador (operador@flyquest.com)
- Analista Técnico (analista@flyquest.com)
- João Silva (joao.silva@flyquest.com)
- Maria Santos (maria.santos@flyquest.com)

**Senha padrão**: `password`

### Áreas Aeronáuticas (7)

- Zona Restrita A1
- Zona de Segurança B2
- TMA Fortaleza
- CTR Pinto Martins
- Zona Proibida P1
- Zona Restrita R2
- TMA Recife

### Pareceres (18)

Distribuídos entre os status:

- ✅ **Aprovados**: Torres, edifícios, hospitais
- 🔄 **Em Análise**: Shopping centers, parques eólicos
- ⏳ **Pendentes**: Condomínios, hotéis
- ❌ **Rejeitados**: Construções que excedem limites

## ✨ Funcionalidades Implementadas

### Dashboard

- ✅ Estatísticas em tempo real
- ✅ Total de pareceres
- ✅ Status (Pendentes, Aprovados, Rejeitados, Em Análise)

### Pareceres - CRUD Completo

- ✅ **CREATE**: Novo parecer com formulário completo
- ✅ **READ**: Listagem com tabela e filtros
- ✅ **UPDATE**: Edição inline com formulário
- ✅ **DELETE**: Remoção com confirmação

### Áreas - CRUD Completo

- ✅ **CREATE**: Nova área com GeoJSON
- ✅ **READ**: Listagem todas as áreas
- ✅ **UPDATE**: Edição de área
- ✅ **DELETE**: Remoção de área

### Mapa Interativo

- ✅ Visualização de áreas (polígonos GeoJSON)
- ✅ Marcadores de pareceres
- ✅ Popups com informações

## API Endpoints

### Autenticação

- POST /api/login
- POST /api/logout

### Pareceres

- GET /api/pareceres - Listar todos
- POST /api/pareceres - Criar novo
- GET /api/pareceres/{id} - Ver detalhes
- PUT /api/pareceres/{id} - Editar
- DELETE /api/pareceres/{id} - Deletar

### Áreas

- GET /api/areas - Listar todas
- POST /api/areas - Criar nova
- GET /api/areas/{id} - Ver detalhes
- PUT /api/areas/{id} - Editar
- DELETE /api/areas/{id} - Deletar

## 🚀 Deploy GitHub

### Repositório

**GitHub**: https://github.com/juliocsilvestre/fly-quest-system

### Clonar projeto

```bash
git clone https://github.com/juliocsilvestre/fly-quest-system.git
cd fly-quest-system
php -S localhost:8002 -t public
```

## 👨‍💻 Autor

**Julio Silvestre**

- GitHub: [@juliocsilvestre](https://github.com/juliocsilvestre)
- Email: jcss.silvestre@gmail.com
