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
