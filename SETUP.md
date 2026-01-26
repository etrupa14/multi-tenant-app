# Setup Guide

## Prerequisites

- Docker & Docker Compose
- Make (for running Makefile commands)
- Git

## Installation Steps

### 1. Clone the Repository

```bash
git clone <repository-url>
cd cpras-app
```

### 2. Configure Local Domains

Add the following entries to your hosts file **as Administrator**:

**Windows**: `C:\Windows\System32\drivers\etc\hosts`
**Linux/Mac**: `/etc/hosts`

```
127.0.0.1 cpras.engine.com
127.0.0.1 cpras.app.com
```

### 3. Configure Environment Variables

#### Backend Environment

Copy the example environment file:

```bash
cd engine
cp .env.example .env
cd ..
```

The `.env.example` already has all the correct values configured (database, CORS, Sanctum). You just need to generate the application key later (Step 7).

### 4. Build Docker Images

**Using Make:**
```bash
# Build all images (recommended for first-time setup)
make build

# Or build separately
make build engine  # Backend only
make build app     # Frontend only
```

**Or using Docker Compose:**
```bash
docker-compose build
```

### 5. Start the Services

**Using Make:**
```bash
# Start all services (MySQL, Laravel, Nuxt)
make start all

# Or start separately
make start engine  # Backend (MySQL + Laravel)
make start app     # Frontend (Nuxt)
```

**Or using Docker Compose:**
```bash
docker-compose up -d
```

**Wait 10-15 seconds** for MySQL to initialize and be ready for connections.

### 6. Verify Services are Running

**Using Make:**
```bash
make logs-engine  # Check backend logs
make logs-app     # Check frontend logs
```

**Or using Docker Compose:**
```bash
docker-compose ps                # Check all services status
docker-compose logs mysql        # Wait for "ready for connections"
docker-compose logs -f engine    # View backend logs
docker-compose logs -f client    # View frontend logs
```

### 7. Generate Application Key (Inside Container)

**Using Make:**
```bash
make ssh engine
# Inside container:
php artisan key:generate
exit
```

**Or using Docker Compose:**
```bash
docker-compose exec engine php artisan key:generate
```

### 8. Run Database Migrations

**Using Make:**
```bash
make ssh engine
# Inside container:
php artisan migrate
exit
```

**Or using Docker Compose:**
```bash
docker-compose exec engine php artisan migrate
```

### 9. Seed Test Data (Optional but Recommended)

Seed the database with test organizations, users, and invoices:

**Using Make:**
```bash
make seed
```

**Or using Docker Compose:**
```bash
docker-compose exec engine php artisan db:seed --class=TestDataSeeder
```

This creates:
- 10 organizations (Organization 1-10)
- 20 users (10 admins, 10 accountants)
- 50 invoices (5 per organization)

**Test Credentials:**
- Admin: `admin_1@cpras.com` / `test123`
- Accountant: `org_1@cpras.com` / `test123`

### 10. Verify Installation

Open your browser and test:

1. **Frontend**: http://cpras.app.com:3000
   - You should see the login page
   - Login with `admin_1@cpras.com` / `test123`
   - You should see the Dashboard with recent invoices
   - Navigate to "Invoices" to see full invoice list

2. **Backend API Health** (using curl or browser):
   ```bash
   curl http://cpras.engine.com:8000/api/health
   ```
   Expected response: `{"status":"ok"}`

## Common Commands Reference

### Starting Services
```bash
# Using Make (recommended)
make start all      # Start everything
make start engine   # Start backend (MySQL + Laravel)
make start app      # Start frontend (Nuxt)

# Using Docker Compose
docker-compose up -d                    # Start all
docker-compose up -d mysql engine       # Start backend
docker-compose up -d client             # Start frontend
```

### Stopping Services
```bash
# Using Make
make stop

# Using Docker Compose
docker-compose down
```

### Restarting Services
```bash
# Using Make
make restart          # Restart all
make restart engine   # Restart backend only
make restart app      # Restart frontend only

# Using Docker Compose
docker-compose restart
docker-compose restart engine
docker-compose restart client
```

### Building Images
```bash
# Using Make
make build          # Build all images
make build engine   # Build backend image
make build app      # Build frontend image

# Using Docker Compose
docker-compose build
docker-compose build engine
docker-compose build client
```

### Viewing Logs
```bash
# Using Make
make logs           # All services (follow mode)
make logs-engine    # Backend logs
make logs-app       # Frontend logs

# Using Docker Compose
docker-compose logs -f              # All services
docker-compose logs -f engine       # Backend logs
docker-compose logs -f client       # Frontend logs
docker-compose logs mysql           # MySQL logs
```

### SSH into Containers
```bash
# Using Make
make ssh engine     # SSH into backend container
make ssh app        # SSH into frontend container

# Using Docker Compose
docker-compose exec engine /bin/bash
docker-compose exec client /bin/sh
```

### Installing Dependencies
```bash
# Using Make
make install        # Install all dependencies
make install engine # Install backend dependencies
make install app    # Install frontend dependencies

# Using Docker Compose / Direct commands
docker-compose exec engine composer install
docker-compose exec client npm install
```

### Database Operations
```bash
# Using Make (SSH first)
make ssh engine
# Then inside container:
php artisan migrate
php artisan db:seed
php artisan migrate:fresh --seed
exit

# Using Docker Compose (direct)
docker-compose exec engine php artisan migrate
docker-compose exec engine php artisan db:seed
docker-compose exec engine php artisan migrate:fresh --seed
docker-compose exec engine php artisan migrate:rollback
```

