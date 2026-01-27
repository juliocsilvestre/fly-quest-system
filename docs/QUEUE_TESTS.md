# 🧪 Teste do Sistema de Filas - FlyQuest

Este arquivo contém exemplos de requisições para testar o sistema de filas.

## 📋 Pré-requisitos

- Backend rodando: http://localhost:8080
- Database configurada com as tabelas de filas
- Queue workers ativos (2 workers rodando via Supervisor)

## 🧪 Testes

### 1. Verificar Estatísticas da Fila

```bash
curl http://localhost:8080/api/queue/stats
```

**Resposta esperada:**

```json
{
  "success": true,
  "stats": {
    "jobs_pendentes": 0,
    "jobs_falhados": 0,
    "filas": {
      "default": 0,
      "reports": 0
    }
  },
  "ultimas_falhas": []
}
```

---

### 2. Processar um Parecer Assíncrono

```bash
curl -X POST http://localhost:8080/api/queue/process-parecer \
  -H "Content-Type: application/json" \
  -d '{"parecer_id": 1, "auto_aprovar": true}'
```

**PowerShell:**

```powershell
Invoke-RestMethod -Uri "http://localhost:8080/api/queue/process-parecer" `
  -Method POST `
  -Headers @{"Content-Type"="application/json"} `
  -Body '{"parecer_id": 1, "auto_aprovar": true}'
```

**Resposta esperada:**

```json
{
  "success": true,
  "message": "Parecer adicionado à fila de processamento",
  "parecer_id": 1
}
```

**O que acontece:**

1. Job é adicionado à tabela `jobs`
2. Worker processa em background (2 segundos)
3. Logs são gravados em `storage/logs/queue-worker.log`

---

### 3. Enviar Email Assíncrono

```bash
curl -X POST http://localhost:8080/api/queue/send-email \
  -H "Content-Type: application/json" \
  -d '{
    "email": "usuario@example.com",
    "assunto": "Teste de Fila",
    "mensagem": "Este email foi enviado via sistema de filas!"
  }'
```

**PowerShell:**

```powershell
$body = @{
    email = "usuario@example.com"
    assunto = "Teste de Fila"
    mensagem = "Este email foi enviado via sistema de filas!"
} | ConvertTo-Json

Invoke-RestMethod -Uri "http://localhost:8080/api/queue/send-email" `
  -Method POST `
  -Headers @{"Content-Type"="application/json"} `
  -Body $body
```

---

### 4. Gerar Relatório Assíncrono

```bash
curl -X POST http://localhost:8080/api/queue/generate-report \
  -H "Content-Type: application/json" \
  -d '{
    "tipo": "pareceres",
    "filtros": {
      "status": "aprovado"
    }
  }'
```

**PowerShell:**

```powershell
$body = @{
    tipo = "pareceres"
    filtros = @{
        status = "aprovado"
    }
} | ConvertTo-Json

Invoke-RestMethod -Uri "http://localhost:8080/api/queue/generate-report" `
  -Method POST `
  -Headers @{"Content-Type"="application/json"} `
  -Body $body
```

**Nota:** Este job é adicionado à fila `reports` com delay de 5 segundos.

---

### 5. Processamento em Lote

```bash
curl -X POST http://localhost:8080/api/queue/batch-process \
  -H "Content-Type: application/json" \
  -d '{"parecer_ids": [1, 2, 3, 4, 5]}'
```

**PowerShell:**

```powershell
$body = @{
    parecer_ids = @(1, 2, 3, 4, 5)
} | ConvertTo-Json

Invoke-RestMethod -Uri "http://localhost:8080/api/queue/batch-process" `
  -Method POST `
  -Headers @{"Content-Type"="application/json"} `
  -Body $body
```

**O que acontece:**

- 5 jobs são criados
- Cada job tem delay progressivo (0s, 2s, 4s, 6s, 8s)
- Workers processam em paralelo

---

### 6. Monitorar Logs em Tempo Real

**Via Docker:**

