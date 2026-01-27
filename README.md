# CPRAS - Multitenant SaaS Billing System

A billing platform where multiple government agencies (tenants) can log in, manage vendors, and track invoices with complete data isolation.

## Tech Stack

### Backend
- Laravel 12
- Laravel Sanctum (API Authentication)
- MySQL 8.0
- PHP 8.3

### Frontend
- Nuxt 3
- Vue 3 (Composition API)
- Pinia (State Management)
- TypeScript
- Tailwind CSS
- VeeValidate (Form Validation)

### Infrastructure
- Docker & Docker Compose
- Makefile for command management

## Project Structure

```
cpras-app/
├── engine/          # Laravel 12 backend
├── client/          # Nuxt 3 frontend
├── docker/          # Docker configuration files
├── docker-compose.yml
├── Makefile
└── README.md
```

## Quick Start

- [SETUP.md](SETUP.md) - Installation and configuration instructions
- [DEVELOPMENT.md](DEVELOPMENT.md) - Development guidelines and testing

## Access URLs

- **Frontend**: http://cpras.app.com:3000
- **Backend API**: http://cpras.engine.com:8000

## Available Commands

### Starting & Stopping
- `make start all` - Start all services (MySQL, Laravel, Nuxt)
- `make start engine` - Start backend only (MySQL + Laravel)
- `make start app` - Start frontend only (Nuxt)
- `make stop` - Stop all services
- `make restart` - Restart all services
- `make restart engine` - Restart backend only
- `make restart app` - Restart frontend only

### Building & Installing
- `make build` - Build all Docker images
- `make build engine` - Build backend Docker image
- `make build app` - Build frontend Docker image
- `make install` - Install all dependencies
- `make install engine` - Install backend dependencies
- `make install app` - Install frontend dependencies

### Development
- `make ssh engine` - SSH into backend container
- `make ssh app` - SSH into frontend container
- `make logs` - View all logs (follow mode)
- `make logs engine` - View backend logs only
- `make logs app` - View frontend logs only
- `make logs all` - View all logs
- `make seed` - Seed test data (10 orgs, 20 users, vendors, invoices)
- `make db-fresh` - Drop database, recreate, run migrations + seed

### Testing
- `make test engine` - Run all backend tests
- `make test engine unit` - Run backend unit tests only
- `make test engine feature` - Run backend feature tests only

### Cleanup
- `make clean` - Stop and remove containers, volumes

### Help
- `make help` - Show all available commands

## Features

- Multi-tenant architecture with complete data isolation
- Role-based access control (Admin, Accountant)
- RESTful API with Laravel Sanctum authentication
- Service layer architecture for business logic
- CORS-enabled communication between frontend and backend
- Repository pattern with SOLID principles
- Modern Vue 3 Composition API frontend
- Invoice management with CRUD operations
- Pagination, filtering, and sorting
- Form validation with VeeValidate
- Profile dropdown with account information

## Test Credentials

After seeding the database (`make seed`), you can log in with:

**Admin Users:**
- Email: `admin_1@cpras.com` (or admin_2, admin_3, etc. up to admin_10)
- Password: `test123`
- Access: Full CRUD operations on invoices

**Accountant Users:**
- Email: `org_1@cpras.com` (or org_2, org_3, etc. up to org_10)
- Password: `test123`
- Access: Read-only access to invoices
