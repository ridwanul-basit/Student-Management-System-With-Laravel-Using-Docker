# Student Management System

A professional Laravel 13 student management application running entirely in Docker.

## Technology

- Laravel 13 / PHP 8.4
- Blade, Livewire, Tailwind CSS, and Alpine.js
- MySQL 8.4
- Redis 7.4
- Nginx
- PHP-FPM
- Docker Compose
- Vite 8

## Development with Docker

Requirements:

- Docker Desktop with the Linux engine
- PowerShell or Git Bash

Create the local environment file:

```powershell
Copy-Item .env.example .env
```

Replace the development placeholder credentials in `.env` before use. Start the services:

```powershell
docker compose up -d --build
```

The application is available at:

- Laravel: http://localhost:8080
- Vite: http://localhost:5173
- PHP-FPM: internal only
- MySQL: internal only
- Redis: internal only

## Authentication and Roles

Phase 3 provides:

- Livewire login and logout
- Account activation checks
- Fortify authentication features
- Login throttling
- Login history metadata
- Spatie role and permission seeding
- Server-side authorization
- Password, passkey, and 2FA database support

## Core Academic Modules

Phase 4 provides:

- Student search, pagination, registration, editing, and archival
- Private profile image upload validation
- Unique generated student numbers
- Teacher search, registration, and archival
- Unique generated employee numbers
- Guardian registration and student linking
- Academic year activation
- Classes, sections, and subjects
- Duplicate-safe, capacity-aware student enrollment
- Promotion that preserves prior enrollment history

## Operational Modules

Phase 5 provides:

- Daily attendance uniqueness for student/class/section/date
- Examination and subject scheduling
- Configurable grading and GPA point calculation
- Fee categories and student fee balances
- Transactional payment recording with outstanding-balance protection
- Targetable notice records

## Audit, Reports, and Background Work

Phase 6 provides:

- Append-only audit log records
- Event-driven audit logging
- Audit log search and access control
- CSV student report export
- Operational summary reports
- Queue-ready report and notification classes

Useful commands:

```powershell
# Service status
docker compose ps

# Laravel and container tools
docker compose exec app php artisan about
docker compose exec app php artisan test

# Logs
docker compose logs -f app
docker compose logs -f queue

# Stop containers while preserving named volumes
docker compose down
```

No migrations or seeders run automatically. Apply them explicitly:

```powershell
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed
```

Do not use `docker compose down -v` unless you intend to delete MySQL and Redis data.

More detail is available in [docs/docker.md](docs/docker.md).