```bash
docker-compose exec backend tail -f storage/logs/queue-worker.log
```

**PowerShell:**

```powershell
docker-compose exec backend tail -f storage/logs/queue-worker.log
```

**Saída esperada:**

```
[2026-01-26 22:00:00] local.INFO: Processando parecer #1 {"dados":{"auto_aprovar":true},"tentativa":1}
[2026-01-26 22:00:02] local.INFO: Parecer #1 processado com sucesso
```

---

### 7. Verificar Status do Supervisor

```bash
docker-compose exec backend supervisorctl status
```

**Saída esperada:**

```
nginx                  RUNNING   pid 8, uptime 0:05:23
php-fpm                RUNNING   pid 7, uptime 0:05:23
queue-worker_00        RUNNING   pid 9, uptime 0:05:23
queue-worker_01        RUNNING   pid 10, uptime 0:05:23
```

---

### 8. Reiniciar Workers

Se precisar reiniciar os workers (após mudanças no código dos Jobs):

```bash
docker-compose exec backend supervisorctl restart queue-worker:*
```

Ou usar o comando artisan:

```bash
docker-compose exec backend php artisan queue:restart
```

---

### 9. Consultar Tabela de Jobs

**Jobs pendentes:**

```sql
SELECT * FROM jobs ORDER BY created_at DESC;
```

**Jobs falhados:**

```sql
SELECT * FROM failed_jobs ORDER BY failed_at DESC;
```

**Via Docker:**

```bash
docker-compose exec backend sqlite3 database/sarpas.db "SELECT * FROM jobs;"
```

---

### 10. Limpar Jobs Falhados

```bash
curl -X DELETE http://localhost:8080/api/queue/clear-failed
```

**PowerShell:**

```powershell
Invoke-RestMethod -Uri "http://localhost:8080/api/queue/clear-failed" `
  -Method DELETE
```

---

## 🧩 Teste Completo - Fluxo End-to-End

Execute este script PowerShell para testar todo o sistema:

```powershell
# 1. Verificar estatísticas iniciais
Write-Host "=== 1. Estatísticas Iniciais ===" -ForegroundColor Cyan
$stats = Invoke-RestMethod -Uri "http://localhost:8080/api/queue/stats"
Write-Host "Jobs pendentes: $($stats.stats.jobs_pendentes)" -ForegroundColor Yellow

# 2. Adicionar job de parecer
Write-Host "`n=== 2. Adicionando Parecer à Fila ===" -ForegroundColor Cyan
$body = @{ parecer_id = 1; auto_aprovar = $true } | ConvertTo-Json
$result = Invoke-RestMethod -Uri "http://localhost:8080/api/queue/process-parecer" `
  -Method POST -Headers @{"Content-Type"="application/json"} -Body $body
Write-Host $result.message -ForegroundColor Green

# 3. Adicionar job de email
Write-Host "`n=== 3. Adicionando Email à Fila ===" -ForegroundColor Cyan
$body = @{
    email = "teste@flyquest.com"
    assunto = "Teste Automático"
    mensagem = "Sistema de filas funcionando!"
} | ConvertTo-Json
$result = Invoke-RestMethod -Uri "http://localhost:8080/api/queue/send-email" `
  -Method POST -Headers @{"Content-Type"="application/json"} -Body $body
Write-Host $result.message -ForegroundColor Green

# 4. Processar em lote
Write-Host "`n=== 4. Processamento em Lote ===" -ForegroundColor Cyan
$body = @{ parecer_ids = @(1, 2, 3) } | ConvertTo-Json
$result = Invoke-RestMethod -Uri "http://localhost:8080/api/queue/batch-process" `
  -Method POST -Headers @{"Content-Type"="application/json"} -Body $body
Write-Host $result.message -ForegroundColor Green

# 5. Ver estatísticas após adicionar jobs
Write-Host "`n=== 5. Estatísticas Após Jobs ===" -ForegroundColor Cyan
Start-Sleep -Seconds 2
$stats = Invoke-RestMethod -Uri "http://localhost:8080/api/queue/stats"
Write-Host "Jobs pendentes: $($stats.stats.jobs_pendentes)" -ForegroundColor Yellow

