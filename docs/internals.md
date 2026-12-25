# Internals

## Github actions

All our packages have github actions by default, so you can test your [contribution](https://github.com/yiisoft/db-pgsql/blob/master/.github/CONTRIBUTING.md) in the cloud.

> Note: We recommend pull requesting in draft mode until all tests pass.

## Docker

For greater ease it is recommended to use docker containers.

You can use the [compose.yaml](../compose.yaml) file with PostgreSQL 19
that is in the root of the package:

```shell
docker compose up -d
```

Or via Make:

```shell
make up
```

To stop and remove the container:

```shell
docker compose down
```

Or via Make:

```shell
make down
```

Or run container directly via command:

```shell
docker run --rm --name yiisoft-db-pgsql-db -e POSTGRES_PASSWORD=root -e POSTGRES_USER=root -e POSTGRES_DB=yiitest -d -p 5432:5432 postgres:19
```

If you're running Docker on Linux (in WSL also), you can create [tmpfs volume](https://docs.docker.com/storage/tmpfs/)
that persist database in the host memory and significantly speeds up the execution time of tests. Use `docker run`
command argument for it:

```shell
--mount type=tmpfs,destination=/var/lib/postgresql
```

DB must be accessible by address `127.0.0.1`. If you use PHP via docker container, run PHP container in network of DB
container. Use `docker run` command argument for it:

```shell
--network container:yiisoft-db-pgsql-db
```

## Unit testing

The package is tested with [PHPUnit](https://phpunit.de/). To run tests:

1. Run the docker container for the dbms.
2. Install the dependencies of the project with composer.
3. Run the tests.

```shell
vendor/bin/phpunit
```

Or via Make:

```shell
make test
```

## Mutation testing

The package tests are checked with [Infection](https://infection.github.io/) mutation framework with
[Infection Static Analysis Plugin](https://github.com/Roave/infection-static-analysis-plugin). To run it:

```shell
./vendor/bin/roave-infection-static-analysis-plugin
```

## Static analysis

The code is statically analyzed with [PHPStan](https://phpstan.org/). To run static analysis:

```shell
./vendor/bin/phpstan
```

## Code style

Use [Rector](https://github.com/rectorphp/rector) to make codebase follow some specific rules or
use either newest or any specific version of PHP:

```shell
./vendor/bin/rector
```

## Dependencies

Use [Composer Dependency Analyser](https://github.com/shipmonk-rnd/composer-dependency-analyser) to detect unknown,
shadow, and unused [Composer](https://getcomposer.org) dependencies:

```shell
./vendor/bin/composer-dependency-analyser
```
