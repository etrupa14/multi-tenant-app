# Development Guidelines

## Code Architecture

### Backend (Laravel)

The backend follows SOLID principles and uses a repository pattern for data access.

**Key Patterns:**
- **Repository Pattern**: All data access goes through repository interfaces
- **Multi-tenancy**: Global scopes automatically filter data by organization
- **Enum-based Roles**: Use `UserRole` enum instead of magic strings
- **Form Requests**: Validate API inputs with dedicated request classes
- **API Resources**: Transform models to JSON responses using Eloquent Resources

**Directory Structure:**
```
engine/
├── app/
│   ├── Enums/           # Enums (UserRole, etc.)
│   ├── Http/
│   │   ├── Controllers/ # API Controllers
│   │   ├── Middleware/  # Custom middleware (tenant, etc.)
│   │   └── Requests/    # Form Request validation
│   ├── Models/          # Eloquent models
│   │   ├── Scopes/      # Global scopes (TenantScope)
│   │   └── Traits/      # Model traits (BelongsToTenant)
│   └── Repositories/    # Data access layer
│       └── Contracts/   # Repository interfaces
├── database/
│   ├── factories/       # Model factories for testing
│   └── migrations/      # Database migrations
└── tests/
    ├── Feature/         # Integration/API tests
    └── Unit/            # Unit tests
```

### Frontend (Nuxt)

The frontend uses Vue 3 Composition API with Pinia for state management.

**Key Patterns:**
- **Composition API**: Use `<script setup>` syntax
- **Pinia Stores**: Centralized state management
- **TypeScript**: Type-safe API calls and state

## Testing

### Running Tests

The project uses PHPUnit for backend testing with a separate test database.

**Run all backend tests:**
```bash
make test engine
```

**Run only unit tests:**
```bash
make test engine unit
```

**Run only feature tests:**
```bash
make test engine feature
```

**Or use artisan directly inside the container:**
```bash
make ssh engine
php artisan test
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature
```

### Writing Tests

**Unit Tests** (`tests/Unit/`):
- Test individual models, traits, and classes
- Use `RefreshDatabase` trait to reset database between tests
- Keep tests clean and focused on single responsibilities

Example:
```php
<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_example(): void
    {
        // Arrange, Act, Assert
    }
}
```

**Feature Tests** (`tests/Feature/`):
- Test API endpoints and request/response flows
- Test authentication and authorization
- Test tenant isolation

Example:
```php
<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_endpoint(): void
    {
        $response = $this->postJson('/api/endpoint', [
            'data' => 'value',
        ]);

        $response->assertStatus(200);
    }
}
```

### Test Database

Tests use a separate MySQL database (`cpras_test`) configured in `phpunit.xml`.

**Create the test database:**
```bash
make ssh engine
mysql -h mysql -u cpras -pcpras_secret -e "CREATE DATABASE IF NOT EXISTS cpras_test;"
```

## Development Workflow

### Starting Development

1. **Start all services:**
   ```bash
   make start all
   ```

2. **Or start backend only:**
   ```bash
   make start engine
   ```

3. **Or start frontend only:**
   ```bash
   make start app
   ```

### Making Changes

1. **Backend changes** are automatically reloaded by Laravel's dev server
2. **Frontend changes** are hot-reloaded by Nuxt's dev server
3. **Config changes** may require a restart:
   ```bash
   make restart engine  # or
   make restart app
   ```

### Creating Migrations

Always create migrations inside the container:
```bash
make ssh engine
php artisan make:migration create_table_name
```

### Running Migrations

```bash
make ssh engine
php artisan migrate
```

### Seeding Test Data

Seed the database with test organizations and users:

```bash
make seed
```

This creates:
- 10 organizations (Organization 1-10)
- 20 users total:
  - 10 admin users: `admin_1@cpras.com` to `admin_10@cpras.com`
  - 10 accountant users: `org_1@cpras.com` to `org_10@cpras.com`
- Default password: `test123` (configured in `.env` as `TEST_DATA_PASSWORD`)

**Or manually:**
```bash
make ssh engine
php artisan db:seed --class=TestDataSeeder
```

### Creating Models

```bash
make ssh engine
php artisan make:model ModelName -mf  # with migration and factory
```

## Multi-tenancy Guidelines

### Adding Tenant Isolation to Models

1. Use the `BelongsToTenant` trait:
```php
use App\Models\Traits\BelongsToTenant;

class Invoice extends Model
{
    use BelongsToTenant;

    // Model automatically scoped by organization
}
```

2. Add `organization_id` foreign key to migration:
```php
$table->foreignId('organization_id')->constrained()->onDelete('cascade');
```

### Testing Tenant Isolation

Always test that models respect tenant boundaries:
```php
public function test_tenant_isolation(): void
{
    $org1 = Organization::factory()->create();
    $org2 = Organization::factory()->create();
    $user1 = User::factory()->create(['organization_id' => $org1->id]);

    $this->actingAs($user1);

    $records = YourModel::all();

    // Should only see org1 records
    $this->assertTrue($records->every(fn($r) => $r->organization_id === $org1->id));
}
```

## Code Style

- Follow PSR-12 coding standards for PHP
- Use meaningful variable and method names
- Keep methods focused and single-purpose
- Avoid magic strings - use enums or constants
- Write tests for new features

## Debugging

### View Logs

```bash
make logs          # All services
make logs-engine   # Backend only
make logs-app      # Frontend only
```

### SSH into Containers

```bash
make ssh engine    # Backend
make ssh app       # Frontend
```

### Database Access

```bash
make ssh engine
mysql -h mysql -u cpras -pcpras_secret cpras
```
