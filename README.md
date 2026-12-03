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


### Rebuilding database

1. Activate "Admin mode"
2. `http://localhost:51900/control/organizers/'
3. create with short form `pretix-api-client`
4. http://localhost:51900/control/organizer/pretix-api-client/team/1/


https://docs.pretix.eu/dev/api/tokenauth.html#rest-tokenauth

b2q0z1g617v7fta12l4h2epdabhdbh4zf631ybiufokoefomjrbzsfov8e1jbq3v
