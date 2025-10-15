.PHONY: help build up down restart logs shell composer artisan migrate seed test clean

help: ## Show this help message
	@echo 'Usage: make [target]'
	@echo ''
	@echo 'Targets:'
	@awk 'BEGIN {FS = ":.*?## "} /^[a-zA-Z_-]+:.*?## / {printf "  %-15s %s\n", $$1, $$2}' $(MAKEFILE_LIST)

build: ## Build Docker containers
	docker-compose build

up: ## Start Docker containers
	docker-compose up -d

down: ## Stop Docker containers
	docker-compose down

restart: ## Restart Docker containers
	docker-compose restart

logs: ## Show container logs
	docker-compose logs -f

shell: ## Access Laravel app container shell
	docker-compose exec app bash

composer: ## Run Composer commands (usage: make composer cmd="install")
	docker-compose exec app composer $(cmd)

artisan: ## Run Artisan commands (usage: make artisan cmd="migrate")
	docker-compose exec app php artisan $(cmd)

migrate: ## Run database migrations
	docker-compose exec app php artisan migrate

seed: ## Seed the database
	docker-compose exec app php artisan db:seed

test: ## Run tests
	docker-compose exec app php artisan test

clean: ## Clean up containers and volumes
	docker-compose down -v --remove-orphans
	docker system prune -f

setup: ## Initial setup after cloning
	@echo "Setting up Inventory Pro Laravel project..."
	make build
	make up
	@echo "Waiting for containers to be ready..."
	sleep 10
	make composer cmd="install"
	make artisan cmd="key:generate"
	make migrate
	@echo "Setup complete! Access the app at http://localhost:8060"
