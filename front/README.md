# Front

Diretório reservado para o(s) frontend(s) deste projeto base, construídos em **Next.js**.

---

## Propósito

Este projeto é uma **base** reutilizável: API PHP (Slim 4 + Doctrine + JWT + Redis) na raiz, e aqui em `front/` os clientes web que a consomem. Cada frontend vive em sua própria subpasta.

```
front/
└── <nome-do-app>/     # ex: front/admin, front/dashboard...
```

---

## Antes de começar um novo front

1. Rodar `npx create-next-app@latest` dentro de `front/<nome-do-app>`.
2. Verificar a versão do Next instalada — versões recentes (16+) têm mudanças relevantes em relação ao conhecimento de treino de LLMs. Checar `node_modules/next/dist/docs/` antes de assumir APIs ou convenções de versões antigas.
3. Configurar a URL da API via variável de ambiente (`NEXT_PUBLIC_API_URL` ou similar), nunca hardcoded.

---

## Integração com a API

A API roda em `http://localhost:8080` via Docker Compose (Nginx como proxy). Ver [README da raiz](../README.md) para subir o backend.

| Ação | Rota | Método | Auth |
|------|------|--------|------|
| Login | `/api/auth/login` | `POST` | — |
| Verificar token | `/api/auth` | `GET` | JWT |
| Status das VMs | `/api/auth/status` | `GET` | JWT |
| Salvar push token (Expo) | `/api/auth/push-token` | `POST` | JWT |

### Fluxo de autenticação

1. `POST /api/auth/login` com `{ email, password }` → retorna `{ token }`.
2. Enviar o token em requisições subsequentes: `Authorization: Bearer <token>`.
3. Token expira em 1h (JWT HS256) — tratar renovação/relogin no front.

---

## Convenções

- Sem comentários desnecessários no código; nomes claros substituem explicação.
- Assets estáticos organizados por tipo (`assets/js`, `assets/css`, `assets/images`) quando não usados os padrões do Next (`public/`, CSS Modules, etc).
- Variáveis sensíveis (URLs, chaves) sempre via `.env`, nunca commitadas.
