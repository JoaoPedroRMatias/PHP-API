# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project overview

This is a two-part repo:

- **Root** (`/`) — a minimal PHP REST API built with Slim 4, Doctrine ORM, and PHP-DI. Provides JWT auth and receives VM/container status via webhook, cached in Redis.
- **`front/`** — reserved for one or more Next.js frontends that consume the API. Each app lives in its own subfolder (`front/<app-name>/`); see `front/README.md`. There is currently no frontend checked in.

## Commands

Everything backend-related runs inside Docker.

```bash
cp .env.example .env          # fill in DB/Redis/JWT/webhook secrets first
docker compose up -d          # starts mysql_system, php_system, nginx_system, redis_system (API on :8080)
docker exec php_system composer install
docker exec php_system composer db        # orm:schema-tool:update --force — syncs DB schema from entity attributes
docker exec php_system composer proxies   # orm:generate-proxies
```

There are no automated tests, linter, or static analysis configured in this repo — don't assume `composer test` or similar exists.

Inspecting cached VM status directly:

```bash
docker exec -it redis_system redis-cli -a <REDIS_PASSWORD>
KEYS vm:*
GET vm:nome-da-vm
```

## Backend architecture

**Bootstrap** (`public/index.php`) builds the PHP-DI container from the definition files in `config/` (`doctrine.php`, `settings.php`, `repositories.php`, `redis.php`), wraps it in a Slim app via `DI\Bridge\Slim\Bridge`, then requires the route files in `config/routes/` (`system.php`, `auth.php`, `webhook.php`) before adding CORS middleware and running. Route groups attach `AuthMiddleware` or `WebhookMiddleware` directly in the route definitions, not globally.

**Layering**: `Controller` → `Service` → `Repository` → `Entity`, under `App/` with PSR-4 roots split per layer in `composer.json` (`App\`, `Service\`, `Repository\`, `Controller\`, `Traits\` all map into `App/`). Controllers extend `Controller\Controller`, which just pulls in `Traits\JsonTraits` for uniform JSON responses: `success($response, $data, $code=200)` wraps as `{result, error:false}`, `error($response, ['title','description','code'], $code)` wraps as `{error:true, message:{...}}`.

**DI**: dependencies are injected via `#[Inject]` attributes on public properties (not constructor injection) — see any Controller/Service for the pattern.

**Entities**: `App\Entity\EntityBase` is a `MappedSuperclass` giving every entity a UUID v4 `id` (via `ramsey/uuid`, generated in the constructor — not DB auto-increment) plus `created_at`/`updated_at`/`deleted_at`. There's no soft-delete filter wired up yet — `deleted_at` is just a column.

**Auth flow**: `POST /api/auth/login` (`AuthController` → `AuthService`) checks `password_verify` against `UserRepository::findByEmail`, then signs a JWT (HS256) with `firebase/php-jwt`. Note the token's actual expiry in `AuthService::login` is set to **1 year** (`365 * 24 * 3600`), not the 1h stated in `README.md` — trust the code. `AuthMiddleware` reads `Authorization: Bearer <token>`, decodes it, and attaches the payload to the request as the `user` attribute (accessed in controllers as `$request->getAttribute('user')`, e.g. `$user->sub` for the id).

**Webhook flow**: `WebhookMiddleware` checks `X-Webhook-Token` against `WEBHOOK_SECRET` via `hash_equals`. `WebhookController::post` currently just echoes back the parsed body — it does **not** persist anything to Redis yet, despite `README.md` describing a `vm:{hostname}` TTL-60s Redis cache. `RedisController::getStatus` (`GET /api/auth/status`) already reads from that `vm:*` key space, so the write side is the missing piece if picking this up.

**Push notifications**: `PushService` stores per-user Expo push tokens in a single Redis hash (`push_tokens`, keyed by user id) via `POST /api/auth/push-token`, and can broadcast to all stored tokens through Expo's push API (`sendToAll`) — this method isn't wired to any route yet.

**Config values** (`config/settings.php`) are pulled from `$_ENV` (loaded via `vlucas/phpdotenv` in both `public/index.php` and `config/cli-config.php`) and exposed to DI factories as named parameters (`db.host`, `redis.port`, `webhook.secret`, etc.) — add new env-backed config here rather than reading `$_ENV` ad hoc in services, though the middleware classes currently do read `$_ENV[...]` directly.

## Frontend

See `front/README.md` for conventions when adding a Next.js app under `front/`. Key points: check `node_modules/next/dist/docs/` for the installed Next major version before assuming API behavior (recent majors diverge from training data), and drive auth through the `POST /api/auth/login` → Bearer token flow described above.