# 6. Aguardar processamento
Write-Host "`n=== 6. Aguardando Processamento (10s) ===" -ForegroundColor Cyan
Start-Sleep -Seconds 10

# 7. Verificar estatísticas finais
Write-Host "`n=== 7. Estatísticas Finais ===" -ForegroundColor Cyan
$stats = Invoke-RestMethod -Uri "http://localhost:8080/api/queue/stats"
Write-Host "Jobs pendentes: $($stats.stats.jobs_pendentes)" -ForegroundColor Yellow
Write-Host "Jobs falhados: $($stats.stats.jobs_falhados)" -ForegroundColor $(if($stats.stats.jobs_falhados -gt 0){"Red"}else{"Green"})

Write-Host "`n=== ✅ Teste Completo! ===" -ForegroundColor Green
```

---

## 📊 Dashboard de Monitoramento (HTML)

Crie um arquivo `queue-monitor.html` para monitorar a fila em tempo real:

```html
<!DOCTYPE html>
<html>
  <head>
    <title>FlyQuest - Queue Monitor</title>
    <style>
      body {
        font-family: Arial;
        padding: 20px;
        background: #f5f5f5;
      }
      .card {
        background: white;
        padding: 20px;
        margin: 10px 0;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      }
      .stat {
        display: inline-block;
        margin: 10px 20px;
      }
      .number {
        font-size: 48px;
        font-weight: bold;
        color: #2196f3;
      }
      .label {
        color: #666;
      }
      button {
        padding: 10px 20px;
        margin: 5px;
        cursor: pointer;
      }
    </style>
  </head>
  <body>
    <h1>🚀 FlyQuest - Queue Monitor</h1>

    <div class="card">
      <h2>Estatísticas</h2>
      <div class="stat">
        <div class="number" id="pending">-</div>
        <div class="label">Jobs Pendentes</div>
      </div>
      <div class="stat">
        <div class="number" id="failed">-</div>
        <div class="label">Jobs Falhados</div>
      </div>
    </div>

    <div class="card">
      <h2>Ações Rápidas</h2>
      <button onclick="testQueue()">Testar Fila</button>
      <button onclick="clearFailed()">Limpar Falhados</button>
      <button onclick="refresh()">Atualizar</button>
    </div>

    <script>
      const API_URL = "http://localhost:8080/api";

      async function refresh() {
        const res = await fetch(`${API_URL}/queue/stats`);
        const data = await res.json();
        document.getElementById("pending").textContent =
          data.stats.jobs_pendentes;
        document.getElementById("failed").textContent =
          data.stats.jobs_falhados;
      }

      async function testQueue() {
        await fetch(`${API_URL}/queue/process-parecer`, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ parecer_id: 1, auto_aprovar: true }),
        });
        alert("Job adicionado à fila!");
        setTimeout(refresh, 1000);
      }

      async function clearFailed() {
        await fetch(`${API_URL}/queue/clear-failed`, { method: "DELETE" });
        alert("Jobs falhados limpos!");
        refresh();
      }

      // Auto-refresh a cada 5 segundos
      setInterval(refresh, 5000);
      refresh();
    </script>
  </body>
</html>
```

---

## ✅ Checklist de Funcionamento

- [ ] 2 workers rodando (`supervisorctl status`)
- [ ] Endpoint `/api/queue/stats` retorna dados
- [ ] Jobs são adicionados à tabela `jobs`
- [ ] Jobs são processados (tabela `jobs` fica vazia)
- [ ] Logs aparecem em `storage/logs/queue-worker.log`
- [ ] Retry automático funciona (simular erro)
- [ ] Jobs falhados vão para `failed_jobs`

---

**FlyQuest** - Sistema de Filas Testado com Sucesso! 🚀
