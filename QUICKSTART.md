# 🚀 Guia de Início Rápido - FlyQuest

## Instalação em 3 Passos

### 1. Preparar Ambiente

```bash
# Clone o projeto
git clone <url-do-repositorio>
cd fly-quest-system

# Copie o arquivo de configuração
cp .env.example .env
```

### 2. Iniciar com Docker

```powershell
# Windows PowerShell
.\setup.bat

# Linux/Mac
chmod +x setup.sh
./setup.sh
```

> **Importante**: No Windows PowerShell, sempre use `.\` antes do nome do script

### 3. Acessar o Sistema

Abra seu navegador em:

- **Frontend**: http://localhost:3000
- **API**: http://localhost:8080/api

---

## 🎯 Principais Funcionalidades

### Mapa Interativo

1. **Visualizar Áreas**: Todas as áreas são exibidas automaticamente no mapa
2. **Adicionar Áreas**: Clique em "Nova Área", desenhe no mapa e salve
3. **Controle de Camadas**: Use o painel lateral para ativar/desativar camadas
4. **Zoom e Pan**: Use mouse ou touch para navegar no mapa

### Gerenciar Pareceres

1. Clique em "Novo Parecer"
2. Preencha os dados do formulário
3. Associe a uma área (opcional)
4. Acompanhe o status (Pendente, Em Análise, Aprovado, Rejeitado)

### Desenhar Áreas

1. Abra o modal "Nova Área"
2. Use as ferramentas de desenho do Leaflet:
   - **Polígono**: Para áreas irregulares
   - **Retângulo**: Para áreas retangulares
   - **Círculo**: Para zonas circulares
3. Escolha cor e preencha informações
4. Salve

---

## 📱 Uso em Dispositivos Móveis

### Navegação

- **Menu Inferior**: Acesso rápido às principais funções
- **Gestos**: Pinch to zoom, swipe para pan
- **Modais**: Ocupam tela inteira para melhor visualização

### Dicas Mobile

- Rotacione o dispositivo para visualização landscape
- Use dois dedos para zoom preciso
- Toque longo para mais opções

---

## 🛠️ Comandos Úteis

### Gerenciar Containers

```bash
# Iniciar
docker-compose up -d

# Parar
docker-compose stop

# Ver logs
docker-compose logs -f

# Acessar container
docker-compose exec app bash
```

### Banco de Dados

```bash
# Executar migrações
docker-compose exec app php artisan migrate

# Resetar banco com dados de teste
docker-compose exec app php artisan migrate:fresh --seed

# Acessar SQLite
docker-compose exec app sqlite3 database/sarpas.db
```

### Desenvolvimento

```bash
# Instalar dependências PHP
composer install

# Limpar cache
php artisan cache:clear
php artisan config:clear
```

---

## 🐛 Resolução de Problemas

### Container não inicia

```bash
# Verificar logs
docker-compose logs app

# Reconstruir
docker-compose down
docker-compose up -d --build
```

### Erro de permissão

```bash
# No Linux/Mac
chmod -R 777 storage database

# No Docker
docker-compose exec app chown -R www-data:www-data storage database
```

### Porta 8080 em uso

```yaml
# Edite docker-compose.yml
ports:
  - "8081:80" # Mudou para porta 8081
```

### Mapa não carrega

- Verifique conexão com internet (Leaflet usa CDN)
- Limpe cache do navegador
- Abra console do navegador (F12) para ver erros

---

## 📊 Dados de Teste

O sistema vem com dados de teste incluindo:

- **5 usuários** (admin, operador, analista)
- **7 áreas** de diferentes tipos
- **18 pareceres** com diversos status

**Senha padrão**: `password`

---

## 🔗 Links Úteis

- [Documentação Leaflet](https://leafletjs.com/)
- [Laravel Lumen Docs](https://lumen.laravel.com/docs)
- [Docker Docs](https://docs.docker.com/)

---

## 💡 Dicas de Uso

### Performance

- Desative camadas não utilizadas
- Use filtros para reduzir dados carregados
- Evite muitos polígonos complexos simultaneamente

### Organização

- Use cores consistentes por tipo de área
- Nomeie áreas de forma descritiva
- Mantenha descrições objetivas

### Segurança

- Altere senhas padrão
- Configure variáveis de ambiente (.env)
- Use HTTPS em produção

---

## 🎓 Próximos Passos

1. **Explore a API**: Teste os endpoints com Postman/Insomnia
2. **Personalize**: Ajuste cores e estilos no app.blade.php
3. **Integre**: Conecte com outros sistemas via API REST
4. **Expanda**: Adicione novos tipos de áreas e status

---

**Precisa de ajuda?**

- Consulte o README.md completo
- Abra uma issue no repositório
- Entre em contato: suporte@flyquest.com

---

Desenvolvido com ❤️ por FlyQuest
