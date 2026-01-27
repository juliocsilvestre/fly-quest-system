# 🚀 Sistema de Filas - FlyQuest

## 📋 Índice

- [Visão Geral](#visão-geral)
- [Arquitetura](#arquitetura)
- [Configuração](#configuração)
- [Jobs Disponíveis](#jobs-disponíveis)
- [Como Usar](#como-usar)
- [API Endpoints](#api-endpoints)
- [Comandos CLI](#comandos-cli)
- [Monitoramento](#monitoramento)
- [Boas Práticas](#boas-práticas)

---

## 🎯 Visão Geral

O sistema de filas (Queue System) permite processar tarefas assíncronas de forma eficiente, melhorando significativamente a performance e experiência do usuário ao:

- ✅ **Processar tarefas pesadas em background** (relatórios, processamento de dados)
- ✅ **Enviar emails sem bloquear a requisição**
- ✅ **Processar múltiplos itens em lote**
- ✅ **Retry automático em caso de falha**
- ✅ **Escalar processamento com múltiplos workers**

### Por que usar filas?

**Sem filas (síncrono):**

```
Usuário faz requisição → Servidor processa (30s) → Resposta
❌ Usuário espera 30 segundos
❌ Timeout em tarefas longas
❌ Não escalável
```

**Com filas (assíncrono):**

```
Usuário faz requisição → Job adicionado à fila (100ms) → Resposta imediata
                      ↓
                Worker processa em background (30s)
✅ Usuário recebe resposta em 100ms
✅ Múltiplos workers podem processar simultaneamente
✅ Retry automático em caso de erro
```

---

## 🏗️ Arquitetura

### Componentes

```
┌─────────────────┐
│   Frontend      │
│   (Vue.js)      │
└────────┬────────┘
         │ HTTP POST /api/queue/...
         ↓
┌─────────────────────────────────┐
│      Backend (Lumen)            │
│  ┌─────────────────────────┐   │
│  │  QueueController         │   │
│  │  - dispatch() jobs       │   │
│  └───────────┬──────────────┘   │
│              ↓                   │
│  ┌─────────────────────────┐   │
│  │  Database Queue Driver   │   │
│  │  (jobs table)            │   │
│  └───────────┬──────────────┘   │
└──────────────┼──────────────────┘
               ↓
    ┌──────────────────────┐
    │  Queue Workers (2x)  │
    │  - Processa jobs     │
    │  - Retry automático  │
    │  - Logs              │
    └──────────────────────┘
```

### Driver: Database

Usamos o driver **database** que armazena os jobs na tabela `jobs` do SQLite. Vantagens:

- ✅ Sem dependências externas (Redis, RabbitMQ)
- ✅ Simplicidade de configuração
- ✅ Perfeito para pequeno/médio volume
- ✅ Transações garantidas

**Para grandes volumes (>10k jobs/hora)**, considere migrar para Redis.

---

## ⚙️ Configuração

### 1. Variáveis de Ambiente

Atualize o arquivo `.env`:

```bash
# Usar fila assíncrona com database
QUEUE_CONNECTION=database

# Para debug, pode usar sync (processamento síncrono)
# QUEUE_CONNECTION=sync
```

### 2. Executar Migrations

As migrations criam as tabelas necessárias:

```bash
# Via Docker
docker-compose exec backend php artisan migrate

# Local
php artisan migrate
```

**Tabelas criadas:**

- `jobs` - Jobs pendentes/processando
- `failed_jobs` - Jobs que falharam definitivamente

### 3. Workers Automáticos

Os **Queue Workers** já estão configurados no Supervisor e iniciam automaticamente com o Docker:

```ini
[program:queue-worker]
command=php /var/www/html/artisan queue:work --sleep=3 --tries=3 --max-time=3600
numprocs=2  # 2 workers simultâneos
autorestart=true
```

**Parâmetros:**

- `--sleep=3`: Aguarda 3s antes de verificar novos jobs
- `--tries=3`: Tenta até 3x antes de falhar
- `--max-time=3600`: Worker reinicia após 1 hora

---

## 💼 Jobs Disponíveis

### 1. ProcessParecerJob

**Função:** Processar pareceres com lógica pesada (validações, integrações externas)

**Arquivo:** [app/Jobs/ProcessParecerJob.php](../app/Jobs/ProcessParecerJob.php)

**Uso:**

```php
use App\Jobs\ProcessParecerJob;

// Adicionar à fila
ProcessParecerJob::dispatch($parecerId, [
    'auto_aprovar' => true
]);
```

**Características:**

- Tries: 3 tentativas
- Timeout: 120 segundos
- Queue: default

**Casos de uso:**

- Validar coordenadas com APIs externas
- Processar documentos/imagens
- Integrar com sistemas externos
- Auto-aprovação baseada em regras

---

### 2. SendEmailNotificationJob

**Função:** Enviar emails de forma assíncrona

**Arquivo:** [app/Jobs/SendEmailNotificationJob.php](../app/Jobs/SendEmailNotificationJob.php)

**Uso:**

```php
use App\Jobs\SendEmailNotificationJob;

SendEmailNotificationJob::dispatch(
    'usuario@example.com',
    'Parecer Aprovado',
    'Seu parecer #123 foi aprovado!'
);
```

**Características:**

- Tries: 3 tentativas
- Timeout: 60 segundos
- Queue: default

**Casos de uso:**

- Notificações de status
- Confirmações de cadastro
- Relatórios por email
- Alertas do sistema

---

### 3. GenerateReportJob

**Função:** Gerar relatórios pesados (CSV, PDF, Excel)

**Arquivo:** [app/Jobs/GenerateReportJob.php](../app/Jobs/GenerateReportJob.php)

**Uso:**

```php
use App\Jobs\GenerateReportJob;

// Adicionar à fila específica de relatórios
GenerateReportJob::dispatch('pareceres', [
    'status' => 'aprovado',
    'data_inicio' => '2024-01-01'
])->onQueue('reports');
```

**Características:**

- Tries: 2 tentativas
- Timeout: 300 segundos (5 min)
- Queue: reports (fila dedicada)

**Tipos de relatório:**

- `pareceres`: Relatório completo de pareceres
- `areas`: Relatório de áreas cadastradas

**Filtros disponíveis:**

- `status`: Filtrar por status
- `data_inicio`: Data inicial
- `data_fim`: Data final

---

## 🔌 API Endpoints

### POST /api/queue/process-parecer

Adicionar parecer à fila de processamento.

**Request:**

```json
{
  "parecer_id": 1,
  "auto_aprovar": true
}
```

**Response:**

```json
{
  "success": true,
  "message": "Parecer adicionado à fila de processamento",
  "parecer_id": 1
}
```

---

### POST /api/queue/send-email

Enviar email de forma assíncrona.

**Request:**

```json
{
  "email": "usuario@example.com",
  "assunto": "Bem-vindo ao FlyQuest",
  "mensagem": "Olá! Seu cadastro foi realizado com sucesso."
}
```

**Response:**

```json
{
  "success": true,
  "message": "Email adicionado à fila de envio"
}
```

---

### POST /api/queue/generate-report

Gerar relatório de forma assíncrona.

**Request:**

```json
{
  "tipo": "pareceres",
  "filtros": {
    "status": "aprovado",
    "data_inicio": "2024-01-01"
  }
}
```

**Response:**

```json
{
  "success": true,
  "message": "Relatório adicionado à fila de geração",
  "tipo": "pareceres"
}
```

---

### POST /api/queue/batch-process

Processar múltiplos pareceres em lote.

**Request:**

```json
{
  "parecer_ids": [1, 2, 3, 4, 5]
}
```

**Response:**

```json
{
  "success": true,
  "message": "5 pareceres adicionados à fila",
  "total": 5
}
```

**Nota:** Jobs são adicionados com delay progressivo (2s entre cada) para evitar sobrecarga.

---

### GET /api/queue/stats

Obter estatísticas da fila.

**Response:**

```json
{
  "success": true,
  "stats": {
    "jobs_pendentes": 15,
    "jobs_falhados": 2,
    "filas": {
      "default": 12,
      "reports": 3
    }
  },
  "ultimas_falhas": [
    {
      "queue": "default",
      "failed_at": "2024-01-26 10:30:00",
      "exception": "Connection timeout..."
    }
  ]
}
```

---

### DELETE /api/queue/clear-failed

Limpar jobs falhados.

**Response:**

```json
{
  "success": true,
  "message": "5 jobs falhados removidos"
}
```

---

## 🖥️ Comandos CLI

### Iniciar Worker Manualmente

```bash
# Processar jobs da fila default
php artisan queue:work

# Com opções
php artisan queue:work --sleep=3 --tries=3 --timeout=120

# Fila específica
php artisan queue:work --queue=reports

# Múltiplas filas (prioridade: high > default)
php artisan queue:work --queue=high,default
```

### Listar Jobs

```bash
# Ver jobs pendentes
php artisan queue:listen

# Debug mode
php artisan queue:work --verbose
```

### Limpar Filas

```bash
# Limpar jobs falhados
php artisan queue:flush

# Reiniciar workers
php artisan queue:restart
```

### Verificar Configuração

```bash
# Ver configuração de fila
php artisan config:show queue
```

---

## 📊 Monitoramento

### 1. Logs

Os logs dos workers são salvos em:

```
storage/logs/queue-worker.log
```

**Ver logs em tempo real:**

```bash
# Via Docker
docker-compose exec backend tail -f storage/logs/queue-worker.log

# Local
tail -f storage/logs/queue-worker.log
```

### 2. Verificar Workers Ativos

```bash
# Ver processos do supervisor
docker-compose exec backend supervisorctl status

# Saída esperada:
# queue-worker:queue-worker_00   RUNNING   pid 25
# queue-worker:queue-worker_01   RUNNING   pid 26
```

### 3. Dashboard de Filas

Use o endpoint `/api/queue/stats` para criar um dashboard customizado no frontend.

**Exemplo de integração:**

```javascript
// Buscar estatísticas a cada 5 segundos
setInterval(async () => {
  const response = await fetch("http://localhost:8080/api/queue/stats");
  const data = await response.json();

  console.log("Jobs pendentes:", data.stats.jobs_pendentes);
  console.log("Jobs falhados:", data.stats.jobs_falhados);
}, 5000);
```

### 4. Failed Jobs

Quando um job falha após todas as tentativas, ele é movido para `failed_jobs`:

```sql
SELECT * FROM failed_jobs ORDER BY failed_at DESC LIMIT 10;
```

**Tentar novamente um job falhado:**

```bash
# Retry de um job específico
php artisan queue:retry [job_id]

# Retry de todos os jobs falhados
php artisan queue:retry all
```

---

## 🎯 Boas Práticas

### 1. Use Filas para Tarefas Pesadas

✅ **Sim:**

- Envio de emails
- Geração de relatórios
- Processamento de imagens/vídeos
- Integrações com APIs externas
- Importação/exportação de dados em massa

❌ **Não:**

- Operações simples de CRUD
- Validações síncronas
- Consultas rápidas ao banco

### 2. Defina Timeouts Adequados

```php
class ProcessParecerJob implements ShouldQueue
{
    public $timeout = 120; // 2 minutos
    public $tries = 3;     // 3 tentativas
}
```

**Regras:**

- Jobs simples: 30-60s
- Jobs médios: 120-300s
- Jobs pesados: 600-1800s

### 3. Use Filas Específicas

Separe jobs por criticidade/tipo:

```php
// Fila de alta prioridade
SendEmailNotificationJob::dispatch($email, $assunto, $msg)
    ->onQueue('high');

// Fila de relatórios (baixa prioridade)
GenerateReportJob::dispatch($tipo, $filtros)
    ->onQueue('reports');
```

**Processar com prioridade:**

```bash
php artisan queue:work --queue=high,default,reports
```

### 4. Implemente Retry com Delay

```php
// Tentar novamente em 5 minutos
ProcessParecerJob::dispatch($id)
    ->retry(3)
    ->backoff([60, 300, 900]); // 1min, 5min, 15min
```

### 5. Use Eventos e Notificações

```php
class ProcessParecerJob implements ShouldQueue
{
    public function handle()
    {
        // ... processamento

        // Notificar sucesso
        event(new ParecerProcessado($this->parecerId));
    }

    public function failed(\Throwable $exception)
    {
        // Notificar falha
        Notification::send($admin, new JobFailed($this->parecerId));
    }
}
```

### 6. Monitore a Performance

```php
// Adicionar métricas
Log::info('Job iniciado', [
    'job' => self::class,
    'parecer_id' => $this->parecerId,
    'memory_start' => memory_get_usage()
]);

// ... processamento

Log::info('Job concluído', [
    'job' => self::class,
    'duration' => microtime(true) - $start,
    'memory_peak' => memory_get_peak_usage()
]);
```

### 7. Mantenha Jobs Idempotentes

Um job deve poder ser executado múltiplas vezes sem efeitos colaterais:

```php
public function handle()
{
    // ✅ Verificar se já foi processado
    $parecer = Parecer::find($this->parecerId);

    if ($parecer->status === 'processado') {
        Log::info('Parecer já processado, pulando...');
        return;
    }

    // ... processar
}
```

---

## 🔧 Troubleshooting

### Workers não estão processando

**1. Verificar se workers estão rodando:**

```bash
docker-compose exec backend supervisorctl status
```

**2. Reiniciar workers:**

```bash
docker-compose exec backend supervisorctl restart queue-worker:*
```

**3. Verificar logs:**

```bash
docker-compose exec backend tail -f storage/logs/queue-worker.log
```

### Jobs ficam travados

**Causa:** Worker travou ou timeout excedido

**Solução:**

```bash
# Reiniciar workers
php artisan queue:restart

# Limpar jobs órfãos (reservados há mais de 1 hora)
DELETE FROM jobs WHERE reserved_at < strftime('%s', 'now') - 3600;
```

### Performance lenta

**Otimizações:**

1. **Aumentar workers:**

```ini
# docker/supervisor/supervisord.conf
numprocs=4  # Era 2, agora 4 workers
```

2. **Usar múltiplas filas:**

```bash
php artisan queue:work --queue=high,default,low
```

3. **Considerar Redis:**

```env
QUEUE_CONNECTION=redis
```

---

## 📈 Escalabilidade

### Cenário Atual

- 2 workers simultâneos
- Database driver (SQLite)
- Adequado para: **~100-500 jobs/hora**

### Escalar para Produção

**1. Aumentar Workers (horizontal scaling):**

```ini
numprocs=10  # 10 workers
```

**2. Migrar para Redis:**

```env
QUEUE_CONNECTION=redis
REDIS_HOST=redis
REDIS_PASSWORD=null
REDIS_PORT=6379
```

**3. Servidor dedicado para workers:**

```yaml
# docker-compose.yml
worker:
  image: fly-quest-system-backend
  command: php artisan queue:work --sleep=1 --tries=3
  deploy:
    replicas: 5
```

**4. Usar Horizon (Laravel):**

- Dashboard visual
- Métricas em tempo real
- Balanceamento automático

---

## 🎓 Exemplo Completo

### Cenário: Aprovar 100 pareceres em lote

**1. Frontend envia requisição:**

```javascript
const parecerIds = [1, 2, 3, ...100];

const response = await fetch("http://localhost:8080/api/queue/batch-process", {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify({ parecer_ids: parecerIds }),
});
```

**2. Backend adiciona jobs à fila:**

```php
foreach ($parecerIds as $index => $parecerId) {
    ProcessParecerJob::dispatch($parecerId)
        ->delay(now()->addSeconds($index * 2));
}
```

**3. Workers processam em paralelo:**

```
Worker 1: Processando parecer #1 [██████████] OK (2s)
Worker 2: Processando parecer #2 [██████████] OK (2s)
Worker 1: Processando parecer #3 [██████████] OK (2s)
...
```

**4. Monitorar progresso:**

```javascript
setInterval(async () => {
  const stats = await fetch("/api/queue/stats").then((r) => r.json());
  console.log(`Processados: ${100 - stats.stats.jobs_pendentes}/100`);
}, 2000);
```

---

## 📚 Referências

- [Laravel Queues Documentation](https://laravel.com/docs/10.x/queues)
- [Supervisor Documentation](http://supervisord.org/)
- [Redis for Queues](https://redis.io/docs/manual/patterns/distributed-locks/)

---

**FlyQuest** - Sistema de Filas Implementado com Sucesso! 🚀
