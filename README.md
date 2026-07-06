# PHP API

**API RESTful minimalista com autenticação JWT e monitoramento de VMs via Redis.**

Construída com Slim 4, Doctrine ORM e PHP-DI. Recebe status de containers Docker de múltiplas VMs via webhook e expõe os dados autenticados via JWT.

---

## Funcionalidades

- Autenticação com JWT (HS256, 1h de expiração)
- Webhook protegido por token para receber status de VMs
- Armazenamento no Redis com TTL automático (60s) — VMs inativas somem sozinhas
- Push notifications via Expo (token salvo por usuário no Redis)
- Injeção de dependência via PHP-DI com atributos PHP 8
- UUID v4 como identificador de entidades
- Estrutura em camadas: Controller → Service → Repository → Entity

---

## Requisitos

- Docker e Docker Compose
- PHP 8.3+ (se rodar local)
- Composer

---

## Instalação

```bash
# 1. Copiar variáveis de ambiente
cp .env.example .env
# Preencher .env com suas credenciais

# 2. Subir containers
docker compose up -d

# 3. Instalar dependências
docker exec php_smt composer install

# 4. Criar tabelas
docker exec php_smt composer db
```

---

## Rotas

| Método | Rota | Auth | Descrição |
|--------|------|------|-----------|
| `GET` | `/api` | — | Health check |
| `POST` | `/api/auth/login` | — | Login, retorna JWT |
| `GET` | `/api/auth` | JWT | Verifica token |
| `GET` | `/api/auth/status` | JWT | Lista status das VMs no Redis |
| `POST` | `/api/auth/push-token` | JWT | Salva push token (Expo) do usuário |
| `POST` | `/webhook` | X-Webhook-Token | Recebe status de VM |

### Login

```bash
curl -X POST http://localhost:8080/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email": "user@email.com", "password": "senha"}'
```

### Rotas protegidas

```bash
curl http://localhost:8080/api/auth/status \
  -H "Authorization: Bearer <token>"
```

### Webhook

```bash
curl -X POST http://localhost:8080/webhook \
  -H "Content-Type: application/json" \
  -H "X-Webhook-Token: <WEBHOOK_SECRET>" \
  -d '{"host": "vm-01", "link": "up", "http_code": "200", "containers": {...}}'
```

---

## Stack

| Componente | Versão | Função |
|------------|--------|--------|
| PHP | 8.3-FPM | Runtime |
| Slim | ^4.0 | Roteamento HTTP |
| Doctrine ORM | ^3.0 | ORM / banco de dados |
| PHP-DI | ^7.0 | Injeção de dependência |
| MySQL | 8.0.35 | Persistência |
| Redis | 7.2 | Cache de status das VMs |
| Nginx | 1.27 | Proxy reverso |
| firebase/php-jwt | ^7.1 | Geração e validação de JWT |
| ramsey/uuid | ^4.9 | Geração de UUID v4 |
| predis/predis | ^3.5 | Cliente Redis |

---

## Estrutura

```
App/
├── Controller/        # Recebe requisições HTTP
├── Entity/            # Mapeamento Doctrine (UUID como ID)
├── Middleware/        # AuthMiddleware, WebhookMiddleware
├── Repository/        # Consultas ao banco
├── Service/           # Lógica de negócio
└── Traits/            # JsonTraits (success / error)

config/
├── doctrine.php       # EntityManager
├── redis.php          # Cliente Predis
├── repositories.php   # Registro DI
├── routes/            # system.php, auth.php, webhook.php
└── settings.php       # Variáveis de ambiente → DI

front/                 # Frontend(s) em Next.js — ver front/README.md
```

---

## Frontend

Este é um projeto **base**: a API acima serve de backend para um ou mais frontends em Next.js, organizados em `front/<nome-do-app>/`. Detalhes de integração (rotas consumidas, fluxo de auth, convenções) em [front/README.md](front/README.md).

---

## Variáveis de ambiente

| Variável | Descrição |
|----------|-----------|
| `HOST` | Host do MySQL |
| `DBNAME` | Nome do banco |
| `USERNAME` | Usuário do banco |
| `PASSWORD` | Senha do banco |
| `PORT` | Porta do MySQL (padrão: 3306) |
| `JWT_SECRET` | Chave secreta para assinar JWTs |
| `REDIS_HOST` | Host do Redis |
| `REDIS_PORT` | Porta do Redis (padrão: 6379) |
| `REDIS_PASSWORD` | Senha do Redis |
| `WEBHOOK_SECRET` | Token de autenticação do webhook |

---

## Monitoramento de VMs

O script `aliveops.sh` roda via cron a cada minuto em cada VM, envia status dos containers e do link para `/webhook`. Os dados ficam no Redis com chave `vm:{hostname}` e expiram em 60 segundos automaticamente.

Consulta via Redis CLI:

```bash
docker exec -it redis_smt redis-cli -a <REDIS_PASSWORD>
KEYS vm:*
GET vm:nome-da-vm
TTL vm:nome-da-vm
```

---

**Autor:** João Matias — [joaopedrord2001@gmail.com](mailto:joaopedrord2001@gmail.com)
