# Development Guidelines

## Code Architecture

### Backend (Laravel)

The backend follows SOLID principles and uses a repository pattern for data access.

**Key Patterns:**
- **Service Layer**: Business logic sits between controllers and repositories
- **Repository Pattern**: All data access goes through repository interfaces
- **Multi-tenancy**: Global scopes automatically filter data by organization
- **Enum-based Roles**: Use `UserRole` enum instead of magic strings
- **Form Requests**: Validate API inputs with dedicated request classes
- **API Resources**: Transform models to JSON responses using Eloquent Resources
- **Eager Loading**: Prevent N+1 queries with automatic relationship loading
- **API Logging**: Request/response logging middleware for debugging

**Directory Structure:**
```
engine/
├── app/
│   ├── Enums/           # Enums (UserRole, InvoiceStatus)
│   ├── Helpers/         # Helper classes (ApiResponse)
│   ├── Http/
│   │   ├── Controllers/ # API Controllers (slim, delegate to services)
│   │   ├── Middleware/  # Custom middleware (LogApiRequests, Cors, etc.)
│   │   ├── Requests/    # Form Request validation
│   │   └── Resources/   # Eloquent API Resources
│   ├── Models/          # Eloquent models
│   │   ├── Scopes/      # Global scopes (TenantScope)
│   │   └── Traits/      # Model traits (BelongsToTenant)
│   ├── Repositories/    # Data access layer
│   │   └── Contracts/   # Repository interfaces
│   └── Services/        # Business logic layer
│       └── Contracts/   # Service interfaces
├── database/
│   ├── factories/       # Model factories for testing
│   ├── migrations/      # Database migrations
│   └── seeders/         # Database seeders (TestDataSeeder)
├── storage/
│   └── logs/
│       └── api.log      # API request/response logs
└── tests/
    ├── Feature/         # Integration/API tests
    └── Unit/            # Unit tests (models, services)
```

### Frontend (Nuxt)

The frontend uses Vue 3 Composition API with Pinia for state management.

**Key Patterns:**
- **Composition API**: Use `<script setup>` syntax
- **Pinia Stores**: Centralized state management (auth, invoice)
- **TypeScript**: Type-safe API calls and state
- **VeeValidate**: Form validation with @vee-validate/rules
- **Tailwind CSS**: Utility-first CSS framework
- **Component Architecture**: Reusable base UI components
- **Layouts**: Guest layout for login, default layout for authenticated pages
- **Middleware**: Auth middleware for route protection

**Directory Structure:**
```
client/
├── components/
│   ├── ui/              # Base UI components (BaseButton, BaseInput, etc.)
│   └── invoice/         # Invoice-specific components
├── composables/         # Composable functions (useApi)
├── layouts/
│   ├── default.vue      # Authenticated layout (with nav)
│   └── guest.vue        # Guest layout (login page)
├── middleware/          # Route middleware (auth.ts)
├── pages/
│   ├── dashboard.vue    # Dashboard with recent invoices
│   ├── login.vue        # Login page
│   └── invoices/        # Invoice CRUD pages
├── plugins/             # Nuxt plugins (vee-validate.ts)
├── stores/              # Pinia stores (auth.ts, invoice.ts)
└── types/               # TypeScript type definitions
```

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
- 30-50 vendors (3-5 per organization)
- 50 invoices (5 per organization with random vendors and amounts)
- Default password: `test123` (configured in `.env` as `TEST_DATA_PASSWORD`)

**Test User Access:**
- **Admins** can create, edit, and delete invoices and vendors
- **Accountants** have read-only access (no create/edit/delete buttons)

**Or manually:**
```bash
make ssh engine
php artisan db:seed --class=TestDataSeeder
```

### Resetting the Database

When you need to completely reset the database (drop, recreate, migrate, and seed):

```bash
make db-fresh
```

This command:
1. Drops the `cpras` database
2. Creates a new empty `cpras` database
3. Runs all migrations
4. Seeds test data

**Use this when:**
- You want to start with a clean slate during development
- Migration changes require a fresh database
- You need to test the full database setup from scratch

### Creating Models

```bash
make ssh engine
php artisan make:model ModelName -mf  # with migration and factory
```

## Service Layer Architecture

The backend follows a **Controller → Service → Repository → Model** architecture:

```
Request → Controller → Service → Repository → Model → Database
                ↓           ↓          ↓
           Validation   Business   Data Access
                        Logic
```

