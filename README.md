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

- Admin DECEA (admin@sarpas.fab.mil.br)
- Operador FAB (operador@sarpas.fab.mil.br)
- Analista Técnico (analista@sarpas.fab.mil.br)
- João Silva (joao.silva@sarpas.fab.mil.br)
- Maria Santos (maria.santos@sarpas.fab.mil.br)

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

### Criar repositório no GitHub

1. Acesse https://github.com/new
2. Nome: `fly-quest`
3. Descrição: "Sistema de Gestão de Pareceres Aeronáuticos - Laravel + Vue.js"
4. Público ou Privado (sua escolha)
5. **NÃO** marque "Add README" (já temos)

### Enviar código

```bash
cd fly-quest
git add .
git commit -m "Initial commit - FlyQuest v1.0"
git branch -M main
git remote add origin https://github.com/juliocsilvestre/fly-quest.git
git push -u origin main
```

## 👨‍💻 Autor

**Julio Silvestre**

- GitHub: [@juliocsilvestre](https://github.com/juliocsilvestre)
- Email: jcss.silvestre@gmail.com
