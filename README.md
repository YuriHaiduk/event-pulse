# EventPulse

The project simulates analytics events, stores them in ClickHouse, calculates dashboard metrics, and pushes live updates to the browser without refreshing the page.

## Stack

- **Laravel** — backend application, commands, events, broadcasting
- **PostgreSQL** — transactional database for the Laravel app
- **ClickHouse** — analytical database for high-volume event data
- **Inertia.js + React + TypeScript** — frontend dashboard
- **Recharts** — dashboard charts
- **Redis** — queue backend
- **Laravel Queue Worker** — processes queued broadcast events
- **Soketi** — Pusher-compatible WebSocket server
- **Docker Compose** — local development environment
- **Nginx + PHP-FPM** — application runtime

## Main Idea

The project separates transactional and analytical workloads:

- PostgreSQL stores regular application data.
- ClickHouse stores analytics events such as page views, product views, orders, payments, logins, and API errors.
- Redis queues are used to process broadcast events asynchronously.
- Soketi delivers real-time updates to the React dashboard.

## Live Analytics Flow

```text
Generate analytics events
        ↓
Write events to ClickHouse
        ↓
Calculate dashboard metrics
        ↓
Push broadcast job to Redis queue
        ↓
Laravel worker processes the job
        ↓
Soketi sends WebSocket event
        ↓
React dashboard updates chart without refresh
```

## Key Features

- Fake analytics event generation via Artisan command
- ClickHouse event table for analytics data
- Dashboard metrics calculated from ClickHouse
- Real-time chart updates through WebSockets
- Queued broadcasting with Redis and Laravel worker
- Docker-based local environment

## Useful Commands

Start containers:

```bash
docker compose --env-file .env.docker up -d --build
```

Run Laravel migrations:

```bash
docker compose --env-file .env.docker exec php php artisan migrate
```

Run ClickHouse migrations:

```bash
docker compose --env-file .env.docker exec php php artisan migrate --database=clickhouse --path=database/migrations/clickhouse
```

Generate analytics events with live broadcasting:

```bash
docker compose --env-file .env.docker exec php php artisan analytics:generate-events --count=500 --project-id=1 --broadcast --broadcast-every=25 --sleep=50
```

Broadcast dashboard metrics manually:

```bash
docker compose --env-file .env.docker exec php php artisan dashboard:broadcast-metrics --project-id=1
```

Watch worker logs:

```bash
docker compose --env-file .env.docker logs -f worker
```

## Local Services

- Application: `http://localhost:8080`
- Vite dev server: `http://localhost:5173`
- Soketi WebSocket server: `ws://localhost:6001`
- Soketi metrics: `http://localhost:9601`
- ClickHouse HTTP: `http://localhost:8123`
- PostgreSQL: `localhost:5432`

## Purpose

This project was created to practice a production-like analytics architecture using Laravel and modern infrastructure tools.

It is focused on understanding:

- how ClickHouse is used for analytical workloads
- how Laravel can write and read analytics data
- how broadcasting works with Soketi
- how Redis queues and workers process jobs
- how React can update dashboard data live through WebSockets
