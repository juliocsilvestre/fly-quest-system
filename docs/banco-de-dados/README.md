# 🗄️ Banco de Dados - FlyQuest

## Visão Geral

Banco de dados **SQLite** estruturado para gerenciar áreas aeronáuticas e pareceres técnicos.

## 🏗️ Estrutura do Banco

### Diagrama ER (Entity-Relationship)

```
┌─────────────────────┐
│       USERS         │
├─────────────────────┤
│ 🔑 id               │
│    nome             │
│    email (UNIQUE)   │
│    password         │
│    perfil           │
│    created_at       │
│    updated_at       │
└─────────────────────┘
         │
         │ 1
         │
         │ N
         ▼
┌─────────────────────┐         ┌─────────────────────┐
│     PARECERES       │    N    │       AREAS         │
├─────────────────────┤ ────── │├─────────────────────┤
│ 🔑 id               │    1    │ 🔑 id               │
│ 🔗 user_id          │         │    nome             │
│ 🔗 area_id (NULL)   │─────────│    tipo             │
│    titulo           │         │    geojson          │
│    descricao        │         │    cor_exibicao     │
│    status           │         │    descricao        │
│    latitude         │         │    created_at       │
│    longitude        │         │    updated_at       │
│    observacoes      │         └─────────────────────┘
│    created_at       │
│    updated_at       │
└─────────────────────┘

Legenda:
🔑 = Primary Key
🔗 = Foreign Key
```

## 📊 Tabelas Detalhadas

### 1. **USERS** (Usuários)

Armazena informações dos usuários do sistema.

| Campo          | Tipo     | Descrição                | Constraints                 |
| -------------- | -------- | ------------------------ | --------------------------- |
| **id**         | INTEGER  | Identificador único      | PRIMARY KEY, AUTO_INCREMENT |
| **nome**       | TEXT     | Nome completo do usuário | NOT NULL                    |
| **email**      | TEXT     | Email de login           | UNIQUE, NOT NULL            |
| **password**   | TEXT     | Senha hash (bcrypt)      | NOT NULL                    |
| **perfil**     | TEXT     | Tipo de usuário          | DEFAULT 'operador'          |
| **created_at** | DATETIME | Data de criação          | DEFAULT CURRENT_TIMESTAMP   |
| **updated_at** | DATETIME | Data de atualização      | DEFAULT CURRENT_TIMESTAMP   |

#### Valores Possíveis para `perfil`:

- `admin` - Administrador do sistema
- `operador` - Operador padrão
- `analista` - Analista técnico

#### Índices:

```sql
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_perfil ON users(perfil);
```

---

### 2. **AREAS** (Áreas Aeronáuticas)

Armazena áreas de restrição/zona aeronáutica com geometria GeoJSON.

