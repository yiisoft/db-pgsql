.DEFAULT_GOAL := help

up: ## Start PostgreSQL container.
	docker compose up -d

down: ## Stop PostgreSQL container.
	docker compose down

test: ## Run PHPUnit tests.
	vendor/bin/phpunit

help: ## Show the list of available commands with description.
	@awk 'BEGIN {FS = ":.*?## "} /^[a-zA-Z_-]+:.*?## / {printf "\033[36m%-30s\033[0m %s\n", $$1, $$2}' $(MAKEFILE_LIST)