### Testing
```bash
# Using Make
make test engine              # Run all backend tests
make test engine unit         # Run unit tests only
make test engine feature      # Run feature tests only

# Using Docker Compose
docker-compose exec engine php artisan test
docker-compose exec engine php artisan test --testsuite=Unit
docker-compose exec engine php artisan test --testsuite=Feature
docker-compose exec engine php artisan test --filter=TestName
```

### Clean Up
```bash
# Using Make
make clean          # Stop and remove containers, volumes

# Using Docker Compose
docker-compose down -v
```

## Troubleshooting

### "Blocked request. This host is not allowed" Error

If you see this error on the frontend:

1. **Check if services are running:**
   ```bash
   docker-compose ps
   ```

2. **Restart the frontend:**
   ```bash
   # Using Make
   make restart app

   # Using Docker Compose
   docker-compose restart client
   ```

3. **Wait 10 seconds** for Nuxt to compile

4. **Hard refresh browser:** `Ctrl + Shift + R`

### CORS Errors

If you see CORS errors in browser console:

1. **Check backend environment:**
   ```bash
   # Using Make
   make ssh engine
   cat .env | grep SANCTUM
   cat .env | grep SESSION_DOMAIN
   exit

   # Or using Docker Compose
   docker-compose exec engine cat .env | grep SANCTUM
   ```

2. **Verify these values exist:**
   ```env
   SANCTUM_STATEFUL_DOMAINS=cpras.app.com:3000,cpras.app.com
   SESSION_DOMAIN=.cpras.com
   FRONTEND_URL=http://cpras.app.com:3000
   ```

3. **Restart backend:**
   ```bash
   make restart engine
   ```

### Database Connection Errors

**Check MySQL is ready:**
```bash
# Using Make
make logs-engine

# Using Docker Compose
docker-compose logs mysql
```

Look for: `"ready for connections"`

**If MySQL isn't ready, wait 10-15 seconds and try again.**

**Check database credentials:**
```bash
# Using Make
make ssh engine
cat .env | grep DB_
exit

# Using Docker Compose
docker-compose exec engine cat .env | grep DB_
```

### "could not find driver" Error

This error means you're running PHP/artisan commands **on your host machine** instead of inside the Docker container.

**Solution:** Always run Laravel commands inside the container:

```bash
# Wrong (on host)
php artisan migrate

# Correct (inside container) - Using Make
make ssh engine
php artisan migrate
exit

# Correct (inside container) - Using Docker Compose
docker-compose exec engine php artisan migrate
```

### Port Conflicts

If ports 3000 or 8000 are already in use:

1. **Edit `docker-compose.yml`:**
   ```yaml
   services:
     engine:
       ports:
         - "8001:8000"  # Change host port

     client:
       ports:
         - "3001:3000"  # Change host port
   ```

2. **Update environment files:**
   - `engine/.env`: Change `APP_URL` to `http://cpras.engine.com:8001`
   - `client/.env`: Change `NUXT_PUBLIC_API_URL` to `http://cpras.engine.com:8001`

3. **Restart services:**
   ```bash
   make restart
   ```

### Permission Issues (Linux/Mac)

```bash
# Using Docker Compose
docker-compose exec engine chmod -R 775 storage bootstrap/cache
docker-compose exec engine chown -R www-data:www-data storage bootstrap/cache
```

### Frontend Not Showing Changes

If you update `.vue` files but don't see changes:

1. **Hard refresh browser:** `Ctrl + Shift + R`

2. **If still not working, restart frontend:**
   ```bash
   make restart app
   ```

3. **Wait 10 seconds** for Nuxt to recompile

**Note:** Changes to `nuxt.config.ts` or `.env` files **always require restart**.

## Development Workflow

### Backend Development

```bash
# 1. Start backend
make start engine

# 2. View logs in real-time
make logs-engine

# 3. SSH into container for commands
make ssh engine

# 4. Inside container, run Laravel commands:
php artisan migrate
php artisan make:model Invoice
php artisan make:controller InvoiceController
php artisan make:migration create_invoices_table
exit

# 5. Run tests
make test-engine
```

### Frontend Development

```bash
# 1. Start frontend
make start app

# 2. View logs
make logs-app

# 3. Edit .vue files - changes auto-reload!
# No restart needed for .vue file changes

# 4. If editing nuxt.config.ts or .env:
make restart app
```

### Full Stack Development

```bash
# Start everything
make start all

# View all logs
make logs

# Work on both frontend and backend
# Changes to .vue files auto-reload
# Laravel files also auto-reload with artisan serve

# When done
make stop
```

## When to Restart Services

**Backend (make restart engine):**
- Changed `.env` file
- Changed `config/*.php` files
- Changed `bootstrap/app.php`
- Installed new composer packages

**Frontend (make restart app):**
- Changed `nuxt.config.ts`
- Changed `.env` file
- Changed `docker-compose.yml`
- Installed new npm packages

**Both .vue and Laravel files auto-reload** - no restart needed!

## Verification Checklist

After completing the setup, verify everything is working:

1. ✓ Frontend at http://cpras.app.com:3000 shows the login page
2. ✓ Can log in with `admin_1@cpras.com` / `test123`
3. ✓ Dashboard shows recent invoices
4. ✓ Can navigate to Invoices page
5. ✓ Admin users can create/edit/delete invoices
6. ✓ Accountant users (`org_1@cpras.com`) have read-only access
7. ✓ Backend API health check returns `{"status":"ok"}`
8. ✓ No CORS errors in browser console
9. ✓ All containers are running: `docker-compose ps`

Your development environment is now ready!
