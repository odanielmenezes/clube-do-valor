# Sistema de Orquestracao de Portfolios e Auditoria

Projeto desenvolvido com Laravel 10, PHP 8.2, Inertia.js e Vue.js 3.

## Stack

- Backend: Laravel 10, PHP 8.2, Jobs, Queues, API Resources, Services, DTOs
- Frontend: Inertia.js + Vue.js 3
- Banco local recomendado: SQLite

## Funcionalidades Entregues

- Consolidacao de portfolio via `GET /api/v1/portfolio/{client_id}`
- Integracoes externas mockadas:
	- `GET /api/external/alpha/investments?client_id={id}`
	- `GET /api/external/beta/portfolio/{id}`
- Regra Beta com latencia (2s) e 10% de erro HTTP 500
- Resiliencia na consolidacao (`partial_data=true` quando uma fonte falha)
- Tributacao:
	- Renda Fixa: 20%
	- Renda Variavel: 15%
- Taxa de consultoria de 0.5% sobre liquido apos impostos
- Geracao de relatorio assincrono:
	- `POST /api/v1/portfolio/{client_id}/report`
	- `GET /api/v1/reports/{id}/status`
- Dashboard com skeleton loaders, alerta de dados parciais, polling e modal de relatorio
- Feature test de consolidacao com `Http::fake()`

## Arquitetura (Resumo)

- `app/Services/PortfolioOrchestrationService.php`: orquestracao de regras de negocio
- `app/Integrations/*`: camada de integracao externa (Alpha/Beta)
- `app/DTOs/*`: transferencia de dados entre camadas
- `app/Http/Resources/*`: padronizacao de respostas da API
- `app/Jobs/GenerateAuditReportJob.php`: processamento de relatorio em background
- `app/Models/Report.php`: estados de relatorio centralizados (`PENDING`, `PROCESSING`, `COMPLETED`, `FAILED`)

## Como Rodar (Local)

Pre-requisitos:

- PHP 8.2+ com extensoes `pdo_sqlite` e `sqlite3`
- Composer
- Node.js 18+

### 1) Instalar dependencias

```bash
composer install
npm install
```

### 2) Configurar ambiente

```bash
cp .env.example .env
php artisan key:generate
```

No arquivo `.env`, manter os valores abaixo:

```dotenv
DB_CONNECTION=sqlite
DB_DATABASE="C:/caminho/absoluto/para/o/projeto/database/database.sqlite"
QUEUE_CONNECTION=sync

BROKER_ALPHA_URL=http://127.0.0.1:8001/api/external/alpha/investments
BROKER_BETA_URL=http://127.0.0.1:8001/api/external/beta/portfolio
```

### 3) Criar banco SQLite e migrar

```bash
mkdir -p database
touch database/database.sqlite
php artisan config:clear
php artisan migrate
```

### 4) Subir aplicacao (3 terminais)

Terminal A (app principal):

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Terminal B (mocks externos):

```bash
php artisan serve --host=127.0.0.1 --port=8001
```

Terminal C (Vite):

```bash
npm run dev
```

Acesse: `http://127.0.0.1:8000/dashboard`

## Opcional: Rodar com Laravel Sail (Docker)

Observacao: ambiente local acima foi o fluxo usado para validacao completa deste desafio.

```bash
cp .env.example .env
composer install
php artisan sail:install
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
```

## Testes

```bash
php artisan test
```

Teste principal:

- `tests/Feature/PortfolioConsolidationTest.php`

## Observabilidade

- Tempo de resposta e falhas das integracoes em logs (`duration_ms`, warnings/exceptions)
- Logs de inicio/fim/falha de job de relatorio

## Pergunta Teorica

### Como lidar com performance se o numero de corretoras subir para 20+?

Estrategia recomendada:

- Paralelizar as chamadas de integracao com pool/batch assincroso
- Definir timeout e circuit breaker por corretora
- Aplicar retry com backoff apenas para falhas transientes
- Introduzir cache de curta duracao para leituras repetidas
- Processar consolidacao em job e retornar resposta incremental no frontend
- Usar fila dedicada por tipo de corretora e priorizacao de workload
- Instrumentar latencia por corretora para autoscaling e alertas
- Persistir snapshots consolidados para leitura rapida em picos de carga

## Entregaveis

- Repositorio publico: a ser publicado pelo candidato
- Video explicativo (max 5 min): entregue separadamente
