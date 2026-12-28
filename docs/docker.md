# Docker Development Environment

## Services

- `app`: PHP 8.4-FPM application process.
- `nginx`: public HTTP server for Laravel's `public/` directory.
- `mysql`: MySQL 8.4 database.
- `redis`: cache, session, and queue backend.
- `queue`: Laravel Redis queue worker.
- `scheduler`: Laravel schedule runner.
- `node`: Vite asset development server.

MySQL and Redis are not published to host ports. Application HTTP is published on port `8080` and Vite on port `5173`.

## Start

On Windows, open Docker Desktop and wait until the engine is running.

```powershell
Copy-Item .env.example .env
docker compose up -d --build
```

The `.env` file is ignored by Git. Never commit a real application key or database password.

## Verify

```powershell
docker compose ps
curl.exe -I http://localhost:8080
curl.exe -I http://localhost:5173/@vite/client
docker compose exec app php artisan about
docker compose exec app php artisan db:show
docker compose exec redis redis-cli ping
docker compose exec app php artisan test
```

## Live Development

The workspace is bind-mounted into PHP, Nginx, queue, scheduler, and Node containers. PHP, Blade, and asset source changes are reflected without rebuilding the application image.

Rebuild after changing `Dockerfile`, PHP configuration, or system packages:

```powershell
docker compose build app queue scheduler
docker compose up -d
```

## Database and Queue Commands

```powershell
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed
docker compose exec app php artisan queue:work --tries=3
docker compose exec app php artisan schedule:work
```

## Persistent Data

- `mysql_data`: MySQL database files.
- `redis_data`: Redis append-only data.
- `app_vendor`: temporary container-side Composer vendor volume.
- `app_node_modules`: temporary container-side npm module volume.

Stop containers without deleting data:

```powershell
docker compose down
```

Delete the MySQL and Redis volumes only when you intentionally want to reset local data:

```powershell
docker compose down -v
```
