COMPOSE=docker compose --env-file .env.docker

up:
	$(COMPOSE) up -d --build

down:
	$(COMPOSE) down

restart:
	$(COMPOSE) down
	$(COMPOSE) up -d --build

logs:
	$(COMPOSE) logs -f

ps:
	$(COMPOSE) ps

php:
	$(COMPOSE) exec php sh

node:
	$(COMPOSE) exec node sh

composer-install:
	$(COMPOSE) exec php composer install

npm-install:
	$(COMPOSE) exec node npm install

npm-dev:
	$(COMPOSE) exec node npm run dev -- --host 0.0.0.0

artisan:
	$(COMPOSE) exec php php artisan

migrate:
	$(COMPOSE) exec php php artisan migrate

test:
	$(COMPOSE) exec php php artisan test

fresh:
	$(COMPOSE) exec php php artisan migrate:fresh --seed

ps:
	$(COMPOSE) ps

ps-a:
	$(COMPOSE) ps -a

logs-node:
	$(COMPOSE) logs -f node

logs-php:
	$(COMPOSE) logs -f php

logs-nginx:
	$(COMPOSE) logs -f nginx

logs-postgres:
	$(COMPOSE) logs -f postgres

clickhouse-ping:
	curl "http://localhost:8123/?query=SELECT%201" --user event_pulse:secret

clickhouse:
	$(COMPOSE) exec clickhouse clickhouse-client \
		--user event_pulse \
		--password secret \
		--database event_pulse

clickhouse-migrate:
	$(COMPOSE) exec php php artisan migrate --database=clickhouse --path=database/migrations/clickhouse

clickhouse-rollback:
	$(COMPOSE) exec php php artisan migrate:rollback --database=clickhouse --path=database/migrations/clickhouse

generate-events:
	$(COMPOSE) exec php php artisan analytics:generate-events --count=1000

broadcast-dashboard:
	$(COMPOSE) exec php php artisan dashboard:broadcast-metrics --project-id=1