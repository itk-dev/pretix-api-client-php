# PHP pretix api client

```sh
composer require itk-dev/pretix-api-client-php
```

## Development

``` sh
task install
```

## Test

```sh
docker compose up --detach
docker compose exec phpfpm composer install
```

```sh
docker compose exec pretix python /pretix/src/manage.py migrate
docker compose exec pretix python /pretix/src/manage.py compress
docker compose exec pretix python /pretix/src/manage.py collectstatic --no-input
```

Run the tests:

```sh
./scripts/test
```

## pretix

To access pretix, run

```sh
open http://localhost:$(docker compose port pretix 80 | cut -d: -f2)/control
```

Sign in as `admin@localhost` with password `admin`.

### Rebuilding organizer

1. Sign in to pretix (`task pretix:open`)
2. Activate "Admin mode"
3. Go to `/control/organizers/`
4. Create organizer with short form `pretix-api-client`
5. Go to `/control/organizer/pretix-api-client/team/1/`
6. Create a new API token
