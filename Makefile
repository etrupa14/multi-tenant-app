.PHONY: help start stop restart build install clean logs test ssh unit feature seed db-fresh

# Default target
help:
	@echo "CPRAS - Multitenant SaaS Billing System"
	@echo ""
	@echo "Available commands:"
	@echo "  make start all     - Start all services (MySQL, Laravel, Nuxt)"
	@echo "  make start engine  - Start backend only (MySQL + Laravel)"
	@echo "  make start app     - Start frontend only (Nuxt)"
	@echo "  make stop          - Stop all services"
	@echo "  make restart       - Restart all services"
	@echo "  make restart engine - Restart backend only"
	@echo "  make restart app   - Restart frontend only"
	@echo "  make build         - Build all Docker images"
	@echo "  make build engine  - Build backend Docker image only"
	@echo "  make build app     - Build frontend Docker image only"
	@echo "  make install       - Install dependencies for both apps"
	@echo "  make install engine - Install backend dependencies only"
	@echo "  make install app   - Install frontend dependencies only"
	@echo "  make clean         - Stop and remove containers, volumes"
	@echo "  make logs          - View logs from all services"
	@echo "  make logs engine   - View backend logs only"
	@echo "  make logs app      - View frontend logs only"
	@echo "  make logs all      - View all logs"
	@echo "  make ssh engine    - SSH into backend container"
	@echo "  make ssh app       - SSH into frontend container"
	@echo "  make test engine   - Run all backend tests"
	@echo "  make test engine unit - Run backend unit tests only"
	@echo "  make test engine feature - Run backend feature tests only"
	@echo "  make seed          - Seed test data (10 orgs, 20 users)"
	@echo "  make db-fresh      - Drop database, recreate, run migrations + seed"
	@echo ""

# Start all services
start:
ifeq ($(filter all,$(MAKECMDGOALS)),all)
	@echo "Starting all services..."
	docker-compose up -d
else ifeq ($(filter engine,$(MAKECMDGOALS)),engine)
	@echo "Starting backend services..."
	docker-compose up -d mysql engine
else ifeq ($(filter app,$(MAKECMDGOALS)),app)
	@echo "Starting frontend service..."
	docker-compose up -d client
else
	@echo "Usage: make start [all|engine|app]"
endif

all:
	@:

engine:
	@:

app:
	@:

unit:
	@:

feature:
	@:

# Stop all services
stop:
	@echo "Stopping all services..."
	docker-compose down

# Restart all services
restart:
ifeq ($(filter engine,$(MAKECMDGOALS)),engine)
	@echo "Restarting backend service..."
	docker-compose restart engine
else ifeq ($(filter app,$(MAKECMDGOALS)),app)
	@echo "Restarting frontend service..."
	docker-compose restart client
else
	@echo "Restarting all services..."
	docker-compose restart
endif

# Build Docker images
build:
ifeq ($(filter engine,$(MAKECMDGOALS)),engine)
	@echo "Building backend Docker image..."
	docker-compose build engine
else ifeq ($(filter app,$(MAKECMDGOALS)),app)
	@echo "Building frontend Docker image..."
	docker-compose build client
else
	@echo "Building all Docker images..."
	docker-compose build
endif

# Install dependencies
install:
ifeq ($(filter engine,$(MAKECMDGOALS)),engine)
	@echo "Installing backend dependencies..."
	cd engine && composer install
else ifeq ($(filter app,$(MAKECMDGOALS)),app)
	@echo "Installing frontend dependencies..."
	cd client && npm install
else
	@echo "Installing backend dependencies..."
	cd engine && composer install
	@echo "Installing frontend dependencies..."
	cd client && npm install
endif

# Clean up
clean:
	@echo "Cleaning up containers and volumes..."
	docker-compose down -v
	rm -rf docker/mysql/data

# View logs
logs:
ifeq ($(filter engine,$(MAKECMDGOALS)),engine)
	@echo "Viewing backend logs..."
	docker-compose logs -f engine
else ifeq ($(filter app,$(MAKECMDGOALS)),app)
	@echo "Viewing frontend logs..."
	docker-compose logs -f client
else ifeq ($(filter all,$(MAKECMDGOALS)),all)
	@echo "Viewing all logs..."
	docker-compose logs -f
else
	@echo "Viewing all logs..."
	docker-compose logs -f
endif

logs-engine:
	docker-compose logs -f engine

logs-app:
	docker-compose logs -f client

# SSH into containers
ssh:
ifeq ($(filter engine,$(MAKECMDGOALS)),engine)
	@echo "Connecting to backend container..."
	docker-compose exec engine /bin/bash
else ifeq ($(filter app,$(MAKECMDGOALS)),app)
	@echo "Connecting to frontend container..."
	docker-compose exec client /bin/sh
else
	@echo "Usage: make ssh [engine|app]"
endif

# Run tests
test:
ifeq ($(filter engine,$(MAKECMDGOALS)),engine)
ifeq ($(filter unit,$(MAKECMDGOALS)),unit)
	@echo "Running backend unit tests..."
	docker-compose exec engine php artisan test --testsuite=Unit
else ifeq ($(filter feature,$(MAKECMDGOALS)),feature)
	@echo "Running backend feature tests..."
	docker-compose exec engine php artisan test --testsuite=Feature
else
	@echo "Running all backend tests..."
	docker-compose exec engine php artisan test
endif
else
	@echo "Usage: make test engine [unit|feature]"
endif

# Seed test data
seed:
	@echo "Seeding test data (10 organizations, 20 users)..."
	docker-compose exec engine php artisan db:seed --class=TestDataSeeder

# Fresh database (drop, recreate, migrate, seed)
db-fresh:
	@echo "Dropping and recreating database..."
	docker-compose exec mysql mysql -u root -proot -e "DROP DATABASE IF EXISTS cpras; CREATE DATABASE cpras;"
	@echo "Running migrations..."
	docker-compose exec engine php artisan migrate
	@echo "Seeding test data..."
	docker-compose exec engine php artisan db:seed --class=TestDataSeeder
	@echo "Database fresh complete!"
