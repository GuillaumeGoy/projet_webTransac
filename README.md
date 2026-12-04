# Tournament Management Platform

A web application designed to manage tournaments, games, and players built on a containerized backend.

## Architecture

This application manages relationship structures through a dedicated pivot system architecture:

- **Tournaments (`tournois`)** represent individual event venues.
- **Games (`jeus`)** exist independently and attach to tournaments via an intermediary pivot collection.
- **Players** are registered users associated with a specific tournament instance through a separate join table.

---

## Prerequisites

Before starting, ensure your system has the following dependencies installed:

- Docker
- Docker Compose

---

## Local Development Setup

Follow these steps sequentially to build containers, generate configuration values, and run your migration schemas.

### 1. Environment Configuration

Duplicate the configuration boilerplate template to build your default `.env` profile:

```bash
cp .env.example .env
```

### 2. Build and Start the Stack

Spin up the decoupled environment services (Apache, Composer, MySQL PHP engine) in detached mode:

```bash
docker compose up -d --build
```

### 3. Dependency Management

Install the necessary package frameworks securely inside your app container:

```bash
docker compose exec app composer install
```

### 4. Application Key Token Setup

Generate your application's unique hashing and encryption cryptographic key. This resolves MissingAppKeyException block errors:

```bash
docker compose exec app php artisan key:generate
```

### 5. Build Database Tables

Execute the structural table definitions. If running this for the first time or clearing structural schema conflicts (Base table already exists), use the fresh command to wipe the schema state clean:

```bash
docker compose exec app php artisan migrate:fresh
```

---

### 6. Seed the Database. 

```bash
docker compose exec app php artisan migrate:fresh --seed
```

## Utility Command Reference

Frequently used Docker Compose and Artisan execution aliases for this environment stack:

- **Stop environment services:** `docker compose down`
- **Restart environment services:** `docker compose restart`
- **Clear application configurations cache:** `docker compose exec app php artisan config:clear`
- **Clear global cache storage engine:** `docker compose exec app php artisan cache:clear`
- **Generate a new schema file component:** `docker compose exec app

## AI Agent Test Example

One of the feature test suites of this project was produced with an AI coding agent. This example documents the prompt used, the targeted criterion, the corresponding commit and the verifications performed — it can be used as the reference example during the project demonstration.

- **Agent:** OpenCode (Qwen model)
- **Targeted test / criterion:** `tests/Feature/AdministrationTest.php` — the `/administration` page must be accessible only to moderators (`mod` role, `EnsureManager` middleware), and a moderator must be able to change a user's role (`member`/`mod`) through `POST /administration/users/{user}/role`.
- **Corresponding commit:** `bc18946` ("Administration + seed + bouton equipes + API login/logout")

**Prompt given to the agent (in French, as used):**

> Crée la page /administration : accessible uniquement aux modérateurs (auth + middleware EnsureManager), avec les statistiques du site (compteurs utilisateurs, tournois, équipes, joueurs), la liste paginée des utilisateurs et un formulaire de changement de rôle membre/modérateur. Ajoute les tests feature correspondants.

**Verifications performed:**

- `docker compose exec app php artisan test --filter=AdministrationTest` → 5/5 tests pass (mod sees the page, member gets 403, promotion, demotion, invalid role rejected).
- Full test suite: 49 tests pass.
- Live verification: logged in as the seeded moderator, the page displays the statistics and the user list; a user's role was promoted then demoted through the real form; a regular member receives a 403.