### Creating a Service

**1. Create Service Interface:**
```php
// app/Services/Contracts/YourServiceInterface.php
namespace App\Services\Contracts;

interface YourServiceInterface
{
    public function doSomething(array $data): mixed;
}
```

**2. Implement Service:**
```php
// app/Services/YourService.php
namespace App\Services;

use App\Services\Contracts\YourServiceInterface;
use App\Repositories\Contracts\YourRepositoryInterface;

class YourService implements YourServiceInterface
{
    public function __construct(
        private YourRepositoryInterface $repository
    ) {}

    public function doSomething(array $data): mixed
    {
        // Business logic here
        return $this->repository->create($data);
    }
}
```

**3. Register in AppServiceProvider:**
```php
$this->app->bind(
    \App\Services\Contracts\YourServiceInterface::class,
    \App\Services\YourService::class
);
```

**4. Use in Controller:**
```php
class YourController extends Controller
{
    public function __construct(
        private YourServiceInterface $service
    ) {}

    public function store(Request $request)
    {
        $result = $this->service->doSomething($request->validated());
        return ApiResponse::created($result);
    }
}
```

### API Response Helper

Use the `ApiResponse` helper for consistent API responses:

```php
use App\Helpers\ApiResponse;

// Success responses
return ApiResponse::success($data, 'Message', 200);
return ApiResponse::created($data, 'Created successfully');
return ApiResponse::noContent();

// Error responses
return ApiResponse::error('Error message', 500);
return ApiResponse::notFound('Resource not found');
return ApiResponse::unauthorized('Unauthorized');
return ApiResponse::forbidden('Forbidden');
return ApiResponse::validationError($errors);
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

## Frontend Development Patterns

### Creating Pages

**Guest Pages (no authentication):**
```vue
<template>
  <div>
    <!-- Page content -->
  </div>
</template>

<script setup lang="ts">
definePageMeta({
  layout: 'guest',  // Use guest layout (no navigation)
})
</script>
```

**Authenticated Pages:**
```vue
<template>
  <div>
    <!-- Page content -->
  </div>
</template>

<script setup lang="ts">
definePageMeta({
  middleware: 'auth',    // Require authentication
  layout: 'default',     // Use default layout (with navigation)
})
</script>
```

### Form Validation with VeeValidate

```vue
<template>
  <Form @submit="handleSubmit">
    <Field
      name="email"
      type="email"
      rules="required|email"
    />
    <ErrorMessage name="email" class="text-red-500" />

    <Field
      name="amount"
      type="number"
      rules="required|min_value:0"
    />
    <ErrorMessage name="amount" class="text-red-500" />

    <button type="submit">Submit</button>
  </Form>
</template>

<script setup lang="ts">
import { Form, Field, ErrorMessage } from 'vee-validate'

const handleSubmit = (values: any) => {
  // Form is valid, handle submission
  console.log(values)
}
</script>
```

**Available Validation Rules:**
- `required` - Field is required
- `email` - Must be valid email
- `min:6` - Minimum length
- `max:255` - Maximum length
- `min_value:0` - Minimum numeric value
- `numeric` - Must be numeric

### Using Pinia Stores

```vue
<script setup lang="ts">
const authStore = useAuthStore()
const invoiceStore = useInvoiceStore()

// Access state
const user = authStore.user
const invoices = invoiceStore.invoices

// Access getters
const isAdmin = authStore.isAdmin

// Call actions
onMounted(async () => {
  await invoiceStore.fetchInvoices()
})
</script>
```

### Role-Based UI Rendering

**Hide elements for specific roles:**
```vue
<template>
  <!-- Only show for admin users -->
  <ClientOnly>
    <button v-if="authStore.isAdmin">
      Create Invoice
    </button>
  </ClientOnly>

  <!-- Show for authenticated users -->
  <div v-if="authStore.isAuthenticated">
    Welcome, {{ authStore.user?.name }}
  </div>
</template>
```

**Note:** Wrap auth-dependent UI in `<ClientOnly>` to prevent SSR hydration issues.

### API Calls

```typescript
// Using the composable
const { data, error } = await useApi<Invoice>('/api/invoices/1')

// With POST request
const response = await $fetch('/api/invoices', {
  method: 'POST',
  headers: {
    Authorization: `Bearer ${authStore.token}`,
  },
  body: { vendor_name: 'Test', amount: 100 },
})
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