| Campo            | Tipo     | Descrição                    | Constraints                 |
| ---------------- | -------- | ---------------------------- | --------------------------- |
| **id**           | INTEGER  | Identificador único          | PRIMARY KEY, AUTO_INCREMENT |
| **nome**         | TEXT     | Nome da área                 | NOT NULL                    |
| **tipo**         | TEXT     | Tipo de área                 | DEFAULT 'restricao'         |
| **geojson**      | TEXT     | Geometria em formato GeoJSON | NOT NULL                    |
| **cor_exibicao** | TEXT     | Cor hexadecimal (#RRGGBB)    | DEFAULT '#FF0000'           |
| **descricao**    | TEXT     | Descrição detalhada          | NULLABLE                    |
| **created_at**   | DATETIME | Data de criação              | DEFAULT CURRENT_TIMESTAMP   |
| **updated_at**   | DATETIME | Data de atualização          | DEFAULT CURRENT_TIMESTAMP   |

#### Valores Possíveis para `tipo`:

- `restricao` - Zona de restrição
- `seguranca` - Zona de segurança
- `zona` - Zona de controle (TMA, CTR)

#### Formato GeoJSON:

```json
{
  "type": "Polygon",
  "coordinates": [
    [
      [-38.5, -3.75],
      [-38.45, -3.75],
      [-38.45, -3.7],
      [-38.5, -3.7],
      [-38.5, -3.75]
    ]
  ]
}
```

#### Índices:

```sql
CREATE INDEX idx_areas_tipo ON areas(tipo);
CREATE INDEX idx_areas_nome ON areas(nome);
```

---

### 3. **PARECERES** (Pareceres Técnicos)

Armazena pareceres técnicos associados a usuários e áreas.

| Campo           | Tipo     | Descrição                 | Constraints                       |
| --------------- | -------- | ------------------------- | --------------------------------- |
| **id**          | INTEGER  | Identificador único       | PRIMARY KEY, AUTO_INCREMENT       |
| **user_id**     | INTEGER  | ID do usuário responsável | FOREIGN KEY → users(id), NOT NULL |
| **area_id**     | INTEGER  | ID da área relacionada    | FOREIGN KEY → areas(id), NULLABLE |
| **titulo**      | TEXT     | Título do parecer         | NOT NULL                          |
| **descricao**   | TEXT     | Descrição completa        | NULLABLE                          |
| **status**      | TEXT     | Status do parecer         | DEFAULT 'pendente'                |
| **latitude**    | REAL     | Coordenada latitude       | NULLABLE                          |
| **longitude**   | REAL     | Coordenada longitude      | NULLABLE                          |
| **observacoes** | TEXT     | Observações adicionais    | NULLABLE                          |
| **created_at**  | DATETIME | Data de criação           | DEFAULT CURRENT_TIMESTAMP         |
| **updated_at**  | DATETIME | Data de atualização       | DEFAULT CURRENT_TIMESTAMP         |

#### Valores Possíveis para `status`:

- `pendente` - Aguardando análise
- `em_analise` - Em processo de análise
- `aprovado` - Parecer aprovado
- `rejeitado` - Parecer rejeitado

#### Índices:

```sql
CREATE INDEX idx_pareceres_user_id ON pareceres(user_id);
CREATE INDEX idx_pareceres_area_id ON pareceres(area_id);
CREATE INDEX idx_pareceres_status ON pareceres(status);
CREATE INDEX idx_pareceres_created_at ON pareceres(created_at);
```

---

## 🔗 Relacionamentos

### 1. **User → Pareceres** (1:N)

Um usuário pode ter **muitos** pareceres.

```sql
-- Obter todos os pareceres de um usuário
SELECT p.*
FROM pareceres p
WHERE p.user_id = 1;

-- Contagem de pareceres por usuário
SELECT u.nome, COUNT(p.id) as total_pareceres
FROM users u
LEFT JOIN pareceres p ON u.id = p.user_id
GROUP BY u.id;
```

**Eloquent:**

```php
$user = User::find(1);
$pareceres = $user->pareceres; // Todos os pareceres do usuário
```

---

### 2. **Area → Pareceres** (1:N)

Uma área pode ter **muitos** pareceres.

```sql
-- Obter todos os pareceres de uma área
SELECT p.*
FROM pareceres p
WHERE p.area_id = 5;

-- Áreas com mais pareceres
SELECT a.nome, COUNT(p.id) as total_pareceres
FROM areas a
LEFT JOIN pareceres p ON a.id = p.area_id
GROUP BY a.id
ORDER BY total_pareceres DESC;
```

**Eloquent:**

```php
$area = Area::find(5);
$pareceres = $area->pareceres; // Todos os pareceres da área
```

---

### 3. **Parecer → User** (N:1)

Muitos pareceres pertencem a **um** usuário.

```sql
-- Parecer com dados do usuário
SELECT p.*, u.nome as user_name, u.email
FROM pareceres p
JOIN users u ON p.user_id = u.id
WHERE p.id = 10;
```

**Eloquent:**

```php
$parecer = Parecer::find(10);
$usuario = $parecer->user; // Usuário que criou o parecer
```

---

### 4. **Parecer → Area** (N:1)

Muitos pareceres pertencem a **uma** área.

```sql
-- Parecer com dados da área
SELECT p.*, a.nome as area_nome, a.tipo as area_tipo
FROM pareceres p
LEFT JOIN areas a ON p.area_id = a.id
WHERE p.id = 15;
```

**Eloquent:**

```php
$parecer = Parecer::find(15);
$area = $parecer->area; // Área relacionada (pode ser null)
```

---

## 🔐 Integridade Referencial

### Foreign Keys

```sql
-- Parecer está vinculado a User
FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE

-- Parecer pode estar vinculado a Area (opcional)
FOREIGN KEY (area_id) REFERENCES areas(id) ON DELETE SET NULL
```

### Comportamentos:

| Ação             | Cascade  | Resultado                                |
| ---------------- | -------- | ---------------------------------------- |
| **Deletar User** | CASCADE  | Deleta todos os pareceres do usuário     |
| **Deletar Area** | SET NULL | Define `area_id` como NULL nos pareceres |

---

## 📈 Consultas Comuns

### 1. Estatísticas Gerais

```sql
-- Total de áreas, pareceres e usuários
SELECT
    (SELECT COUNT(*) FROM areas) as total_areas,
    (SELECT COUNT(*) FROM pareceres) as total_pareceres,
    (SELECT COUNT(*) FROM users) as total_users;
```

### 2. Pareceres por Status

```sql
SELECT
    status,
    COUNT(*) as total
FROM pareceres
GROUP BY status
ORDER BY total DESC;
```

### 3. Áreas por Tipo

```sql
SELECT
    tipo,
    COUNT(*) as total
FROM areas
GROUP BY tipo;
```

### 4. Top 5 Usuários com Mais Pareceres

```sql
SELECT
    u.nome,
    u.perfil,
    COUNT(p.id) as total_pareceres
FROM users u
LEFT JOIN pareceres p ON u.id = p.user_id
GROUP BY u.id
ORDER BY total_pareceres DESC
LIMIT 5;
```

### 5. Pareceres Recentes com Informações Completas

```sql
SELECT
    p.id,
    p.titulo,
    p.status,
    u.nome as user_name,
    a.nome as area_nome,
    p.created_at
FROM pareceres p
LEFT JOIN users u ON p.user_id = u.id
LEFT JOIN areas a ON p.area_id = a.id
ORDER BY p.created_at DESC
LIMIT 10;
```

### 6. Áreas sem Pareceres

```sql
SELECT a.*
FROM areas a
LEFT JOIN pareceres p ON a.id = p.area_id
WHERE p.id IS NULL;
```

### 7. Pareceres Pendentes por Área

```sql
SELECT
    a.nome as area,
    COUNT(p.id) as pareceres_pendentes
FROM areas a
LEFT JOIN pareceres p ON a.id = p.area_id AND p.status = 'pendente'
GROUP BY a.id
HAVING pareceres_pendentes > 0
ORDER BY pareceres_pendentes DESC;
```

---

## 🎯 Otimização e Performance

### 1. Índices Recomendados

```sql
-- Users
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_perfil ON users(perfil);

-- Areas
CREATE INDEX idx_areas_tipo ON areas(tipo);
CREATE INDEX idx_areas_nome ON areas(nome);

-- Pareceres
CREATE INDEX idx_pareceres_user_id ON pareceres(user_id);
CREATE INDEX idx_pareceres_area_id ON pareceres(area_id);
CREATE INDEX idx_pareceres_status ON pareceres(status);
CREATE INDEX idx_pareceres_created_at ON pareceres(created_at);

-- Índice composto para consultas frequentes
CREATE INDEX idx_pareceres_status_created ON pareceres(status, created_at);
```

### 2. Queries Otimizadas

```sql
-- ❌ Evite N+1 Problem
SELECT * FROM pareceres;
-- Para cada parecer, busca user e area separadamente

-- ✅ Use JOINs
SELECT p.*, u.nome as user_name, a.nome as area_nome
FROM pareceres p
LEFT JOIN users u ON p.user_id = u.id
LEFT JOIN areas a ON p.area_id = a.id;
```

---

## 🔄 Migrations (Laravel)

### Create Users Table

```php
Schema::create('users', function (Blueprint $table) {
    $table->id();
    $table->string('nome');
    $table->string('email')->unique();
    $table->string('password');
    $table->enum('perfil', ['admin', 'operador', 'analista'])->default('operador');
    $table->timestamps();

    $table->index('email');
    $table->index('perfil');
});
```

### Create Areas Table

```php
Schema::create('areas', function (Blueprint $table) {
    $table->id();
    $table->string('nome');
    $table->enum('tipo', ['restricao', 'seguranca', 'zona'])->default('restricao');
    $table->text('geojson');
    $table->string('cor_exibicao', 7)->default('#FF0000');
    $table->text('descricao')->nullable();
    $table->timestamps();

    $table->index('tipo');
    $table->index('nome');
});
```

### Create Pareceres Table

```php
Schema::create('pareceres', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->foreignId('area_id')->nullable()->constrained()->onDelete('set null');
    $table->string('titulo');
    $table->text('descricao')->nullable();
    $table->enum('status', ['pendente', 'em_analise', 'aprovado', 'rejeitado'])->default('pendente');
    $table->decimal('latitude', 10, 7)->nullable();
    $table->decimal('longitude', 10, 7)->nullable();
    $table->text('observacoes')->nullable();
    $table->timestamps();

    $table->index('user_id');
    $table->index('area_id');
    $table->index('status');
    $table->index('created_at');
});
```

---

## 📊 Dados de Exemplo

### Users

```sql
INSERT INTO users (nome, email, password, perfil) VALUES
('Admin', 'admin@flyquest.com', '$2y$10$...', 'admin'),
('Operador', 'operador@flyquest.com', '$2y$10$...', 'operador'),
('Analista Técnico', 'analista@flyquest.com', '$2y$10$...', 'analista');
```

### Areas

```sql
INSERT INTO areas (nome, tipo, geojson, cor_exibicao, descricao) VALUES
('Zona Restrita A1', 'restricao', '{"type":"Polygon",...}', '#FF0000', 'Área de restrição permanente'),
('TMA Fortaleza', 'zona', '{"type":"Polygon",...}', '#0000FF', 'Terminal de Controle');
```

### Pareceres

```sql
INSERT INTO pareceres (user_id, area_id, titulo, status, latitude, longitude) VALUES
(1, 1, 'Torre de Telecomunicações', 'aprovado', -3.7437, -38.4783),
(2, 2, 'Shopping Center', 'em_analise', -3.7320, -38.5000);
```

---

## 🔍 Backup e Restore

### Backup SQLite

```bash
# Copiar arquivo do banco
cp database/sarpas.db database/backup_sarpas_$(date +%Y%m%d).db

# Ou usar sqlite3
sqlite3 database/sarpas.db ".backup 'database/backup.db'"
```

### Restore

```bash
# Restaurar de backup
cp database/backup.db database/sarpas.db
```

---

## 📚 Conclusão

O banco de dados foi estruturado com:

- ✅ **Normalização**: 3ª Forma Normal (3FN)
- ✅ **Relacionamentos**: Foreign Keys bem definidas
- ✅ **Integridade**: Constraints e validações
- ✅ **Performance**: Índices estratégicos
- ✅ **Flexibilidade**: GeoJSON para geometrias
- ✅ **Escalabilidade**: Fácil migração para PostgreSQL/MySQL

---

**Desenvolvido com ❤️ pela equipe FlyQuest**
