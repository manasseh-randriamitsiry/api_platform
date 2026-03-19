# Learn API Platform (Symfony)

A small API Platform project built with Symfony and Doctrine.

## What This Project Includes

- API Platform setup
- Doctrine ORM with migrations
- Fixtures with Foundry
- Carbon for human-readable dates
- Example filter on Seller resource (isAdmin)

## Requirements

- PHP 8.2+
- Composer
- Docker (for PostgreSQL via docker compose)

## Install Dependencies

Run in the project root:

```bash
composer install
```

If needed, install packages used in this project:

```bash
composer require api
composer require debug
composer require nesbot/carbon
composer require maker --dev
composer require foundry orm-fixtures --dev
```

## Start Database

```bash
docker compose up -d
```

The database is mapped to localhost:5432.

## Create and Apply Migrations

```bash
php bin/console make:migration
php bin/console doctrine:migrations:migrate --no-interaction
```

## Load Fixtures

```bash
php bin/console doctrine:fixtures:load --no-interaction
```

## Full Database Reset (Clean + Reload)

```bash
php bin/console doctrine:database:drop --if-exists --force
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console doctrine:fixtures:load --no-interaction
```

## Useful API Endpoints

- API docs: /api/docs
- Entrypoint: /api
