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

See [SETUP.md](SETUP.md) for detailed installation and configuration instructions.

## Access URLs

- **Frontend**: http://cpras.app.com:3000
- **Backend API**: http://cpras.engine.com:8000

## Available Commands

- `make start all` - Start all services
- `make start engine` - Start backend only
- `make start app` - Start frontend only
- `make build engine` - Build backend Docker image
- `make build app` - Build frontend Docker image
- `make install engine` - Install backend dependencies
- `make install app` - Install frontend dependencies
- `make stop` - Stop all services
- `make help` - Show all available commands

## Features

- Multi-tenant architecture with complete data isolation
- Role-based access control (Admin, Accountant)
- RESTful API with Laravel Sanctum authentication
- CORS-enabled communication between frontend and backend
- Repository pattern with SOLID principles
- Modern Vue 3 Composition API frontend
